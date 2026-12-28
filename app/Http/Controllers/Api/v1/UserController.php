<?php

namespace App\Http\Controllers\Api\v1;

use App\Http\Controllers\Controller;
use App\Http\Requests\UserStoreRequest;
use App\Http\Requests\UserUpdateRequest;
use App\Http\Resources\UserResource;
use App\Jobs\CreateMinerCabinet;
use App\Models\User;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:api', ['except' => ['login', 'logout']]);
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email:rfc',
            'password' => 'required'
        ]);

        if (!$token = auth()->attempt($credentials)) {
            return response()->json(['error' => 'Пара email/пароль не совпадают'], 401);
        }
//        if (auth()->user()->email_verified_at === null) {
//            auth()->logout();
//            return response()->json(['error' => 'Вы должны подтвердить почту'], 401);
//        }

        return $this->respondWithToken($token);
    }

    public function me()
    {
        return response()->json(new UserResource(auth()->user()));
    }

    public function logout()
    {
        auth()->logout();

        return response()->json(['message' => 'Successfully logged out']);
    }

    public function refresh()
    {
        return $this->respondWithToken(auth()->refresh());
    }

    // NDA: referral-assisted registration and referral lookup omitted.

    public function update(UserUpdateRequest $request, User $user)
    {
        $data = $request->validated();

        $user->update($data);
        $user->verified = true;
        $user->patronymic = $data['patronymic'];

        $user->save();

        auth()->user()->refresh();

        return $this->refresh();
    }

    protected function respondWithToken($token)
    {
        return response()->json([
            'access_token' => $token,
            'token_type' => 'bearer',
            'expires_in' => auth()->factory()->getTTL() * 60,
            'user' => new UserResource(auth()->user())
        ]);
    }

    public function verifyEmail(EmailVerificationRequest $request){
        $request->fulfill();
        return response()->json($request->all());
    }

}
