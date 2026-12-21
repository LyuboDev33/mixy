<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Company;
use App\Models\Role;
use App\Models\RoleUser;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws ValidationException
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            // User information
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:' . User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],

            // Company information
            'company_name' => ['required', 'string', 'max:255'],
            'bulstat' => ['required', 'unique:companies,bulstat'],
            'mol' => ['required', 'string', 'max:255'],
            'is_vat_registered' => ['required', 'boolean'],
        ]);

        $user = DB::transaction(function () use ($validated) {

            // Retrieve the B2B client role
            $role = Role::query()
                ->where('role_name', Role::CLIENT_TYPE_B2B)
                ->firstOrFail();

            // Create the user
            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
            ]);

            // Create the company
            $user->company()->create([
                'company_name' => $validated['company_name'],
                'bulstat' => $validated['bulstat'],
                'mol' => $validated['mol'],
                'is_vat_registered' => $validated['is_vat_registered'],
                'status' => Company::STATUS_PENDING,
                'approved_at' => null,
            ]);

            // Assign the B2B client role
            RoleUser::create([
                'user_id' => $user->id,
                'role_id' => $role->id,
            ]);

            return $user;
        });

        event(new Registered($user));

        // Company registrations require administrator approval.
        if ($user->company) {
            return redirect()
                ->route('login')
                ->with('success', 'Вашата фирмена регистрация беше успешна! В момента тя е в процес на преглед от нашия екип. Ще получите известие по имейл, когато Вашият профил бъде одобрен и активиран.');
        }


        Auth::login($user);

        return response()->noContent();
    }
}
