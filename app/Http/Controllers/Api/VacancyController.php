<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreVacancyRequest;
use App\Http\Resources\VacancyResource;
use App\Models\Company;
use App\Models\Vacancy;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;

/**
 * Class VacancyController
 *
 * Provides API endpoints for vacancy management, including a public-facing
 * job board with filtering capabilities and internal CRUD operations for companies.
 */
class VacancyController extends Controller
{
    use AuthorizesRequests;

    /**
     * List of public vacancies.
     *
     * GET /api/v1/public/vacancies
     *
     * Retrieves all active and published vacancies across the platform,
     * supporting filters for location, employment type, and text search.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Resources\Json\AnonymousResourceCollection
     */
    public function publicIndex(Request $request)
    {
        $query = Vacancy::withoutCompanyScope()
            ->published()
            ->active()
            ->with('company')
            ->latest();

        // Optional filters
        if ($request->has('location')) {
            $query->byLocation($request->location);
        }

        if ($request->has('employment_type')) {
            $query->byEmploymentType($request->employment_type);
        }

        if ($request->has('search')) {
            $query->search($request->search);
        }

        $vacancies = $query->paginate(15);

        return VacancyResource::collection($vacancies);
    }

    /**
     * Details of single vacancy.
     *
     * GET /api/v1/public/vacancies/{id}
     *
     * Fetches a specific published vacancy by its ID, bypassing the default company scope.
     *
     * @param  int|string  $id
     * @return \App\Http\Resources\VacancyResource
     */
    public function publicShow($id)
    {
        $vacancy = Vacancy::withoutCompanyScope()
            ->with('company')
            ->published()
            ->findOrFail($id);

        return new VacancyResource($vacancy);
    }

    /**
     * Create a new vacancy for a specific company.
     *
     * POST /api/v1/companies/{company}/vacancies
     *
     * Authorizes the user, validates company ownership, and automatically handles
     * the publication timestamp based on the vacancy status.
     *
     * @param  \App\Http\Requests\StoreVacancyRequest  $request
     * @param  \App\Models\Company  $company
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(StoreVacancyRequest $request, Company $company)
    {
        // Authorize: check if user can create vacancies
        $this->authorize('create', Vacancy::class);

        // Additional validation: ensure user has access to this company
        $user = auth()->user();

        if (! $user->hasGlobalAccess() && $user->company_id !== $company->id) {
            return response()->json([
                'message' => 'Unauthorized. You can only create vacancies for your own company.',
            ], 403);
        }

        // Create vacancy
        $data = $request->validated();
        $data['company_id'] = $company->id;

        // Auto-set published_at if status is published
        if ($data['status'] === Vacancy::STATUS_PUBLISHED && empty($data['published_at'])) {
            $data['published_at'] = now();
        }

        $vacancy = Vacancy::create($data);

        return response()->json([
            'message' => 'Vacancy created successfully.',
            'data' => new VacancyResource($vacancy->load('company')),
        ], 201);
    }

    /**
     * Update an existing vacancy.
     *
     * PUT /api/v1/companies/{company}/vacancies/{vacancy}
     *
     * Updates an existing vacancy after ensuring ownership and authorization.
     * Manages the publication timestamp if the status is transitioned to published.
     *
     * @param  \App\Http\Requests\StoreVacancyRequest  $request
     * @param  \App\Models\Company  $company
     * @param  \App\Models\Vacancy  $vacancy
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(StoreVacancyRequest $request, Company $company, Vacancy $vacancy)
    {
        $this->authorize('update', $vacancy);

        // Ensure vacancy belongs to the company in the route
        if ($vacancy->company_id !== $company->id) {
            return response()->json([
                'message' => 'Vacancy does not belong to this company.',
            ], 404);
        }

        $data = $request->validated();

        // Auto-set published_at if status changes to published
        if ($data['status'] === Vacancy::STATUS_PUBLISHED && ! $vacancy->published_at) {
            $data['published_at'] = now();
        }

        $vacancy->update($data);

        return response()->json([
            'message' => 'Vacancy updated successfully.',
            'data' => new VacancyResource($vacancy->fresh()->load('company')),
        ]);
    }

    /**
     * Delete a vacancy.
     *
     * DELETE /api/v1/companies/{company}/vacancies/{vacancy}
     *
     * Authorizes and removes a vacancy record after verifying company association.
     *
     * @param  \App\Models\Company  $company
     * @param  \App\Models\Vacancy  $vacancy
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy(Company $company, Vacancy $vacancy)
    {
        $this->authorize('delete', $vacancy);

        if ($vacancy->company_id !== $company->id) {
            return response()->json([
                'message' => 'Vacancy does not belong to this company.',
            ], 404);
        }

        $vacancy->delete();

        return response()->json([
            'message' => 'Vacancy deleted successfully.',
        ], 200);
    }
}