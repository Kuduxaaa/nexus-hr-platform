<?php

namespace App\Http\Controllers;

use App\Models\Vacancy;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Validation\Rule;

/**
 * Class VacancyController
 *
 * Manages the recruitment pipeline by handling the creation, display, 
 * modification, and removal of job vacancies within the system.
 */
class VacancyController extends BaseController
{
    use AuthorizesRequests, ValidatesRequests;

    /**
     * VacancyController constructor.
     *
     * Registers resource authorization for the Vacancy model.
     */
    public function __construct()
    {
        $this->authorizeResource(Vacancy::class, 'vacancy');
    }

    /**
     * Display a listing of the vacancies.
     *
     * Retrieves the latest vacancy records with pagination.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $vacancies = Vacancy::latest()->paginate(10);

        return view('dashboard.vacancies.index', compact('vacancies'));
    }

    /**
     * Show the form for creating a new vacancy.
     *
     * @return \Illuminate\View\View
     */
    public function create()
    {
        return view('dashboard.vacancies.create');
    }

    /**
     * Store a newly created vacancy in storage.
     *
     * Validates vacancy details including employment type and status 
     * against predefined model constants.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'location' => 'required|string|max:255',
            'employment_type' => ['required', Rule::in(Vacancy::EMPLOYMENT_TYPES)],
            'status' => ['required', Rule::in(Vacancy::STATUSES)],
            'expiration_date' => 'nullable|date|after:today',
        ]);

        Vacancy::create($validated);

        return redirect()->route('vacancies.index')
            ->with('success', 'Vacancy created successfully.');
    }

    /**
     * Show the form for editing the specified vacancy.
     *
     * @param  \App\Models\Vacancy  $vacancy
     * @return \Illuminate\View\View
     */
    public function edit(Vacancy $vacancy)
    {
        return view('dashboard.vacancies.edit', compact('vacancy'));
    }

    /**
     * Update the specified vacancy in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Vacancy  $vacancy
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, Vacancy $vacancy)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'location' => 'required|string|max:255',
            'employment_type' => ['required', Rule::in(Vacancy::EMPLOYMENT_TYPES)],
            'status' => ['required', Rule::in(Vacancy::STATUSES)],
            'expiration_date' => 'nullable|date',
        ]);

        $vacancy->update($validated);

        return redirect()->route('vacancies.index')
            ->with('success', 'Vacancy updated successfully.');
    }

    /**
     * Remove the specified vacancy from storage.
     *
     * @param  \App\Models\Vacancy  $vacancy
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(Vacancy $vacancy)
    {
        $vacancy->delete();

        return back()->with('success', 'Vacancy deleted successfully.');
    }
}