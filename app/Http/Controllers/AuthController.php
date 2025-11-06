<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use Dotenv\Repository\RepositoryInterface;
use Illuminate\Support\Facades\Validator;

use function PHPSTORM_META\map;

class AuthController extends Controller
{
    public function login(Request $request){
        $validator=Validator::make($request->all(),[
            'email'=>'required|string|email',
            'password'=>'required|string|min:8',
        ]);

        if($validator->fails()){
            $errors=$validator->errors()->all();
            $errorMessage=implode(', ',$errors);
            return response()->json([$errorMessage],422);
        }

        $user=User::where('email',$request->email)->first();

        if(!$user||!Hash::check($request->password,$user->password)){
            return response()->json([
                'message'=>'informasi login tidak sesuai',
            ],401);
        }

        $token=$user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'message'=>'login berhasil',
            'user'=>$user,
            'token'=>$token,
        ],201);
    }

    public function logout(Request $request){
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'message'=>'logout berhasil',
        ],200);
    }

    public function register(Request $request){
        $validator=Validator::make($request->all(),[
            'name'=>'required|string|max:50',
            'email'=>'required|string|email',
            'password'=>'required|string|min:8',
        ]);

        if($validator->fails()){
            $errors=$validator->errors()->all();
            $errorMessage=implode(', ',$errors);
            return response()->json([$errorMessage],422);
        }

        $user=User::create([
            'name'=>$request->name,
            'email'=>$request->email,
            'password'=>Hash::make($request->password),
        ]);

        $token=$user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'message'=>'user telah terdaftar',
            'user'=>$user,
            'token'=>$token,
        ],201);
    }
}
