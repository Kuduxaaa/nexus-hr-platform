<?php

namespace App\Http\Controllers;

use App\Models\Company;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

/**
 * Class CompanyController
 *
 * Handles administrative operations for companies, including registration,
 * profile updates, and logo management with multi-tenant access control.
 */
class CompanyController extends BaseController
{
    use AuthorizesRequests;

    /**
     * CompanyController constructor.
     *
     * Initializes resource authorization for the Company model.
     */
    public function __construct()
    {
        $this->authorizeResource(Company::class, 'company');
    }

    /**
     * Display a listing of companies or redirect based on user role.
     *
     * Global admins see all companies, while company admins are 
     * redirected to their own company's edit page.
     *
     * @return \Illuminate\View\View|\Illuminate\Http\RedirectResponse
     */
    public function index()
    {
        $user = Auth::user();

        if ($user->hasGlobalAccess()) {
            $companies = Company::withCount(['users', 'activeUsers'])->latest()->paginate(12);

            return view('dashboard.companies.index', compact('companies'));
        }

        if ($user->isCompanyAdmin() && $user->company_id) {
            return redirect()->route('companies.edit', $user->company_id);
        }

        return abort(403);
    }

    /**
     * Show the form for creating a new company.
     *
     * @return \Illuminate\View\View
     */
    public function create()
    {
        return view('dashboard.companies.create');
    }

    /**
     * Store a newly created company in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'subdomain' => 'required|string|max:50|unique:companies,subdomain',
            'logo' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('logo')) {
            $validated['logo'] = $request->file('logo')->store('logos', 'public');
        }

        Company::create($validated);

        return redirect()->route('companies.index')->with('success', 'Company created successfully.');
    }

    /**
     * Show the form for editing the specified company.
     *
     * @param  \App\Models\Company  $company
     * @return \Illuminate\View\View
     */
    public function edit(Company $company)
    {
        return view('dashboard.companies.edit', compact('company'));
    }

    /**
     * Update the specified company in storage.
     *
     * Handles logo replacement by deleting the old file if a new one is uploaded.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Company  $company
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, Company $company)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'logo' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('logo')) {
            if ($company->logo) {
                Storage::disk('public')->delete($company->logo);
            }

            $validated['logo'] = $request->file('logo')->store('logos', 'public');
        }

        $company->update($validated);

        if (auth()->user()->isAdmin()) {
            return redirect()->route('companies.index')->with('success', 'Company updated.');
        }

        return back()->with('success', 'Company settings updated.');
    }

    /**
     * Remove the specified company from storage.
     *
     * Cleans up the associated logo file from storage before deleting the record.
     *
     * @param  \App\Models\Company  $company
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(Company $company)
    {
        if ($company->logo) {
            Storage::disk('public')->delete($company->logo);
        }
        $company->delete();

        return back()->with('success', 'Company deleted.');
    }
}