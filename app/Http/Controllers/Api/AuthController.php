<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\Auth\CaptchaService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    public function generate(CaptchaService $captcha)
    {
        return response()->json($captcha->generate());
    }

    // -----------------------

    public function login(Request $request, CaptchaService $captcha)
    {
        $validator = Validator::make($request->all(), [
            'username' => 'required',
            'password' => 'required',
            'captcha' => 'required',
            'captchaKey' => 'required',
        ], [
            'username.required' => 'Username is required',
            'password.required' => 'Password is required',
            'captcha.required' => 'Captcha is required',
            'captchaKey.required' => 'Captcha key is required',
        ]);

        if ($validator->fails()) {
            return response()->json(
                [
                    'errors' => $validator->errors()
                ],
                Response::HTTP_UNPROCESSABLE_ENTITY
            );
        }

        $valid = $captcha->validate(
            $request->captchaKey,
            $request->captcha
        );

        if (!$valid) {
            return response()->json(
                [
                    'errors' => ['Captcha is incorrect']
                ],
                Response::HTTP_UNAUTHORIZED
            );
        }

        $credentials = [
            'email' => base64_decode($request->input('username')),
            'password' => base64_decode($request->input('password')),
        ];

        if (!Auth::guard('web')->attempt($credentials)) {
            return response()->json(['errors' => 'Incorrect email or password'], Response::HTTP_UNAUTHORIZED);
        }

        $request->session()->regenerate();

        return response()->json(['data' => 'success'], Response::HTTP_OK);
    }

    // -----------------------

    public function logout(Request $request)
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return response()->json([
            'data' => 'Logged out successfully'
        ], Response::HTTP_OK);
    }

    // -----------------------

    public function currentUser()
    {
        $data = request()->user();
        $data->role = $data->getRoleNames()->first();
        $data->makeHidden('roles');

        return response()->json(['data' => $data], Response::HTTP_OK);
    }
}
