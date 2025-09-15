<?php

namespace App\Http\Controllers\Api\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function login(Request $request)
    {
        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials)) {
            $data['token']= auth()->user()->createToken('Token_Name')->plainTextToken;
            return ApiResponse::sendResponse('200','you are logged in with your email',$data);
        }

        $credentials = $request->only('phone_number', 'password');

        if (Auth::attempt($credentials)) {
            $data['token']= auth()->user()->createToken('Token_Name')->plainTextToken;
            return ApiResponse::sendResponse('200','you are logged in with your phone number',$data);
        }

        return response()->json(['error' => 'Unauthorized'], 401);
    }
}
