<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Tymon\JWTAuth\Exceptions\JWTException;
use Tymon\JWTAuth\Facades\JWTAuth;

class UserController extends Controller
{
   public function register(Request $request){
    $input =$request->validate([
         'name' => 'required',
         'email' => 'required|email|unique:users,email',
         'password'=>'required|min:6',
    ]);
    $input['password']=Hash::make($request->password);
            $input['profile'] = url('upload/default.png'); // default image
        if ($request->hasFile('profile')) {
            $file = $request->file('profile');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move('upload', $filename);
            $input['profile'] = url('upload/'.$filename);
        }

    $insert=User::create($input);
    $token=JWTAuth::fromUser($insert);
    if($insert){
        return response()->json([
            'status' =>201,
            'message' =>'Register Successfully',
            'token' => $token
        ]);
    }else{
         return response()->json([
            'status' => 404,
            'message' =>'Register Not Successfully',
            'token' => $token
        ]);
     }
   }
   public function Login(Request $request){
    $credentials =$request->only('email','password');
    if(!$token = JWTAuth::attempt($credentials)){
       return response()->json([
            'status' => 404,
            'message' =>'Invalid email or password',
            'token' => $token
        ]);

    }
     $user = auth()->user();
    return response()->json([
        'status' => 201,
        'message' => 'Login Successfully',
        'token' => $token,
        'role' => $user->role
    ]);

   }
   public function Logout()
    {
            try {
                JWTAuth::invalidate(JWTAuth::getToken());
                return response()->json(['message' => 'Successfully logged out']);
            } catch (JWTException $e) {
                return response()->json(['error' => 'Failed to logout, please try again'], 500);
            }
    }
}
