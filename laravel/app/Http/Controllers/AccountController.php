<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;

class AccountController extends Controller
{
    public function me(Request $r)
    {
        return response()->json(['user' => $r->user(), 'csrf_token' => csrf_token()]);
    }

    public function register(Request $r)
    {
        $r->merge(['email' => Str::lower(trim((string) $r->input('email')))]);
        $data = $r->validate(['full_name' => 'required|string|max:255', 'email' => 'required|email|max:255|unique:USER_ACCOUNT,email',
            'password' => ['required', 'confirmed', Password::min(12)->letters()->numbers()], 'role' => 'prohibited']);
        $user = User::create(['full_name' => $data['full_name'], 'email' => Str::lower($data['email']),
            'speaker_id' => 'SPK-'.Str::uuid(), 'password_hash' => Hash::make($data['password']), 'role' => 'contributor', 'date' => today()]);
        Auth::login($user);
        $r->session()->regenerate();

        return response()->json(['user' => $user, 'csrf_token' => csrf_token()], 201);
    }

    public function login(Request $r)
    {
        $data = $r->validate(['email' => 'required|email', 'password' => 'required|string']);
        if (! Auth::attempt(['email' => Str::lower($data['email']), 'password' => $data['password']])) {
            throw ValidationException::withMessages(['email' => __('The email or password is incorrect.')]);
        }
        $r->session()->regenerate();

        return response()->json(['user' => $r->user(), 'csrf_token' => csrf_token()]);
    }

    public function update(Request $r)
    {
        $r->merge(['email' => Str::lower(trim((string) $r->input('email')))]);
        $data = $r->validate(['full_name' => 'required|string|max:255', 'email' => ['required', 'email', 'max:255', Rule::unique('USER_ACCOUNT', 'email')->ignore($r->user()->user_id, 'user_id')],
            'current_password' => 'required|current_password', 'role' => 'prohibited']);
        $r->user()->update(['full_name' => $data['full_name'], 'email' => Str::lower($data['email'])]);

        return response()->json(['user' => $r->user()->fresh()]);
    }

    public function logout(Request $r)
    {
        Auth::logout();
        $r->session()->invalidate();
        $r->session()->regenerateToken();

        return response()->json(['csrf_token' => csrf_token()]);
    }
}
