<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use App\Models\Company;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ProfileController extends Controller
{

    /**
     * Show the dashboard
     *
     */
    public function dashboard () {
        return view('Backend.dashboard', [
            'statuses' => Company::COMPANY_STATUSES
        ]);
    }

    /**
     * Display the user's profile form.
     *
     * @return View
     */
    public function edit(Request $request): View
    {
        $user = $request->user()->load('company');

        return view('Backend.profile', [
            'user' => $user,
        ]);
    }

    /**
     * Update the user's profile information.
     *
     * @return RedirectResponse
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $user = $request->user();

        $user->fill($request->validated());

        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }

        $user->save();

        return redirect()
            ->route('profile.edit')
            ->with('success', 'Вашият профил беше обновен успешно.');
    }

    /**
     * Delete the user's account.
     *
     * @return RedirectResponse
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('login')
            ->with('success', 'Вашият профил беше изтрит успешно.');
    }
}
