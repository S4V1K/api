<?php

namespace App\Http\Controllers\Api\V1\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller
{
    /**
     * POST login
     *
     * authenticates user and returns 422 if the try is unsuccessful
     *
     * @response 422 {"error" => "The provied credentials are incorrect"}
     * @response 200 shows a welcoming message and a token
     */
    public function __invoke(LoginRequest $request)
    {
        $user = User::where('nickname', $request->nickname)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json([
                'error' => 'The provided credentials are incorrect.',
            ], 422);
        }
        $device = substr($request->userAgent() ?? '', 0, 255);

        return response()->json([
            'message' => 'Welcome, '.$user->nickname,
            'access_token' => $user->createToken($device)->plainTextToken,
        ]);
    }
}
