<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Company;

class AuthController extends Controller
{
    public function login(Request $r)
    {
        $r->validate([
            'username' => 'required',
            'password' => 'required',
            'company_code' => 'required',
        ]);

        $user = User::where('username', $r->username)->first();
        $company = Company::where('code', $r->company_code)->first();

        if (!$user || !$company || $user->company_id !== $company->id || !Hash::check($r->password, $user->password)) {
            return response()->json(['error' => 'Invalid credentials'], 401);
        }

        if (!$user->is_active) {
            return response()->json(['error' => 'User inactive'], 403);
        }

        $token = $user->createToken('webtoken')->plainTextToken;

        return response()->json([
            'token' => $token,
            'user' => $user,
            'company' => $company
        ]);
    }

    public function logout(Request $r)
    {
        $r->user()->currentAccessToken()->delete();
        return response()->json(['message' => 'Logged out']);
    }

    public function user(Request $request)
    {
        $user = $request->user()->load('company');
        return response()->json($user);
    }

}
