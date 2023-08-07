<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\SubconUser;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        if (! Auth::attempt($request->only('username', 'password'))) {
            return response()->json([
                'message' => 'Unauthorized'
            ], 401);
        }

        $user = User::select('id','username','name','role')->where('username', $request->username)->firstOrFail();
        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'message' => 'Login success',
            'access_token' => $token,
            'token_type' => 'Bearer',
            'data' => $user
        ]);
    }
    public function login_mobile(Request $request)
    {
        $user = SubconUser::where([
            'username' => $request->username,
            'password' => $request->password
        ])->first();

        // update player_id to subconuser
        if ($user) {
            $user->player_id = $request->player_id;
            $user->save();
        }
        if (!$user) {
            return response()->json([
                'message' => 'Unauthorized'
            ], 401);
        }
        return response()->json([
            'message' => 'Login success',
            'data' => $user
        ]);
    }
    // logout method delete
    public function logout(Request $request)
    {
        $request->session()->invalidate();
        $request->user()->tokens()->delete();
        return response()->json([
            'message' => 'Logout success'
        ]);
    }
}
