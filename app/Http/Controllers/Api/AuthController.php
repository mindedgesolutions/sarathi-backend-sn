<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\Auth\CaptchaService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Log;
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
    }

    // -----------------------

    public function logout() {}
}
