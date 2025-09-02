<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Companies;
use Redirect, Session, Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Hash;


class AuthController extends Controller
{
    public function login() {
        return view('login');
    }

    public function postLogin(request $request) 
    {
        $input = $request->all();
        $rules = [
            'email' => 'required|email',
            'password' => 'required'
        ];
        $validator = Validator::make($input, $rules);
        if ($validator->fails()) {
            return Redirect::back()->withErrors($validator);
        }
        // Fetch user by email
        $user = \App\Models\User::where('email', $input['email'])->first();
        if (!$user) {
            Session::flash('message', 'User not found.');
            return Redirect::back();
        }
        // Verify password
        if (!Hash::check($input['password'], $user->password)) {
            Session::flash('message', 'Invalid credentials.');
            return Redirect::back();
        }
        // Check user conditions before logging in
        if ($user->user_roles == 1) {
            Auth::login($user);
            return redirect()->route('dashboard');
        } 
        elseif (in_array($user->user_roles, [2, 3])) {
            Auth::login($user);
            return redirect()->route('dashboard');
        } 
        else {
            Session::flash('message', 'Something went wrong');
            return Redirect::back();
        }
    }

    public function register() {
        
        $data['companies'] = Companies::select('name', 'id')->get()->toArray();
        return view('register', $data);
    }

    public function postRegister(request $request) 
    {        
        $req = $request->all();
        $rule = array(
            'company' => 'required',
            'role'    => 'required',
            'name' => 'required | max:80',
            'email' => 'required | unique:users,email',
            'password' => [
                    'required',
                    'string',
                    'min:6',             // must be at least 10 characters in length
                    'regex:/[a-z]/',      // must contain at least one lowercase letter
                    'regex:/[A-Z]/',      // must contain at least one uppercase letter
                    'regex:/[0-9]/',      // must contain at least one digit
                    'regex:/[@$!%*#?&]/', // must contain a special character
                ]
        );
        $validator = Validator::make($req,$rule);
        if($validator->fails()) 
        {
            return Redirect::back()->withErrors($validator)->withInput();

        } else {
            $newUser = new User;
            $newUser->company_id = $request['company'];
            $newUser->name = $request['name'];
            $newUser->email = $request['email'];
            $newUser->password = Hash::make($request['password']);
            $newUser->user_roles = $request['role'];
            $newUser->save();
            Session::flash('message', 'Congratulations! You have registered successfully. Please login to continue.'); 
            return redirect()->back();
        }
    }

    public function logout(Request $request) {
        Auth::logout();
        return redirect('/login');
    }

    
}
