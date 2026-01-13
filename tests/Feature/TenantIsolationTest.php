<?php

namespace Tests\Feature;

use App\Models\Attendance;
use App\Models\Company;
use App\Models\LeaveRequest;
use App\Models\User;
use App\Models\Vacancy;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TenantIsolationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    /** @test */
    public function company_admin_only_sees_own_vacancies()
    {
        $adminA = User::where('email', 'admin@itconnect.com')->first();
        $this->actingAs($adminA);

        $vacancies = Vacancy::all();

        foreach ($vacancies as $vacancy) {
            $this->assertEquals($adminA->company_id, $vacancy->company_id);
        }
    }

    /** @test */
    public function hr_from_company_a_cannot_edit_company_b_vacancy()
    {
        $hrA = User::where('email', 'hr@itconnect.com')->first();
        $vacancyB = Vacancy::whereHas('company', function ($q) {
            $q->where('subdomain', 'techsolutions');
        })->first();

        $response = $this->actingAs($hrA)
            ->put(route('vacancies.update', $vacancyB->id), [
                'title' => 'Hacked Title',
                'description' => 'Test',
                'location' => 'Test',
                'employment_type' => 'full-time',
                'status' => 'published',
            ]);

        $response->assertStatus(404);

        $this->assertDatabaseMissing('vacancies', [
            'id' => $vacancyB->id,
            'title' => 'Hacked Title',
        ]);
    }

    /** @test */
    public function company_admin_cannot_approve_other_company_leave()
    {
        $adminA = User::where('email', 'admin@itconnect.com')->first();
        $leaveB = LeaveRequest::whereHas('user', function ($q) {
            $q->where('email', 'ana@techsolutions.com');
        })->first();

        $response = $this->actingAs($adminA)
            ->putJson(route('leaves.update-status', $leaveB->id), [
                'status' => 'approved',
            ]);

        $response->assertStatus(404);

        $this->assertDatabaseHas('leave_requests', [
            'id' => $leaveB->id,
            'status' => $leaveB->status, // Unchanged
        ]);
    }

    /** @test */
    public function employee_cannot_cancel_other_employee_leave()
    {
        $empA = User::where('email', 'luka@itconnect.com')->first();
        $leaveB = LeaveRequest::whereHas('user', function ($q) {
            $q->where('email', 'ana@techsolutions.com');
        })->first();

        $response = $this->actingAs($empA)
            ->deleteJson(route('leaves.cancel', $leaveB->id));

        $response->assertStatus(404);
    }

    /** @test */
    public function company_admin_only_sees_own_company_attendance()
    {
        $adminA = User::where('email', 'admin@itconnect.com')->first();
        $response = $this->actingAs($adminA)
            ->get(route('attendance.index'));

        $response->assertStatus(200);
        $attendances = Attendance::all();

        foreach ($attendances as $attendance) {
            $this->assertEquals($adminA->company_id, $attendance->company_id);
        }
    }

    /** @test */
    public function employee_cannot_view_other_company_profile()
    {
        $empA = User::where('email', 'luka@itconnect.com')->first();
        $empB = User::where('email', 'ana@techsolutions.com')->first();

        $response = $this->actingAs($empA)
            ->get(route('profile.show', $empB->id));

        $response->assertStatus(403);
    }

    /** @test */
    public function manager_can_view_subordinate_profile()
    {
        $manager = User::where('email', 'admin@itconnect.com')->first();
        $subordinate = User::where('manager_id', $manager->id)->first();

        $response = $this->actingAs($manager)
            ->get(route('profile.show', $subordinate->id));

        $response->assertStatus(200);
    }

    /** @test */
    public function global_admin_sees_all_companies_data()
    {
        $admin = User::where('email', 'admin@nexus.com')->first();

        $this->actingAs($admin);

        $vacanciesA = Vacancy::withoutCompanyScope()
            ->where('company_id', Company::where('subdomain', 'itconnect')->first()->id)
            ->count();

        $vacanciesB = Vacancy::withoutCompanyScope()
            ->where('company_id', Company::where('subdomain', 'techsolutions')->first()->id)
            ->count();

        $this->assertGreaterThan(0, $vacanciesA);
        $this->assertGreaterThan(0, $vacanciesB);
    }
}
