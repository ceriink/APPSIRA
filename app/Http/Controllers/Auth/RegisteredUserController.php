<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Resident;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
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
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'username' => ['nullable', 'string', 'lowercase', 'alpha_dash', 'min:3', 'max:30', 'unique:'.User::class],
            'nik' => ['required', 'digits:16'],
            'kk_number' => ['required', 'digits:16'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        if ($request->filled('username') && User::query()->whereRaw('LOWER(email) = ?', [$request->input('username')])->exists()) {
            throw ValidationException::withMessages([
                'username' => 'Username tersebut sudah digunakan.',
            ]);
        }

        if (User::query()->whereRaw('LOWER(username) = ?', [$request->input('email')])->exists()) {
            throw ValidationException::withMessages([
                'email' => 'Email tersebut sudah digunakan sebagai username.',
            ]);
        }

        $user = DB::transaction(function () use ($request): User {
            $resident = Resident::with('family')
                ->where('nik', $request->string('nik')->value())
                ->whereHas('family', fn ($query) => $query->where('kk_number', $request->string('kk_number')->value()))
                ->lockForUpdate()
                ->first();

            if (
                ! $resident ||
                mb_strtolower(trim($resident->name)) !== mb_strtolower(trim($request->string('name')->value())) ||
                $resident->user()->exists()
            ) {
                throw ValidationException::withMessages([
                    'nik' => 'Data nama, NIK, dan nomor KK tidak cocok atau sudah terdaftar.',
                ]);
            }

            return User::create([
                'resident_id' => $resident->id,
                'subscription_id' => $resident->subscription_id,
                'nik' => $resident->nik,
                'name' => $resident->name,
                'address' => $resident->family->address,
                'email' => $request->string('email')->value(),
                'username' => $request->input('username') ?: null,
                'password' => $request->string('password')->value(),
                'role' => 'warga',
                'is_verified' => true,
            ]);
        });

        event(new Registered($user));

        Auth::login($user);
        $request->session()->regenerate();

        return redirect(route('dashboard', absolute: false));
    }
}
