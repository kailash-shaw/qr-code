<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Socialite;
use Auth;
use App\User;

class SocialController extends Controller
{
    public function redirect(Request $request, $provider)
    {
        /* $user_type = $request->has('user_type') ? $request->input('user_type') : 'employer';

        $request->session()->put('user_type', $user_type);*/
        return Socialite::driver($provider)->redirect();
    }

    public function Callback(Request $request, $provider)
    {
        $userSocial     =   Socialite::driver($provider)->stateless()->user();
        // $user_type = $request->session()->get('user_type');

        $users           =   User::where(['email' => $userSocial->getEmail(), 'status' => 1])->first();

        switch ($provider) {
            case 'facebook':
                $first_name = $userSocial->offsetGet('first_name');
                $last_name = $userSocial->offsetGet('last_name');
                break;

            case 'google':
                $first_name = $userSocial->offsetGet('given_name');
                $last_name = $userSocial->offsetGet('family_name');
                break;

                // You can also add more provider option e.g. linkedin, twitter etc.

            default:
                $first_name = $userSocial->getName();
                $last_name = $userSocial->getName();
        }

        $last_signedin_date = Carbon::now();
        if ($users) {
            $users           =   User::where(['email' => $userSocial->getEmail()])->update(['last_signedin_date' => $last_signedin_date]);
            Auth::login($users);
            if (Auth::user()->hasRole('parent')) {
                return redirect()->route('parent.dashboard');
            } else if (Auth::user()->hasRole('student')) {
                return redirect()->route('student.dashboard');
            }
        } else {

            $userData = [
                'first_name'         => $first_name,
                'last_name'          => $last_name,
                'email'              => $userSocial->getEmail(),
                'profile_pic'        => $userSocial->getAvatar(),
                'provider_id'        => $userSocial->getId(),
                'provider'           => $provider,
                'status'             => 1,
                'last_signedin_date' => $last_signedin_date
            ];
            //create new user

            $request->session()->put('roleAssign', $userData);
            return redirect()->route('register');
        }
    }

    public function socialRoleAssign(Request $request)
    {
        // dd($request->all());

        $request->validate([
            'user_type' => 'required'
        ]);

        if ($request->session()->has('roleAssign')) {
            $userData = $request->session()->get('roleAssign');

            $user_type = $request->input('user_type');

            //create new user
            $user = User::create($userData);
            // Auth::login($user);
            Auth::loginUsingId($user->id);

            //assign role for user
            if ($user_type == 'parent') {
                $user->assignRole(1);
            } else {
                $user->assignRole(2);
            }

            //remove user type from session
            $request->session()->forget('roleAssign');

            if (Auth::user()->hasRole('parent')) {
                return redirect()->route('parent.dashboard');
            } else if (Auth::user()->hasRole('student')) {
                return redirect()->route('student.dashboard');
            }
        } else {
            return redirect()->route('register');
        }
    }
}
