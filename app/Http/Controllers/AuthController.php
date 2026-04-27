<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Http\Request;

class AuthController extends Controller
{   
    
    public function index()
    {
        $student=User::all();
        return view('table',compact('student'));   
    }
    
    public function login(){
        return view('login');
    }
    public function login_check(Request $request)
    {
        $credentials = $request->validate([
            'mobile'      => 'required|string',
            'password' => 'required|string',
        ]);

        if (Auth::attempt(['mobile' => $credentials['mobile'], 'password' => $credentials['password']])) {
            $request->session()->regenerate();
            return redirect()->intended('table');
        }

        return back()->withErrors(['mobile' => 'Mobile or password not matched!'])->withInput();
    }

    public function ragister()
    {
        return view('ragister');
    }
    public function table(){
        if (Auth::check()) {
            // Already logged in
            return redirect()->route('table');
        }
    }
    public function store(Request $request)
    {

        $student = new User();
        
        $student->first_name = $request->first_name;
        $student->last_name = $request->last_name;
        $student->mobile = $request->mobile;
        $student->password = $request->password;
        $student->save();
        return redirect()->route('login')->with("success","Data Display");
    }

    
}
