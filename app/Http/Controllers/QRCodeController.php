<?php

namespace App\Http\Controllers;

use App\Feedback;
use App\User;
use Illuminate\Http\Request;

use Illuminate\Support\Facades\Validator;

class QRCodeController extends Controller
{
    public function webCamp(Request $request)
    {
        return view('web-came.web-cam');
    }

    public function qrScanner()
    {
        return view('web-came.qr-scanner');
    }
    public function qrGenerator()
    {
        return view('web-came.qr-generator');
    }
    public function index(Request $request)
    {

        return view('web-came.index');
    }
    public function uploadeData(Request $request)
    {


        // $rules = [
        //     'first_name' => ['required', 'string', 'min:1', 'max:10'],
        //     'base64image' => ['required'],
        //     // 'last_name' => ['string', 'min:1', 'max:10'],
        //     'password' => 'required|min:6',
        //     'cpassword' => 'required|same:password'
        // ];
        // $message = [
        //     'first_name.required' => 'Please enter the user name.',
        //     'base64image.required' => 'Please select image.',
        // ];

        // Validator::make($request->all(), $rules, $message)->validate();


        // define('UPLOAD_DIR', 'uploads/');
        $img = $request->input('base64image');

        $image_array_1 = explode(";", $img);
        $image_array_2 = explode(",", $image_array_1[1]);

        $data = base64_decode($image_array_2[1]);

        // $img = str_replace('data:image/jpeg;base64,', '', $img);
        // $img = str_replace(' ', '+', $img);
        // $data = base64_decode($img);
        $name = '/uploads/kp/profile/' . uniqid() . '.png';
        $file_path = public_path() . $name;
        $view_path = url('/') . $name;



        $userData = [
            'first_name' => $request->input('first_name'),
            'last_name' => $request->input('last_name'),
            'email' => uniqid() . '@gmail.com',
            'phone' => $request->input('phone'),
            'address' => $request->input('address'),
            'district' => $request->input('district'),
            'state' => $request->input('state'),
            'pincode' => $request->input('pincode'),
            'vehicle_code' => $request->input('vehicle_code'),
            'license' => $request->input('license'),

            'profile_pic' => htmlentities($view_path),
            'status' => 1,
        ];


        // dd($request->all(), $vehicle_code, $license,    $userData);


        $user = User::create($userData);

        $url = url('print-certificate') . '/' . encodeC($user->id);
        // decodeC()

        $success = file_put_contents($file_path, $data);
        $success ? $url : 'Unable to save the file.';

        if (file_put_contents($file_path, $data)) {
            return response()->json([
                'status' => 1,
                'url' =>  $url
            ]);
        } else {
            return response()->json([
                'status' => 0,
                'url' =>  '',
                'msg' => 'Unable to save the file.'
            ]);
        }
    }

    public function print(Request $request, $id)
    {
        $data = [];
        $user = User::findOrFail(decodeC($id));
        $user->profile_pic = html_entity_decode($user->profile_pic);

        $data['user'] = $user;
        $data['url'] = url('feedback') . '/' . $id;
        return view('web-came.certificates', $data);
    }


    public function feedback(Request $request, $id)
    {
        $data = [];
        $user = User::findOrFail(decodeC($id));

        $user->profile_pic = html_entity_decode($user->profile_pic);

        $data['user'] = $user;

        if ($request->isMethod('post')) {
            // dd($request->all());

            $user_id = decodeC($id);


            Feedback::create(
                [
                    'user_id' => $user_id,
                    'driving_status' => $request->input('driving_status'),
                    'happy_status' => $request->input('happy_status'),
                    'vehicle_type' => $request->input('vehicle_type'),
                    'ip' => $request->input('ip')
                ]
            );
            return view('web-came.thankyou', $data);
        }

        return view('web-came.feedback', $data);
    }
}
