<?php

namespace App\Http\Controllers;

use App\Models\Usuario;
use Illuminate\Support\Facades\Hash;
use App\Http\Requests\LoginRequest;
use App\Http\Requests\LoginTokenRequest;
use Illuminate\Http\JsonResponse;

class LoginController extends Controller
{
    /**
     * Login with email & password
     */
    public function login(LoginRequest $request): JsonResponse
    {
        $user = Usuario::where('Email', $request->email)->firstOrFail();

        if (! Hash::check($request->password, $user->Password)) {
            return response()->json(['error' => 'Credenciales inválidas.'], 401);
        }

        // optionally add the list of role names
        $user->roles_list = $user->roles->pluck('Nombre');

        $token = $user->createToken('API Personal Access')->accessToken;

        return response()->json([
            'success' => true,
            'data'    => $user,
            'roles'   => $user->roles_list,
            'token'   => $token,
            'msg'     => trans('messages.logged_in'),
        ]);
    }

    /**
     * Login (or register) via Office365 token
     */
    public function loginToken365(LoginTokenRequest $request): JsonResponse
    {
        $user = Usuario::where('Email', $request->email)->firstOrFail();

        // assume you have an Office365Id column on usuario
        if ($user->Office365Id === $request->token) {
            // existing mapping
        } elseif (empty($user->Office365Id)) {
            // first time, bind token
            $user->Office365Id = $request->token;
            $user->save();
        } else {
            return response()->json([
                'success' => false,
                'data'    => null,
                'msg'     => 'Token no coincide.',
            ], 401);
        }

        $user->roles_list = $user->roles->pluck('Nombre');
        $token = $user->createToken('API Personal Access')->accessToken;

        return response()->json([
            'success' => true,
            'data'    => $user,
            'roles'   => $user->roles_list,
            'token'   => $token,
            'msg'     => trans('messages.logged_in'),
        ]);
    }
}
