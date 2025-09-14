<?php

namespace App\Jobs;

use App\Models\AuditTrail;
use App\Models\Timesheet;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Throwable;

/**
 * CsvImport Job
 *
 * Payload schema (JSON string or array):
 * {
 *   "model": "App\\Models\\Timesheet",
 *   "table": "timesheets",
 *   "file": "imports/timesheets.csv",
 *   "disk": "local",
 *   "delimiter": ",",
 *   "enclosure": "\"",
 *   "escape": "\\",
 *   "mappings": [
 *     { "field": "id", "type": "integer", "onConflict": "update|ignore|error", "mapped": "ID" },
 *     { "field": "employee_id", "type": "integer", "onConflict": "update", "mapped": "Employee ID" },
 *     { "field": "project_id", "type": "integer", "onConflict": "update", "mapped": "Project ID" },
 *     { "field": "date", "type": "datetime", "onConflict": "update", "mapped": "Date" },
 *     { "field": "start_time", "type": "string", "onConflict": "update", "mapped": "Start Time" },
 *     { "field": "end_time", "type": "string", "onConflict": "update", "mapped": "End Time" },
 *     { "field": "break_duration", "type": "integer", "onConflict": "update", "mapped": "Break Duration" },
 *     { "field": "description", "type": "string", "onConflict": "update", "mapped": "Description" },
 *     { "field": "status", "type": "string", "onConflict": "update", "mapped": "Status" },
 *     { "field": "is_billable", "type": "boolean", "onConflict": "update", "mapped": "Billable" }
 *   ],
 *   "created_by_id": 123
 * }
 *
 * Example CSV for Timesheet:
 * ID,Employee ID,Project ID,Date,Start Time,End Time,Break Duration,Description,Status,Billable
 * 1,101,1001,2025-09-01,09:00:00,17:00:00,60,"Documentation",approved,true
 * 2,102,1002,2025-09-01,08:30:00,16:30:00,30,"Client meeting",pending,true
 * 3,101,1001,2025-09-02,09:15:00,17:15:00,45,"Bug fixes",approved,true
 * 4,103,1003,2025-09-02,10:00:00,18:00:00,60,"DB optimization",draft,false
 * 5,102,1002,2025-09-03,09:00:00,17:30:00,30,"Feature work",pending,true
 */
class CsvImport implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;

    /** @var array<string,mixed> */
    protected array $payload;

    /**
     * @param  string|array  $payload  JSON string or already-decoded array matching the schema above
     */
    public function __construct(string|array $payload)
    {
        if (is_string($payload)) {
            $this->payload = json_decode($payload, true, 512, JSON_THROW_ON_ERROR);
        } else {
            $this->payload = $payload;
        }
    }

    public function handle(): void
    {
        $data = $this->payload;

        if (empty($data['table']) && empty($data['model'])) {
            throw new \InvalidArgumentException('Either "table" or "model" must be provided.');
        }

        if (empty($data['file']) || !is_string($data['file'])) {
            throw new \InvalidArgumentException('"file" (CSV path/key) is required.');
        }

        $mappings = $data['mappings'] ?? [];
        if (!is_array($mappings) || empty($mappings)) {
            throw new \InvalidArgumentException('"mappings" must be a non-empty array.');
        }

        $createdById = $data['created_by_id'] ?? null;
        $user        = User::find($createdById);
        if ($user === null || !$user->can('create', Timesheet::class)) {
            // log and exit
            throw new \RuntimeException('Invalid or unauthorized created_by_id user: ' . json_encode([
                'user' => $user?->toArray(),
                'role' => $user?->role?->toArray(),
            ]));
        }
        Auth::setUser($user);

        $delimiter = $data['delimiter'] ?? ',';
        $enclosure = $data['enclosure'] ?? '"';
        $escape    = $data['escape']    ?? '\\';

        $inserted = [];
        $updated  = [];

        // Prepare CSV: bring remote storage to a temp local file (or reuse local readable path)
        [$tmpPath, $shouldUnlink] = $this->materializeCsvToTemp(
            file: $data['file'],
            disk: $data['disk'] ?? null,
        );

        // Open and parse CSV
        $handle = @fopen($tmpPath, 'rb');
        if ($handle === false) {
            if ($shouldUnlink) {
                @unlink($tmpPath);
            }
            throw new \RuntimeException("Failed to open CSV file at [$tmpPath].");
        }

        try {
            // Read header row → source field names
            $header = fgetcsv($handle, 0, $delimiter, $enclosure, $escape);
            if ($header === false || count($header) === 0) {
                throw new \RuntimeException('CSV appears empty or has no header row.');
            }
            // Normalize header keys for consistent matching (keep exact for mapping->mapped)
            // We'll use exact header strings as provided; you can tweak normalization if needed.

            $map = $this->normalizeMappings($mappings);

            DB::beginTransaction();

            try {
                if (!empty($data['table'])) {
                    [$inserted, $updated] = $this->processTableStream(
                        table: $data['table'],
                        map: $map,
                        handle: $handle,
                        header: $header,
                        delimiter: $delimiter,
                        enclosure: $enclosure,
                        escape: $escape,
                    );
                } else {
                    [$inserted, $updated] = $this->processModelStream(
                        modelClass: $data['model'],
                        map: $map,
                        handle: $handle,
                        header: $header,
                        delimiter: $delimiter,
                        enclosure: $enclosure,
                        escape: $escape,
                    );
                }

                // Attempt to fetch a queue job id if available
                $jobId = null;
                if (property_exists($this, 'job') && is_object($this->job) && method_exists($this->job, 'getJobId')) {
                    $jobId = $this->job->getJobId();
                }

                AuditTrail::create([
                    'auditable_type' => self::class,
                    'auditable_id'   => $jobId || 0,
                    'event'          => 'csv_import',
                    'new_values'     => json_encode([
                        'inserted' => array_values($inserted),
                        'updated'  => array_values($updated),
                        'payload'  => $data,
                    ]),
                    'created_by_id' => $createdById,
                    'ip_address'    => request()->ip() ?: 'local',
                ]);

                DB::commit();
            } catch (Throwable $e) {
                DB::rollBack();
                throw $e;
            }
        } finally {
            fclose($handle);
            if ($shouldUnlink) {
                @unlink($tmpPath);
            }
        }
    }

    /**
     * Bring a CSV to a local temp path (supports local path or Storage disks like s3).
     *
     * @return array{0:string,1:bool} [localPath, shouldUnlink]
     */
    protected function materializeCsvToTemp(string $file, ?string $disk): array
    {
        // Absolute/real local file?
        if ($disk === null && is_readable($file)) {
            return [realpath($file) ?: $file, false];
        }

        // Default to a Laravel disk if provided; otherwise assume 'local'
        $disk = $disk ?? 'local';

        if (!Storage::disk($disk)->exists($file)) {
            throw new \RuntimeException("File [$file] does not exist on disk [$disk].");
        }

        $stream = Storage::disk($disk)->readStream($file);
        if ($stream === false) {
            throw new \RuntimeException("Unable to read stream for [$file] on disk [$disk].");
        }

        $tmpPath = tempnam(sys_get_temp_dir(), 'csvimp_');
        if ($tmpPath === false) {
            throw new \RuntimeException('Unable to create temporary file.');
        }

        $dest = @fopen($tmpPath, 'wb');
        if ($dest === false) {
            @unlink($tmpPath);
            throw new \RuntimeException('Unable to open temporary file for writing.');
        }

        try {
            stream_copy_to_stream($stream, $dest);
        } finally {
            fclose($dest);
            fclose($stream);
        }

        return [$tmpPath, true];
    }

    /**
     * Stream rows from CSV and apply Query Builder writes.
     *
     * @param resource $handle
     * @param array<int,string> $header
     * @param array<string,array{type:string,mapped:string,onConflict:string}> $map
     * @return array{0:array<int|string>,1:array<int|string>}
     */
    protected function processTableStream(
        string $table,
        array $map,
        $handle,
        array $header,
        string $delimiter,
        string $enclosure,
        string $escape,
    ): array {
        $pk       = 'id';
        $inserted = [];
        $updated  = [];

        $hasId = isset($map[$pk]);

        // If we have ids, pre-collect them (single pass would require buffering; instead we do opportunistic lookups)
        // Strategy: build a small cache on demand.
        $existingCache = collect(); // key => bool present

        while (($row = fgetcsv($handle, 0, $delimiter, $enclosure, $escape)) !== false) {
            if (count($row) === 1 && $row[0] === null) {
                continue; // skip blank lines
            }

            $assoc  = $this->assocRow($header, $row);
            $record = $this->applyMappings($map, $assoc);

            if ($hasId && !empty($record[$pk])) {
                $id = $record[$pk];

                if (!$existingCache->has($id)) {
                    $exists = DB::table($table)->where($pk, $id)->exists();
                    $existingCache->put($id, $exists);
                }

                if ($existingCache->get($id) === true) {
                    // Conflict path
                    // Fetch only when we need to check 'error' fields
                    $existingRow = [];
                    if ($this->needsConflictErrorCheck($map)) {
                        $existingRow = (array) DB::table($table)->where($pk, $id)->first() ?? [];
                    }

                    $this->guardOnConflictError($map, $existingRow, $record);

                    $updates = $this->filterByOnConflict($map, $record, 'update');
                    if (!empty($updates)) {
                        $updates['updated_at'] = now();
                        DB::table($table)->where($pk, $id)->update($updates);
                        $updated[] = $id;
                    }
                    continue;
                }
            }

            // Insert
            $timestamp = now();
            if (!array_key_exists('created_at', $record)) {
                $record['created_at'] = $timestamp;
            }
            if (!array_key_exists('updated_at', $record)) {
                $record['updated_at'] = $timestamp;
            }

            $id         = DB::table($table)->insertGetId($record, $pk);
            $inserted[] = $id;

            if ($hasId && !empty($record[$pk])) {
                $existingCache->put($record[$pk], true);
            }
        }

        return [$inserted, $updated];
    }

    /**
     * Stream rows from CSV and apply Eloquent writes.
     *
     * @param resource $handle
     * @param array<int,string> $header
     * @param array<string,array{type:string,mapped:string,onConflict:string}> $map
     * @return array{0:array<int|string>,1:array<int|string>}
     */
    protected function processModelStream(
        string $modelClass,
        array $map,
        $handle,
        array $header,
        string $delimiter,
        string $enclosure,
        string $escape,
    ): array {
        $modelClass = ltrim($modelClass, '\\');
        if (!class_exists($modelClass)) {
            throw new \InvalidArgumentException("Model class [{$modelClass}] does not exist.");
        }

        /** @var Model $prototype */
        $prototype = app($modelClass);
        $pk        = $prototype->getKeyName();

        $inserted = [];
        $updated  = [];

        $hasId = isset($map[$pk]);

        // Simple presence cache to minimize repeated queries
        $existingCache = collect();

        while (($row = fgetcsv($handle, 0, $delimiter, $enclosure, $escape)) !== false) {
            if (count($row) === 1 && $row[0] === null) {
                continue;
            }

            $assoc = $this->assocRow($header, $row);
            $attrs = $this->applyMappings($map, $assoc);

            if ($hasId && !empty($attrs[$pk])) {
                $id = $attrs[$pk];

                if (!$existingCache->has($id)) {
                    $exists = $modelClass::query()->where($pk, $id)->exists();
                    $existingCache->put($id, $exists);
                }

                if ($existingCache->get($id) === true) {
                    /** @var Model $entity */
                    $entity = $modelClass::query()->find($id);

                    $this->guardOnConflictError($map, $entity?->getAttributes() ?? [], $attrs);

                    $updates = $this->filterByOnConflict($map, $attrs, 'update');
                    if (!empty($updates)) {
                        $entity->fill($updates);
                        $entity->save();
                        $updated[] = $entity->getKey();
                    }
                    continue;
                }
            }

            /** @var Model $entity */
            $entity = new $modelClass();
            $entity->fill($attrs);
            $entity->save();
            $inserted[] = $entity->getKey();

            if ($hasId && !empty($entity->getKey())) {
                $existingCache->put($entity->getKey(), true);
            }
        }

        return [$inserted, $updated];
    }

    /**
     * Apply type casts from mappings to a single input row.
     *
     * @param  array<string,array{type:string,mapped:string,onConflict:string}> $map
     * @param  array<string,mixed> $row
     * @return array<string,mixed>
     */
    protected function applyMappings(array $map, array $row): array
    {
        $out = [];
        foreach ($map as $target => $def) {
            $raw          = $row[$def['mapped']] ?? null;
            $out[$target] = $raw === null ? null : $this->castValue($def['type'], $raw);
        }
        return $out;
    }

    /**
     * Normalize mappings into: [ targetField => ['type'=>..., 'mapped'=>..., 'onConflict'=>...] ]
     *
     * @param  array<int,array{field:string,type?:string,onConflict?:string,mapped?:string}> $mappings
     * @return array<string,array{type:string,mapped:string,onConflict:string}>
     */
    protected function normalizeMappings(array $mappings): array
    {
        $out = [];
        foreach ($mappings as $m) {
            $target = $m['field'] ?? null;
            if (!$target) {
                continue;
            }
            $out[$target] = [
                'type'       => $m['type']       ?? 'string',
                'mapped'     => $m['mapped']     ?? $target,
                'onConflict' => $m['onConflict'] ?? 'update',
            ];
        }
        return $out;
    }

    /**
     * Build an associative row using the CSV header.
     *
     * @param array<int,string> $header
     * @param array<int,string|null> $row
     * @return array<string,mixed>
     */
    protected function assocRow(array $header, array $row): array
    {
        $assoc = [];
        $max   = min(count($header), count($row));
        for ($i = 0; $i < $max; $i++) {
            $assoc[$header[$i]] = $row[$i];
        }
        return $assoc;
    }

    /**
     * Keep only fields whose mapping says onConflict === $mode (e.g., 'update').
     *
     * @param  array<string,array{type:string,mapped:string,onConflict:string}> $map
     * @param  array<string,mixed> $record
     * @param  'update'|'ignore'|'error' $mode
     * @return array<string,mixed>
     */
    protected function filterByOnConflict(array $map, array $record, string $mode): array
    {
        $out = [];
        foreach ($map as $target => $def) {
            if (($def['onConflict'] ?? 'update') !== $mode) {
                continue;
            }
            if (array_key_exists($target, $record)) {
                $out[$target] = $record[$target];
            }
        }
        return $out;
    }

    /**
     * Throw if any field is marked onConflict=error and the incoming value differs from the existing value.
     *
     * @param  array<string,array{type:string,mapped:string,onConflict:string}> $map
     * @param  array<string,mixed> $existingAttrs
     * @param  array<string,mixed> $incomingAttrs
     */
    protected function guardOnConflictError(array $map, array $existingAttrs, array $incomingAttrs): void
    {
        foreach ($map as $target => $def) {
            if (($def['onConflict'] ?? 'update') !== 'error') {
                continue;
            }
            if (!array_key_exists($target, $incomingAttrs)) {
                continue;
            }
            $new = $incomingAttrs[$target];
            $cur = $existingAttrs[$target] ?? null;
            if ($new !== $cur) {
                throw new \RuntimeException("Conflict on field [{$target}] with onConflict=error.");
            }
        }
    }

    protected function needsConflictErrorCheck(array $map): bool
    {
        foreach ($map as $def) {
            if (($def['onConflict'] ?? 'update') === 'error') {
                return true;
            }
        }
        return false;
    }

    /**
     * @param  'string'|'boolean'|'integer'|'decimal'|'datetime'|'timestamp' $type
     */
    protected function castValue(string $type, mixed $value): mixed
    {
        return match ($type) {
            'boolean' => $this->toBool($value),
            'integer' => (int) $value,
            'decimal' => is_numeric($value) ? (string) $value : null, // keep exact string for DB decimal
            'datetime', 'timestamp' => $value instanceof Carbon ? $value : Carbon::parse((string) $value),
            default => (string) $value,
        };
    }

    protected function toBool(mixed $v): bool
    {
        if (is_bool($v)) {
            return $v;
        }
        $s = strtolower((string) $v);
        return in_array($s, ['1','true','t','yes','y','on'], true);
    }
}
