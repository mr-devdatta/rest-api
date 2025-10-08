<?php

namespace App\Http\Controllers\Api\V1\Users;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\UserRequest;
use App\Traits\HttpResponses;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use App\Http\Resources\UserResource;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{

    use HttpResponses;

    public function userRegister(UserRequest $request)
    {
        
        try {

            $input = [];
            $input['password'] = Hash::make($request->password);

            $data = array_merge($input, $request->validated());

            $user = User::create($data);

            $data = new UserResource($user);

            return $this->success($data, "User Registered Successfully", 201);
            
        } catch (\Throwable $th) {
            Log::error("User Register Error: ", $th->getMessage());
            return $this->error("", "Server Internal Error", 500);
        }
  
    }



    public function userLogin(Request $request)
    {
        try {

            $user = User::where('email', $request->email)->first();
            if(!$user) {
                return $this->error("", "User Not Found", 404);
            }

            if(Auth::attempt(['email' => $request->email, 'password' => $request->password])) {
                $loginData = Auth::user();
                if(!$loginData) {
                    return $this->error("", "User Not logged in", 404);
                }

                $data = new UserResource($loginData);
                $token = $loginData->createToken('token')->plainTextToken;

                return $this->success(['user' => $data, 'token' => $token], "User Logged in Successfully", 200);
            }else{
                return $this->error("", "Invalid Credentials",404);
            }
            
        } catch (\Throwable $th) {
            Log::error("User Login Error: ", $th->getMessage());
            return $this->error("", "Server Internal Error", 500);
        }    
    }



    public function userLogout()
    {
        try {
            
            $user = Auth::user();
            if(!$user) {
                return $this->error("", "User Not logged in", 404);
            }

            if($user && $user->currentAccessToken()) {
                $user->currentAccessToken()->delete();
            }

            return $this->success("", "User Logged out Successfully", 200);

        } catch (\Throwable $th) {
            Log::error("User Logout Error: ", $th->getMessage());
            return $this->error("", "Server Internal Error", 500);
        }
    }
}
