<?php

namespace App\Http\Controllers;


use App\AdminMaster;
use App\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Carbon\Carbon;
use DB;

class AdminMasterController extends Controller
{


    public function loginRedirect()
    {
        return redirect()->route('admin.adminLogin');
    }

    public function index()
    {
        return redirect('admin.login');
    }
    public function dashboardRediect()
    {
        return   redirect()->route('admin.dashboard');
    }

    public function adminDashboard()
    {
        $data = [];


        // admin / driver / WS9JR2tSd0MxLzFGbU9QNW8ycllGQT09

        $data['yellow_taxi'] = DB::table('feedbacks')
            ->join('users', 'users.id', '=', 'feedbacks.user_id')
            ->where('feedbacks.vehicle_type', 'Yellow Taxi')
            ->select('users.*', DB::raw('CONCAT(first_name," ",last_name) as name'), DB::raw('(SUM(feedbacks.driving_status)+ SUM(feedbacks.happy_status)) as total'))
            ->orderBy('total', 'desc')
            ->groupBy('users.id')
            ->limit(10)
            ->get();



        $data['auto_rickshaw'] = DB::table('feedbacks')
            ->join('users', 'users.id', '=', 'feedbacks.user_id')
            ->where('feedbacks.vehicle_type', 'Auto Rickshaw')
            ->select('users.*', DB::raw('CONCAT(first_name," ",last_name) as name'), DB::raw('(SUM(feedbacks.driving_status)+ SUM(feedbacks.happy_status)) as total'))
            ->orderBy('total', 'desc')
            ->groupBy('users.id')
            ->limit(10)
            ->get();

        $data['total_yellow_taxi_feedback'] = DB::table('feedbacks')
            ->join('users', 'users.id', '=', 'feedbacks.user_id')
            ->where('feedbacks.vehicle_type', 'Yellow Taxi')
            ->select(DB::raw('COUNT(DISTINCT(users.id)) as user_count'))

            ->groupBy('users.id')

            ->count();
        $data['total_auto_rickshaw_feedback'] = DB::table('feedbacks')
            ->join('users', 'users.id', '=', 'feedbacks.user_id')
            ->where('feedbacks.vehicle_type', 'Auto Rickshaw')
            ->select(DB::raw('COUNT(DISTINCT(users.id)) as user_count'))

            ->groupBy('users.id')

            ->count();


        return  view('admin.index', $data);
    }

    public function adminLogin(Request $request)
    {
        if ($request->isMethod('post')) {
            // dd($request->all());
            $this->loginValidation($request);
            $credentials = $request->only('email', 'password');
            $credentials['status'] = 1;
            $remember_me = $request->has('remember') ? true : false;

            // dd($request->all(), $credentials, $remember_me);
            if (Auth::guard('admin')->attempt($credentials, $remember_me)) {

                $id = Auth::guard('admin')->user()->id;
                $adminDaster = AdminMaster::find($id);
                $adminDaster->last_signedin_date =  Carbon::now();
                $adminDaster->update();
                //  dd(Auth::guard('admin')->user());
                return redirect()->route('admin.dashboard');
            } else {
                $request->session()->flash('alert-danger', 'You have entered invalid username or password.');
                return redirect('admin/dashboard')->withInput();
            }
        }
        return view('admin.Auth.login');
    }

    public function loginValidation($request)
    {
        $rules = [
            'email' => ['required', 'email', 'exists:admin_masters'],
            'password' => 'required|min:6',
        ];
        $message = [];
        Validator::make($request->all(), $rules, $message)->validate();
    }

    public function adminLogout(Request $request)
    {
        Auth::guard('admin')->logout();

        $request->session()->flash('alert-success', 'You have successfully logged out.');
        return  redirect('admin/login');
    }

    public function adminRegister(Request $request)
    {
        if ($request->isMethod('post')) {
            $this->registerValidation($request);
            $user_data = $request->except('_token', 'rpassword');
            $user_data['password'] = bcrypt($user_data['password']);
            // $user_data['name'] = 'kailash shaw';
            // $user_data['email'] = 'kailash@gmail.com';
            // $user_data['status'] = 1;
            // $user_data['password'] = bcrypt(123456);

            $user = AdminMaster::create($user_data);

            return  redirect()->route('admin.adminLogin');
        }
        return view('admin.Auth.register');
    }

    public function registerValidation($request, $id = '')
    {
        $rules = [
            'first_name' => ['required'],
            'email' => ['required', 'email', Rule::unique('admin_masters')->ignore($id)],
            'phone_number' => 'digits:10',
            'password' => 'required|min:6',
            'rpassword' => 'required|same:password'
        ];
        $message = [
            'first_name.required' => 'Please fill first name.',
        ];

        Validator::make($request->all(), $rules, $message)->validate();
    }

    public function adminChangePassword(Request $request)
    {
        if ($request->isMethod('post')) {
            $this->passwordChnageValidate($request);

            $hashedPassword = $request->input('current_pwd');

            if (Hash::check($hashedPassword, Auth::guard('admin')->user()->password)) {
                $user = AdminMaster::find(Auth::guard('admin')->user()->id);
                $user->password = bcrypt($request->input('password'));
                $user->save();

                $request->session()->flash('notify', [
                    'title' => 'Your password has been changed successfully.',
                    'message' => '',
                    'type' => 'success'
                ]);

                $request->session()->flash('alert-success', 'Your password has been changed successfully.');
                Auth::guard('admin')->logout();
                return redirect()->route('admin.adminLogin');
            } else {
                $request->session()->flash('alert-danger', 'Your old password not match.');
            }
            return  back()->withInput();
        }
        return view('admin.Auth.ChangePassword');
    }

    public function passwordChnageValidate($request)
    {
        $rules = [

            'current_pwd' => 'required',
            'password' => 'required|min:6',
            'cpassword' => 'required|same:password',
        ];
        $message = [
            'current_pwd.required' => 'Please fill your current password.',
            'password.required' => 'Please fill new password.',
            'cpassword.required' => 'Please fill confirm password.',
        ];

        Validator::make($request->all(), $rules, $message)->validate();
    }


    public function adminPasswordResetLink(Request $request)
    {
        if ($request->isMethod('post')) {
            //dd($request->all());
            $rules = [
                'email' => ['required', 'email', 'exists:admin_masters'],
            ];
            $message = ['email.exists' => 'Please enter valid email id.'];

            Validator::make($request->all(), $rules, $message)->validate();


            // $user_data = $request->except('_token');

            $user = AdminMaster::where('email', $request->input('email'))->where('status', 1)->get()->first();
            if (!is_null($user)) {
                // $verified_url = url('email-verified') . "?email=" . $user->email . "&id=" . encodeC($user->id);
                $verified_url = route('admin.adminForgetPassword');

                $request->session()->put('email', $user->email);
                $request->session()->put('id', encodeC($user->id));

                $userData = [
                    'from' => env('MAIL_FROM_ADDRESS'),
                    'fromName' => env('MAIL_FROM_NAME'),
                    'to' => $user->email,
                    'toName' => $user->name,
                    'subject' => 'Reset Password',
                    'content' => [
                        'url' => $verified_url
                    ]
                ];
                sendUserMail('admin.ForgetPasswordMail', $userData);
                $request->session()->flash('alert-success', 'Please check your email to reset password.');
                return  back();
            } else {
                $request->session()->flash('alert-danger', ' Please enter registered email id.');
                return back()->withInput();
            }
        }
        return view('admin.Auth.PasswordRestLink');
    }

    public function adminForgetPassword(Request $request)
    {
        if ($request->isMethod('post')) {
            $rules = [
                'password' => ['required', 'min:6'],
                'cpassword' => ['required', 'same:password'],
            ];
            $message = ['cpassword.same' => 'Confirm password should be same as password.'];

            Validator::make($request->all(), $rules, $message)->validate();

            // $id = $request->input('id');
            // $email = $request->input('email');
            $id = $request->session()->get('id');
            $email = $request->session()->get('email');
            $password = $request->input('password');

            $user = AdminMaster::where('email', $email)
                ->where('id', decodeC($id))
                ->where('status', 1)
                ->get()->first();

            // if (!is_null($user)) {
            if (!is_null($user) && $request->session()->has('id') && $request->session()->has('email')) {
                AdminMaster::where('id', decodeC($id))->update(['password' => bcrypt($password)]);

                $userData = [
                    'from' => env('MAIL_FROM_ADDRESS'),
                    'fromName' => env('MAIL_FROM_NAME'),
                    'to' => $user->email,
                    'toName' => $user->name,
                    'subject' => 'Password Changed Success',
                    'content' => [
                        'message' => 'Your password changed successfully.'
                    ]
                ];
                sendUserMail('admin.PasswordChangedMail', $userData);
                $request->session()->flash('alert-success', 'Password changed successfully.');

                $request->session()->forget('id');
                $request->session()->forget('email');
                return  redirect()->route('admin.adminLogin');
            } else {
                $request->session()->flash('alert-danger', 'You are not valid user.');
                return back()->withInput();
            }
        }

        if (!$request->session()->has('id') && !$request->session()->has('email')) {
            $request->session()->flash('alert-danger', 'You are not valid user.');
            return  redirect()->route('admin.adminLogin');
        }
        return view('admin.Auth.ForgetPassword');
    }


    public function adminProfile(Request $request)
    {
        $id = Auth::guard('admin')->user()->id;

        if ($request->isMethod('post')) {
            //dd($request->all());

            #validation
            $rules = [
                'name' => 'required',
                'email' => ['required', 'email', Rule::unique('moderator_masters')->ignore($id)],
                'phone_number' => 'regex:/^\d{3}\-\d{3}\-\d{4}$/',

            ];
            $message = [
                'name.required' => 'A  name is required',
                'email.required' => 'A valid Email is required',
                'phone_number.regex' => 'Primary phone number format should be xxx-xxx-xxxx',
            ];

            Validator::make($request->all(), $rules, $message)->validate();

            $form_inputs = $request->only('name', 'email', 'phone_number');

            $update_data = AdminMaster::findOrFail($id);

            //dd($form_inputs);
            $update_data->update($form_inputs);
            $request->session()->flash('notify', [
                'title' => 'Profile updated successfully.',
                'message' => '',
                'type' => 'success'
            ]);
            return back();
        }

        $data = AdminMaster::findOrFail($id);
        return view('admin.profile.profile', compact('data'));
    }
}
