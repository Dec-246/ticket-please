<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\LoginUserRequest;
use App\Models\User;
use App\Traits\ApiResponses;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    use ApiResponses;

    public function login(LoginUserRequest $request) {

    // validate all request data
        $request->validated($request->all());

        // validate user
        if (!Auth::attempt($request->only('email', 'password'))) {
            return $this->error('Invalid creds', 401);
        }

        // if auth success, fetch user from DB.
        // fetch where email from DB matches email provided
        $user = User::firstWhere('email', $request->email);


        // return ok response
        return $this->ok(
            'Authenticated',
            [
                'token' => $user->createToken('API token for ' . $user->email)->plainTextToken
            ]
        );
    }
}
