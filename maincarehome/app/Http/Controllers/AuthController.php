<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin(Request $request){
        return view('login',['to' => $request->to]);
    }
    public function login(Request $request){
        $request->validate([
            "email" => 'required|string',
            "password" => 'required|string|min:8|max:12'
        ]);

        if(Auth::attempt([
            "email" => $request->email,
            "password" => $request->password
        ])){
            if($request->to !== null){
                return redirect($request->to);
            }
            return redirect('/dashboard');
        }else{
            return redirect('/admin/login')->with('error','Invalid Credentials');
        }  
    }

    public function logout(){
        Auth::logout();
        return redirect('admin/login');
    }
    
    public function auth_survey($type){
        return view('auth',["type" => $type]);
    }
    
    public function auth(Request $request,$type){
        $request->validate([
            "password" => "required|min:4|numeric"    
        ]);
        if($type == 'staff' && $request->password == '1010'){
            session()->put('pass','1010');
            return redirect('/start-survey/staff');
        }elseif($type == 'relative' && $request->password == '2020'){
            session()->put('pass','2020');
            return redirect('/start-survey/relative');
        }elseif($type == 'user' && $request->password == '3030'){
            session()->put('pass','3030');
            return redirect('/start-survey/user');
        }else{
            return back()->with('error','Invalid Credantials');
        }
    }
}
