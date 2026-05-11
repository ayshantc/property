<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Session;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;


class UserController extends Controller
{
    public function show()
    {
        return view('account.signup');
    }

    public function signup()
    {
        
            request()->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255',
            'password' => 'required|string|max:8|confirmed',// This checks
            // if password matches confirm_password
            ]);

            // Create a new user instance
            $user = User::create([
                'name'=> request('name'),
                'email'=>request('email'),
                'password'=>Hash::make(request('password'))
            ]);

             Auth::login($user);
            Session::put('email',request('email'));
            Session::put('name',request('name'));
            return redirect('/')->with('success', 'User registered successfully!');
    }



    public function Showlog()
    {
         return view('account.Login');
    }

    public function login(Request $request)
    {
                    $log =request()->validate([
                        'email' => 'required|string|email',
                        'password' => 'required|string',
                    ]);
                   
                    if(!Auth::attempt($log)){
                        throw ValidationException::withMessages([
                        'email' =>'sorry you dont have ana account',
                        
                        ]);
                    };
                
                    $user = User::where('email', request('email'))->first();
                    request()->session()->regenerate();
                    Session::put('email',request('email'));
                    Session::put('name',$user->name);
                    return redirect('/')->with('success', 'User registered successfully!');
      

    }

    public function showchange()
    {
         return view('account.ChangePassword');
    }

    public function change(Request $request)
    {
        
        request()->validate( [
            'email' => 'required|email|exists:users,email',
            'old' => 'required|string',
            'new' => 'required|string|min:3', 
        ], [
            'email.exists' => 'The provided email does not exist in our records.',
        ]);

        
        $user = User::where('email', $request->email)->first();

        
        if (!Hash::check($request->old, $user->password)) {
            return redirect()->back()->with('failed1', 'The old password is incorrect.');
        }

        if($request->new == $request->password_confirmation){
        $user->password = Hash::make($request->new);
        $user->save();
        }else{
            return redirect()->back()->with('failed', 'Password not match');
        }
        
        return redirect('/Login')->with('success', 'Password changed successfully!');
    }

  

  
}