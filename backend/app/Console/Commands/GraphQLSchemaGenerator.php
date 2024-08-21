<?php

namespace App\Console\Commands;

use Doctrine\DBAL\DriverManager;
use Doctrine\DBAL\Schema\Column;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class GraphQLSchemaGenerator extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'gql:gen {tables?*} {--group=} {--override}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generate gql types from DB';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return mixed
     */
    public function handle()
    {
        $tables = $this->argument('tables');
        if (empty($tables)) {
            printf("No tables specified, listing all tables\n======\n");
            $this->listTables();
            return;
        }

        $searchPath = $this->getSeachPath();

        if (count($tables) === 1 && $tables[0] === '*') {
            $tables = array_map(
                fn($table) => $searchPath
                    ? $table->getShortestName($searchPath)
                    : $table->getName(),
                $this->getAllTables(),
            );
        }

        foreach ($tables as $tableName) {
            $schemaManager = $this->getSchemaManager();

            $columns = $schemaManager->listTableColumns($searchPath ? "$searchPath.$tableName" : $tableName);

            if (empty($columns)) {
                printf("Table %s not found\n", $tableName);
                continue;
            }

            $schemaTypeName = $this->getSchemaTypeName($tableName);

            $columnRows = [];
            foreach ($columns as $column) {
                $field = $this->getField($column);
                if (!$field) {
                    continue;
                }

                [$fieldName, $fieldType] = $field;
                printf("%s: %s\n", $fieldName, $fieldType);
                $columnRows[$fieldName] = $fieldType;
            }

            $this->saveSchema($schemaTypeName, $columnRows);
        }
    }

    private function getSchemaManager()
    {
        $defaultConnection = Config::get('database.default');
        $connectionConfig = Config::get("database.connections.$defaultConnection");
        $connection = DriverManager::getConnection([
            'dbname'      => $connectionConfig['database'],
            'user'        => $connectionConfig['username'],
            'password'    => $connectionConfig['password'],
            'host'        => $connectionConfig['host'],
            'driver'      => $connectionConfig['driver'],
            'search_path' => $connectionConfig['search_path'],
        ]);
        return $connection->createSchemaManager();
    }

    private function getSeachPath()
    {
        $defaultConnection = Config::get('database.default');
        return Config::get("database.connections.$defaultConnection.search_path");
    }

    private function getAllTables()
    {
        $tables = $this->getSchemaManager()->listTables();
        $results = [];
        $searchPath = $this->getSeachPath();
        foreach ($tables as $table) {
            if ($searchPath && $table->getNamespaceName() !== $searchPath) {
                continue;
            }
            $results[] = $table;
        }
        return $results;
    }

    private function listTables()
    {
        $searchPath = $this->getSeachPath();

        foreach ($this->getAllTables() as $table) {
            if ($searchPath) {
                printf("%s\n", $table->getShortestName($searchPath));
            } else {
                printf("%s\n", $table->getName());
            }
        }
    }

    private function getSchemaTypeName(string $tableName): string
    {
        $tableName = Str::camel($tableName);
        $tableName = Str::singular($tableName);
        return ucfirst($tableName);
    }

    protected function getField(Column $column): array | null
    {
        $columnName = $column->getName();

        $typeMap = config('gql.scalar_mapping.column_type') ?? [];
        $nameMap = config('gql.scalar_mapping.column_name') ?? [];
        $ignoredPatterns = config('gql.ignored_column_patterns') ?? [];

        foreach ($ignoredPatterns as $pattern) {
            if (preg_match($pattern, $columnName)) {
                return null;
            }
        }

        $fieldType = $nameMap[$columnName] ?? null;

        if ($fieldType) {
            $fieldName = Str::camel($columnName);
            if ($column->getNotnull()) {
                $fieldType .= '!';
            }
        } elseif (str_ends_with($columnName, '_id')) {
            $fieldName = preg_replace('/_id$/', '', $columnName);
            $fieldName = Str::camel($fieldName);
            $fieldType = ucfirst($fieldName);
            if ($column->getNotnull()) {
                $fieldType .= '! @belongsTo';
            } else {
                $fieldType .= ' @belongsTo';
            }
        } else {
            $fieldName = Str::camel($column->getName());
            $fieldType = $typeMap[get_class($column->getType())] ?? null;

            if (!$fieldType) {
                return null;
            }

            if ($column->getNotnull()) {
                $fieldType .= '!';
            }

            if (str_contains($columnName, '_')) {
                $fieldType .= sprintf(' @rename(attribute: "%s")', $columnName);
            }
        }

        return [
            $fieldName,
            $fieldType,
        ];
    }

    protected function saveSchema(string $name, array $columnRows): bool
    {
        if (empty($columnRows)) {
            return false;
        }

        $path = base_path(config('gql.schema.path'));

        $group = $this->option('group');
        $dir = sprintf('%s/types/%s', $path, $group);
        $filePath = str_replace('//', '/', $dir);
        if (!is_dir($dir)) {
            mkdir($dir);
        }
        $filePath = sprintf('%s/%s.graphql', $dir, str_replace('_', '-', Str::snake($name)));
        $filePath = str_replace('//', '/', $filePath);
        if (file_exists($filePath) && !$this->option('override')) {
            return $this->mergeSchema($filePath, $name, $columnRows);
        } else {
            return $this->writeSchema($filePath, $name, $columnRows);
        }
    }

    protected function writeSchema(string $filePath, string $name, array $columnRows): bool
    {
        $file = fopen($filePath, 'w+');
        if (!$file) {
            printf("Unable to create file: %s\n", $filePath);
            return false;
        }

        $indent = config('gql.schema.indent');

        fputs($file, '## Auto generated at ' . date('Y-m-d H:i:s') . PHP_EOL);
        fputs($file, sprintf('type %s {%s', $name, PHP_EOL));
        foreach ($columnRows as $fieldName => $fieldType) {
            fputs($file, sprintf("%{$indent}s%s: %s%s", '', $fieldName, $fieldType, PHP_EOL));
        }
        fputs($file, '}' . PHP_EOL);
        fclose($file);
        printf("Generated: %s\n", $filePath);
        return true;
    }

    protected function mergeSchema(string $path, string $name, array $columnRows): bool
    {
        $typeStarts = false;
        $typeFound = false;
        $fields = [];
        $newRows = [];
        $tempFileName = $path . '.tmp';

        $tmpFile = fopen($tempFileName, 'w+');
        $lines = file($path);
        $indent = config('gql.schema.indent');
        foreach ($lines as $line) {
            if (preg_match("/^type\s+$name(\s|{)/", trim($line))) {
                fputs($tmpFile, $line);
                $typeStarts = true;
                $typeFound = true;
            } else {
                if (trim($line) === '}' && $typeStarts) {
                    $typeStarts = false;

                    foreach ($columnRows as $fieldName => $fieldType) {
                        if ($fields[$fieldName] ?? false) {
                            continue;
                        }
                        $newRows[] = sprintf("%{$indent}s%s: %s%s", '', $fieldName, $fieldType, PHP_EOL);
                    }
                    if (!empty($newRows)) {
                        fputs($tmpFile, PHP_EOL);
                        fputs($tmpFile, str_repeat(' ', $indent));
                        fputs($tmpFile, '## Auto generated at ' . date('Y-m-d H:i:s') . PHP_EOL);
                        foreach ($newRows as $newRow) {
                            fputs($tmpFile, $newRow);
                        }
                        fputs($tmpFile, str_repeat(' ', $indent));
                        fputs($tmpFile, '## << end');
                        fputs($tmpFile, PHP_EOL);
                    }
                } elseif ($typeStarts) {
                    $field = preg_replace('/^(\s)*#\s*/', '', trim($line));
                    if (preg_match('/^(\w+)\s*:/', $field, $matches)) {
                        $fields[$matches[1]] = true;
                    }
                }
                fputs($tmpFile, $line);
            }
        }

        if (!$typeFound) {
            fputs($tmpFile, PHP_EOL);
            fputs($tmpFile, '## Auto generated at ' . date('Y-m-d H:i:s') . PHP_EOL);
            fputs($tmpFile, sprintf('type %s {%s', $name, PHP_EOL));
            foreach ($columnRows as $fieldName => $fieldType) {
                fputs($tmpFile, sprintf("%{$indent}s%s: %s%s", '', $fieldName, $fieldType, PHP_EOL));
            }
            fputs($tmpFile, '}' . PHP_EOL);
        }
        fclose($tmpFile);

        if (!$typeFound || !empty($newRows)) {
            $backupFileName = $path . '.' . date('Y_m_d_H_i_s');
            printf("Backing current file to %s \n", $backupFileName);
            rename($path, $backupFileName);
            printf("Updated %s \n", $path);
            rename($tempFileName, $path);
        } else {
            echo("Skip: $name, no new fields.\n");
            unlink($tempFileName);
        }

        return true;
    }
}
