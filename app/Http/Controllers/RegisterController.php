<?php

namespace App\Http\Controllers;

use App\Models\Products;
use App\Models\Register;
use GuzzleHttp\Promise\Create;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;



use function Pest\Laravel\json;

class RegisterController extends Controller
{
    //
    public function register(Request $request){
        $request->validate([
            'name'=>'required|string',
            'email'=>'required|email',
            'password'=>'required|integer'
        ]);

        if(!$request){
            return response()->json([
                'status'=>false,
                'message'=>'fields or required'
            ]);
        }

        $register = Register::create([
            'name'=>$request->input('name'),
            'email'=>$request->input('email'),
            'password'=>$request->input('password')
        ]);

        $token=$register->CreateToken('apitoken')->plainTextToken;

      return response()->json([
        'user'=>$register,
        'token'=>$token

      ]);
        
    }


    public function login(Request $request){
        $request->validate([
            'email'=>'required|string',
            'password'=>'required|integer'

        ]);

        $log = Register::where('email',$request->input('email'))->first();

        if(!$log){
            return response()->json([
                'status'=>false,
                'message'=>'invalid Credentials'
            ]);
        }

        $token = $log->CreateToken('authtoken')->plainTextToken;

        return response()->json([
            'status'=>true,
            'token'=>$token,
            'data'=>$log,
            'message'=>'successfully loged in'
        ]);
    }


    public function create(Request $request){
        $request->validate([
            'name'=>'required|string',
            'price'=>'required|integer',
            'description'=>'required|string'
        ]);


        $user = Auth::user();

        if(!$user){
            return response()->json([
                'status'=>false,
                'message'=>'invalid credentials'
            ]);

        }

        $create = Products::create([
            'name'=>$request->input('name'),
            'price'=>$request->input('price'),
            'description'=>$request->input('description'),
            'register_id'=>Auth::id()
        ]);

        if($user){
              Mail::raw("New Product Created : $create->name", function($message) use($user){
                $message->to($user->email)->Subject('Product created');

              });

        }

       

        return response()->json([
            'status'=>'true',
            'data'=>$create,
            'message'=>'successfully created'

        ]);
    }

    public function view(Request $request){
        $view = Products::where('register_id',Auth::id())->get();

        return response()->json([
            'status'=>true,
            'data'=>$view,
            'message'=>'successfully get the result'
        ]);


    }


    public function update(Request $request){

          $request->validate([
            'name'=>'required|string',
            'price'=>'required|integer',
            'description'=>'required|string'
        ]);

        $user = Auth::user();

        if(!$user){
            return response()->json([
                'status'=>false,
                'message'=>'unathenticated'
            ]);
        }

        $update = Products::where('register_id', Auth::id())->first();

        $update->update([
            'name'=>$request->input('name'),
            'price'=>$request->input('price'),
            'description'=>$request->input('description')
        ]);

        return response()->json([
            'status'=>true,
            'data'=>$update,
            'message'=>'successfully updated'
        ]);
       
        
    }

    public function delete(Request $request){
        $del = Products::where('register_id', Auth::id())->first();

        $del->delete();

        return response()->json([
            'status'=>true,
            'message'=>'successfully completed'
        ]);
    }
}
