<?php

namespace Tests\Feature;

use App\Models\Company;
use App\Models\User;
use App\Models\Vacancy;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class VacancyApiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    /** @test */
    public function guest_can_view_published_vacancies()
    {
        $response = $this->getJson('/api/v1/public/vacancies');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    '*' => [
                        'id',
                        'title',
                        'company',
                        'description',
                        'location',
                        'employment_type',
                        'status',
                    ],
                ],
            ]);

        // Should only see published
        $this->assertEquals('published', $response->json('data.0.status'));
    }

    /** @test */
    public function guest_cannot_see_draft_vacancies()
    {
        $response = $this->getJson('/api/v1/public/vacancies');
        $data = $response->json('data');

        foreach ($data as $vacancy) {
            $this->assertNotEquals('draft', $vacancy['status']);
        }
    }

    /** @test */
    public function guest_can_view_single_published_vacancy()
    {
        $vacancy = Vacancy::where('status', 'published')->first();
        $response = $this->getJson("/api/v1/public/vacancies/{$vacancy->id}");

        $response->assertStatus(200)
            ->assertJson([
                'data' => [
                    'id' => $vacancy->id,
                    'title' => $vacancy->title,
                    'status' => 'published',
                ],
            ]);
    }

    /** @test */
    public function guest_can_filter_vacancies_by_location()
    {
        $response = $this->getJson('/api/v1/public/vacancies?location=Tbilisi');
        $response->assertStatus(200);
        $data = $response->json('data');

        foreach ($data as $vacancy) {
            $this->assertStringContainsString('Tbilisi', $vacancy['location']);
        }
    }

    /** @test */
    public function guest_can_filter_vacancies_by_employment_type()
    {
        $response = $this->getJson('/api/v1/public/vacancies?employment_type=full-time');
        $response->assertStatus(200);
        $data = $response->json('data');

        foreach ($data as $vacancy) {
            $this->assertEquals('full-time', $vacancy['employment_type']);
        }
    }

    /** @test */
    public function hr_can_create_vacancy_for_own_company()
    {
        $hr = User::where('email', 'hr@itconnect.com')->first();
        $company = $hr->company;

        $response = $this->actingAs($hr, 'sanctum')
            ->postJson("/api/v1/companies/{$company->id}/vacancies", [
                'title' => 'Backend Developer',
                'description' => 'Experienced backend developer needed.',
                'location' => 'Tbilisi',
                'employment_type' => 'full-time',
                'status' => 'published',
                'expiration_date' => now()->addDays(30)->format('Y-m-d'),
            ]);

        $response->assertStatus(201)
            ->assertJson([
                'message' => 'Vacancy created successfully.',
                'data' => [
                    'title' => 'Backend Developer',
                    'company' => [
                        'id' => $company->id,
                    ],
                ],
            ]);

        $this->assertDatabaseHas('vacancies', [
            'title' => 'Backend Developer',
            'company_id' => $company->id,
        ]);
    }

    /** @test */
    public function hr_cannot_create_vacancy_for_other_company()
    {
        $hrCompanyA = User::where('email', 'hr@itconnect.com')->first();
        $companyB = Company::where('subdomain', 'techsolutions')->first();

        $response = $this->actingAs($hrCompanyA, 'sanctum')
            ->postJson("/api/v1/companies/{$companyB->id}/vacancies", [
                'title' => 'Hacker Attempt',
                'description' => 'Trying to create vacancy for other company',
                'location' => 'Remote',
                'employment_type' => 'full-time',
                'status' => 'published',
            ]);

        $response->assertStatus(403)
            ->assertJson([
                'message' => 'Unauthorized. You can only create vacancies for your own company.',
            ]);

        $this->assertDatabaseMissing('vacancies', [
            'title' => 'Hacker Attempt',
        ]);
    }

    /** @test */
    public function employee_cannot_create_vacancy()
    {
        $employee = User::where('email', 'luka@itconnect.com')->first();
        $company = $employee->company;

        $response = $this->actingAs($employee, 'sanctum')
            ->postJson("/api/v1/companies/{$company->id}/vacancies", [
                'title' => 'Unauthorized Vacancy',
                'description' => 'Employee trying to create vacancy',
                'location' => 'Tbilisi',
                'employment_type' => 'full-time',
                'status' => 'published',
            ]);

        $response->assertStatus(403);

        $this->assertDatabaseMissing('vacancies', [
            'title' => 'Unauthorized Vacancy',
        ]);
    }

    /** @test */
    public function global_admin_can_create_vacancy_for_any_company()
    {
        $admin = User::where('email', 'admin@nexus.com')->first();
        $company = Company::first();

        $response = $this->actingAs($admin, 'sanctum')
            ->postJson("/api/v1/companies/{$company->id}/vacancies", [
                'title' => 'Admin Created Vacancy',
                'description' => 'Global admin test',
                'location' => 'Remote',
                'employment_type' => 'contract',
                'status' => 'draft',
            ]);

        $response->assertStatus(201);

        $this->assertDatabaseHas('vacancies', [
            'title' => 'Admin Created Vacancy',
            'company_id' => $company->id,
        ]);
    }

    /** @test */
    public function unauthenticated_user_cannot_create_vacancy()
    {
        $company = Company::first();

        $response = $this->postJson("/api/v1/companies/{$company->id}/vacancies", [
            'title' => 'Unauthorized',
            'description' => 'Test',
            'location' => 'Test',
            'employment_type' => 'full-time',
            'status' => 'published',
        ]);

        $response->assertStatus(401);
    }

    /** @test */
    public function vacancy_requires_valid_data()
    {
        $hr = User::where('email', 'hr@itconnect.com')->first();
        $company = $hr->company;

        $response = $this->actingAs($hr, 'sanctum')
            ->postJson("/api/v1/companies/{$company->id}/vacancies", [
                'title' => '', // Missing required
                'employment_type' => 'invalid-type', // Invalid
            ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['title', 'description', 'location', 'employment_type']);
    }
}
