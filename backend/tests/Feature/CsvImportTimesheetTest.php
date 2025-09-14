<?php

// tests/Feature/CsvImportTimesheetTest.php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Jobs\CsvImport;
use App\Models\AuditTrail;
use App\Models\Client;
use App\Models\Role;
use App\Models\Service;
use App\Models\Timesheet;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

use function PHPUnit\Framework\assertNotNull;

class CsvImportTimesheetTest extends TestCase
{
    use RefreshDatabase;
    private User $testUser;
    private Client $testClient;
    private Service $testService;

    protected function setUp(): void
    {
        parent::setUp();
        $this->testUser    = User::factory()->create();
        $role              = Role::where('key', 'admin')->first();
        $this->testUser->role()->associate($role);
        $this->testUser->save();
        Auth::setUser($this->testUser);
        $this->testClient  = Client::factory()->create();
        $this->testService = Service::factory()->create();
    }

    protected function fakeCsv(): string
    {
        $csv = implode("\n", [
            'ID,CreatedBy,Client,Service,ServicedAt,StartedAt,FinishedAt,Unbillable,InvoicedAt,PaidAt,Notes',
            '1,' . $this->testUser->id . ',' . $this->testClient->id . ',' . $this->testService->id . ',2025-09-01 09:00:00,2025-09-01 09:15:00,2025-09-01 09:45:00,10,2025-09-03,2025-09-05,"Test note A"',
            '2,' . $this->testUser->id . ',' . $this->testClient->id . ',' . $this->testService->id . ',2025-09-02 14:00:00,2025-09-02 14:05:00,,0,,,""',
        ]);

        Storage::fake('local');
        Storage::disk('local')->put('test-timesheets.csv', $csv);

        return 'test-timesheets.csv';
    }

    protected function commonMappings(): array
    {
        return [
            ['field' => 'id',                'type' => 'integer',  'onConflict' => 'update', 'mapped' => 'ID'],
            ['field' => 'created_by',        'type' => 'integer',  'onConflict' => 'update', 'mapped' => 'CreatedBy'],
            ['field' => 'client_id',         'type' => 'integer',  'onConflict' => 'update', 'mapped' => 'Client'],
            ['field' => 'service_id',        'type' => 'integer',  'onConflict' => 'update', 'mapped' => 'Service'],
            ['field' => 'serviced_at',       'type' => 'datetime', 'onConflict' => 'update', 'mapped' => 'ServicedAt'],
            ['field' => 'started_at',        'type' => 'datetime', 'onConflict' => 'update', 'mapped' => 'StartedAt'],
            ['field' => 'finished_at',       'type' => 'datetime', 'onConflict' => 'update', 'mapped' => 'FinishedAt'],
            ['field' => 'unbillable_minutes','type' => 'integer',  'onConflict' => 'update', 'mapped' => 'Unbillable'],
            ['field' => 'invoiced_at',       'type' => 'datetime', 'onConflict' => 'update', 'mapped' => 'InvoicedAt'],
            ['field' => 'paid_at',           'type' => 'datetime', 'onConflict' => 'update', 'mapped' => 'PaidAt'],
            ['field' => 'notes',             'type' => 'string',   'onConflict' => 'update', 'mapped' => 'Notes'],
        ];
    }

    /** @test */
    public function it_can_import_timesheets_using_table_mode()
    {
        $file = $this->fakeCsv();

        $payload = [
            'table'         => 'timesheets',
            'file'          => $file,
            'disk'          => 'local',
            'mappings'      => $this->commonMappings(),
            'created_by_id' => $this->testUser->id,
        ];

        // dispatch_sync(new CsvImport($payload));
        CsvImport::dispatchSync($payload);

        $this->assertDatabaseHas('timesheets', [
            'id'                 => 1,
            'created_by'         => $this->testUser->id,
            'client_id'          => $this->testClient->id,
            'service_id'         => $this->testService->id,
            'unbillable_minutes' => 10,
            'notes'              => 'Test note A',
        ]);

        $this->assertDatabaseHas('timesheets', [
            'id'                 => 2,
            'created_by'         => $this->testUser->id,
            'client_id'          => $this->testClient->id,
            'service_id'         => $this->testService->id,
            'unbillable_minutes' => 0,
        ]);

        // $this->assertDatabaseCount('audit_trails', 1);
        $audit     = AuditTrail::where('event', 'csv_import')->first();
        $newValues = json_decode($audit->new_values, true);
        $this->assertEquals([1, 2], $newValues['inserted']);
        $this->assertEquals(CsvImport::class, $audit->auditable_type);
        $audit->delete();
    }

    /** @test */
    public function it_can_import_timesheets_using_model_mode()
    {
        $file = $this->fakeCsv();

        $payload = [
            'model'         => Timesheet::class,
            'file'          => $file,
            'disk'          => 'local',
            'mappings'      => $this->commonMappings(),
            'created_by_id' => $this->testUser->id,
        ];

        dispatch_sync(new CsvImport($payload));

        $this->assertDatabaseHas('timesheets', [
            'id'         => 1,
            'created_by' => $this->testUser->id,
            'client_id'  => $this->testClient->id,
            'notes'      => 'Test note A',
        ]);

        $this->assertDatabaseHas('timesheets', [
            'id'         => 2,
            'created_by' => $this->testUser->id,
            'service_id' => $this->testService->id,
        ]);

        // $this->assertDatabaseCount('audit_trails', 1);
        $audit     = AuditTrail::where('event', 'csv_import')->first();
        $newValues = json_decode($audit->new_values, true);
        $this->assertEquals([1, 2], $newValues['inserted']);
        $this->assertEquals(CsvImport::class, $audit->auditable_type);
        $audit->delete();
    }
}
