<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Auth;

class AuthController extends Controller
{
     public function login()
        {
            if(!empty(Auth::check()))
            {
                return redirect('admin/dashboard');
            }
            return view('auth.login');
        }

        public function auth_login(Request $request)
        {
            
            $remember = !empty($request->remember) ? true : false ;
            if(Auth::attempt(['email' => $request->email, 'password' => $request->password], $remember))
            {
                return redirect('admin/dashboard');
            }
            else
            {
                return redirect()->back()->with('error',"Porfavor revise bien las credenciales!!");
            }

        }

        public function logout()
        {
            Auth::logout();
            return redirect(url(''));
        }
    
}
