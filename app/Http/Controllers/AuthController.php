<?php

namespace App\Http\Controllers;

use App\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Carbon\Carbon;
use Yajra\DataTables\Facades\DataTables;
use DB;

class AuthController extends Controller
{

    public function register(Request $request)
    {
        if ($request->isMethod('post')) {
            $this->registerValidation($request);
            $user_data = $request->except('_token', 'cpassword', 'user_type');
            $user_type = $request->input('user_type');

            $user_data['password'] = bcrypt($user_data['password']);
            $user_data['status'] = 1;
            $user = User::create($user_data);
            //freelancer means job seeker
            if ($user_type == 'seeker') {
                $user->assignRole(1);
            } else {
                $user->assignRole(2);
            }
            $request->session()->flash('alert-success', 'Your registration is successfully. You can login now.');
            return redirect()->route('login');
        }

        // $request->session()->put('roleAssign', 1);
        return view('csa.register2');
    }
    public function createAccount(Request $request)
    {
        if ($request->isMethod('post')) {
            $this->registerValidation($request);
            $user_data = $request->except('_token', 'cpassword', 'user_type');
            $user_type = $request->input('user_type');

            $user_data['password'] = bcrypt($user_data['password']);
            $user_data['status'] = 1;
            $user = User::create($user_data);
            //freelancer means job seeker
            if ($user_type == 'seeker') {
                $user->assignRole(1);
            } else {
                $user->assignRole(2);
            }
            $request->session()->flash('alert-success', 'Your registration is successfully. You can login now.');
            return redirect()->route('login');
        }

        // $request->session()->put('roleAssign', 1);
        return view('csa.register1');
    }

    public function registerValidation($request, $id = '')
    {

        $rules = [
            'first_name' => ['required', 'string', 'min:1', 'max:10'],
            // 'last_name' => ['string', 'min:1', 'max:10'],
            'email' => ['required', 'email', Rule::unique('users')->ignore($id)],
            'password' => 'required|min:6',
            'cpassword' => 'required|same:password'
        ];
        $message = [
            'cpassword.same' => 'The confirm passowrd not match with the password',
        ];

        Validator::make($request->all(), $rules, $message)->validate();
    }

    public function login(Request $request)
    {
        if ($request->isMethod('post')) {
            $this->loginValidation($request);
            $credentials = $request->only('email', 'password');
            $credentials['status'] = 1;
            // $remember_me = $request->has('remember') ? true : false;
            // if (Auth::guard('moderator')->attempt($credentials, $remember_me)) {

            if (Auth::attempt($credentials)) {
                $id = Auth::user()->id;
                $adminDaster = User::find($id);
                $adminDaster->last_signedin_date =  Carbon::now();
                $adminDaster->update();
                if (Auth::user()->hasRole('parent')) {
                    return redirect()->route('parent.dashboard');
                } else if (Auth::user()->hasRole('student')) {
                    return redirect()->route('student.dashboard');
                }
            } else {
                $request->session()->flash('alert-danger', 'You have entered invalid email or password.');
                return redirect('login')->withInput();
            }
        }
        return view('csa.login');
    }

    public function loginValidation($request)
    {
        $rules = [
            'email' => ['required', 'email', 'exists:users'],
            'password' => 'required|min:6',
        ];
        $message = [];
        Validator::make($request->all(), $rules, $message)->validate();
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->flash('alert-success', 'You have successfully logged out.');
        return  redirect('login');
    }
}
