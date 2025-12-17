<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function index(){
        return view('auth.login');
    }
    public function login(Request $request){
        $validData = $request->validate([
            'email'    => 'required|exists:users,email',
            'password' => 'required'
        ]);
        if(Auth::attempt($validData)){
            $user = Auth::user();
            if($user->role == 'Freelancer'){
                return redirect()->route('freelancerIndex');
            }
            else{
                return redirect()->route('joblist.index');
            }
        }
        return back()->with('error', 'Invalid Credentials!');
    }
    public function logout(){
        $user = Auth::user();
        $user->logout;
        return redirect('/');
    }
}
