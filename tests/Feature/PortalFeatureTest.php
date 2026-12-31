<?php

namespace Tests\Feature;

use App\Models\ActivityLog;
use App\Models\Employee;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;
use ZipArchive;

class PortalFeatureTest extends TestCase
{
    use RefreshDatabase;

    public function test_employee_id_verification_handles_invalid_inactive_and_active_ids(): void
    {
        Employee::create([
            'employee_id' => 'EMP-100',
            'full_name' => 'Active Rep',
            'is_active' => true,
        ]);

        Employee::create([
            'employee_id' => 'EMP-200',
            'full_name' => 'Inactive Rep',
            'is_active' => false,
        ]);

        $this->post('/verify-employee', ['employee_id' => 'UNKNOWN-999'])
            ->assertSessionHasErrors([
                'employee_id' => 'Invalid Employee ID. Please check and try again.',
            ]);

        $this->post('/verify-employee', ['employee_id' => 'EMP-200'])
            ->assertSessionHasErrors([
                'employee_id' => 'Your account is currently deactivated. Please contact the administrator.',
            ]);

        $this->post('/verify-employee', ['employee_id' => 'emp-100'])
            ->assertRedirect(route('employee.generate'));

        $this->get('/generate')
            ->assertOk()
            ->assertSee('Active Rep')
            ->assertDontSee('Landscape (Wide)')
            ->assertSee('doctor_pincode', false)
            ->assertSee('Min 4, Max 6 pharmacies');
    }

    public function test_deactivating_employee_immediately_revokes_portal_access_while_preserving_logs(): void
    {
        $employee = Employee::create([
            'employee_id' => 'EMP-101',
            'full_name' => 'Field Rep',
            'is_active' => true,
        ]);

        $this->post('/verify-employee', ['employee_id' => 'EMP-101'])
            ->assertRedirect(route('employee.generate'));

        $samplePng = 'data:image/png;base64,'.base64_encode('fakepngbinarydata');

        $fourPharmacies = [
            ['name' => 'City Pharmacy', 'address' => '12 Main Road', 'pincode' => '400001', 'phone' => '9820054321'],
            ['name' => 'Apollo Care', 'address' => '14 Park Street', 'pincode' => '400002', 'phone' => '9820054322'],
            ['name' => 'MedPlus Store', 'address' => '22 Lake View', 'pincode' => '400003', 'phone' => '9820054323'],
            ['name' => 'Wellness Hub', 'address' => '88 Station Road', 'pincode' => '400004', 'phone' => '9820054324'],
        ];

        // Reject missing qualification, doctor_pincode, and fewer than 4 pharmacies
        $this->postJson('/generate/log', [
            'doctor_name' => 'Dr. Sharma',
            'pharmacy_name' => 'City Pharmacy',
            'pharmacies' => [
                ['name' => 'City Pharmacy', 'address' => '12 Main Road', 'phone' => 'dfskds vknjk'],
            ],
            'action_taken' => 'Generated',
        ])->assertStatus(422)->assertJsonValidationErrors([
            'doctor_qualification',
            'doctor_pincode',
            'pharmacies',
            'pharmacies.0.pincode',
            'pharmacies.0.phone',
        ]);

        $logResponse = $this->postJson('/generate/log', [
            'doctor_name' => 'Dr. Sharma',
            'doctor_qualification' => 'MBBS, MD',
            'doctor_pincode' => '400001',
            'pharmacy_name' => 'City Pharmacy, Apollo Care, MedPlus Store, Wellness Hub',
            'pharmacies' => $fourPharmacies,
            'action_taken' => 'Generated',
            'image_data' => $samplePng,
        ])->assertCreated();

        $storedPath = $logResponse->json('image_path');
        $this->assertNotNull($storedPath);
        \Illuminate\Support\Facades\Storage::disk('local')->assertExists($storedPath);

        $log = ActivityLog::firstOrFail();
        $this->get(route('employee.my-image', $log))->assertOk();

        // Another employee must not access someone else's generated image
        $otherEmployee = Employee::create([
            'employee_id' => 'EMP-102',
            'full_name' => 'Other Rep',
            'is_active' => true,
        ]);
        $this->post('/verify-employee', ['employee_id' => 'EMP-102'])
            ->assertRedirect(route('employee.generate'));
        $this->get(route('employee.my-image', $log))->assertForbidden();

        // Switch back to EMP-101 to test deactivation revocation
        $this->post('/verify-employee', ['employee_id' => 'EMP-101'])
            ->assertRedirect(route('employee.generate'));

        $employee->update(['is_active' => false]);

        $this->get('/generate')
            ->assertRedirect(route('employee.verify'))
            ->assertSessionHasErrors([
                'employee_id' => 'Your account is currently deactivated. Please contact the administrator.',
            ]);

        $this->assertDatabaseHas('activity_logs', [
            'employee_id_snapshot' => 'EMP-101',
            'doctor_name' => 'Dr. Sharma',
            'doctor_qualification' => 'MBBS, MD',
            'doctor_pincode' => '400001',
            'pharmacy_name' => 'City Pharmacy, Apollo Care, MedPlus Store, Wellness Hub',
            'action_taken' => 'Generated',
        ]);
    }

    public function test_employee_verification_is_rate_limited(): void
    {
        for ($i = 0; $i < 10; $i++) {
            $this->post('/verify-employee', ['employee_id' => 'MISSING']);
        }

        $this->post('/verify-employee', ['employee_id' => 'MISSING'])
            ->assertSessionHasErrors([
                'employee_id' => 'Too many verification attempts. Please wait a minute and try again.',
            ]);
    }

    public function test_admin_login_inactivity_timeout_employee_management_and_exports(): void
    {
        $admin = User::create([
            'name' => 'adminuser',
            'email' => 'admin@example.com',
            'password' => Hash::make('Secret@123'),
        ]);

        $this->post('/admin/login', [
            'login' => 'adminuser',
            'password' => 'Secret@123',
        ])->assertRedirect('/admin');

        $this->post('/admin/employees', [
            'employee_id' => 'EMP-300',
            'full_name' => 'Sneha Patel',
            'email_or_phone' => '9999999999',
            'region' => 'West',
            'is_active' => '1',
        ])->assertSessionHasNoErrors();

        $employee = Employee::where('employee_id', 'EMP-300')->firstOrFail();

        ActivityLog::create([
            'employee_ref_id' => $employee->id,
            'employee_id_snapshot' => $employee->employee_id,
            'employee_name_snapshot' => $employee->full_name,
            'doctor_name' => 'Dr. Mehta',
            'pharmacy_name' => 'Wellness Medicos',
            'action_taken' => ActivityLog::ACTION_DOWNLOADED,
            'created_at' => now(),
        ]);

        $this->patch("/admin/employees/{$employee->id}/toggle-status")
            ->assertSessionHas('employee_success');
        $this->assertFalse($employee->fresh()->is_active);

        // CSV Export
        $csvResponse = $this->get('/admin/logs/export?format=csv&action_taken=Downloaded');
        $csvResponse->assertOk();
        $csvContent = $csvResponse->streamedContent();
        $this->assertStringContainsString('EMP-300', $csvContent);
        $this->assertStringContainsString('Dr. Mehta', $csvContent);

        // XLSX Export
        $xlsxResponse = $this->get('/admin/logs/export?format=xlsx');
        $xlsxResponse->assertOk();
        $xlsxFile = $xlsxResponse->getFile()->getPathname();
        $zip = new ZipArchive();
        $this->assertTrue($zip->open($xlsxFile) === true);
        $this->assertNotFalse($zip->locateName('xl/worksheets/sheet1.xml'));
        $zip->close();

        // 30-minute inactivity timeout
        $this->withSession(['admin_last_activity' => now()->subMinutes(31)->timestamp])
            ->actingAs($admin)
            ->get('/admin')
            ->assertRedirect(route('admin.login'));
    }
}
