<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Company;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdminCompaniesController extends Controller
{
    /**
     * Display all registered companies.
     *
     * @return View
     */
    public function index(): View
    {
        $companies = Company::with('user')
            ->orderBy('id', 'desc')
            ->paginate(15);

        return view('admin.Companies.Index', [
            'companies' => $companies,
        ]);
    }

    /**
     * Display the details of a specific company.
     *
     * @param int $company_id
     * @return View
     */
    public function show(int $company_id): View
    {
        $company = Company::with('user')
            ->findOrFail($company_id);

        return view('admin.Companies.Show', [
            'company'  => $company,
            'statuses' => Company::COMPANY_STATUSES
         ]);
    }

    /**
     * Update the company's approval status.
     *
     * @param Request $request
     * @param int $company_id
     * @return RedirectResponse
     */
    public function update(
        Request $request,
        int $company_id
    ): RedirectResponse {
        $validated = $request->validate([
            'status' => [
                'required',
                Rule::in([
                    Company::STATUS_PENDING,
                    Company::STATUS_APPROVED,
                    Company::STATUS_REJECTED,
                ]),
            ],
        ]);

        $company = Company::findOrFail($company_id);

        // Update the approval date.
        if ($validated['status'] === Company::STATUS_APPROVED) {

            if (!$company->approved_at) {
                $company->approved_at = now();
            }

        } else {

            $company->approved_at = null;
        }

        // Update the company status.
        $company->status = $validated['status'];

        $company->save();

        // Clear the cached B2B access information.
        Cache::forget(
            "user:{$company->user_id}:is_b2b_client"
        );

        return back()->with(
            'success',
            'Статусът на фирмата беше обновен успешно.'
        );
    }
}
