<?php

namespace App\Http\Controllers;

use App\AttachmentUserRelation;
use App\Country;
use App\Feedback;
// use App\Job;
use App\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use File;
use DB;
use DataTables;
use Excel;
use App\Excel\Exports\EmployeeTrainingListExport;


class ParentController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax() && $request->input('ajaxData') == 1) {
            // $data = User::where('status', '!=', 2);
            $data = DB::table('users')
                // ->join('model_has_roles', 'model_has_roles.model_id', '=', 'users.id')
                // ->where('model_has_roles.role_id', 1)
                ->where('status', '!=', 2)->select('users.*', DB::raw('CONCAT(first_name," ",last_name) as name'));
            // ->orderBy('gm1.name', 'asc');
            // dd($data->get()->toArray());

            $order = $request->input('order');

            if (is_null($order)) {
                $data->orderByRaw('id desc');
            }
            return DataTables::of($data)
                /*:- add new column -:*/
                ->addColumn('action', function ($data) {
                    $url = url('print-certificate') . '/' . encodeC($data->id);

                    $action_buttion = '<div class="text-nowrap btn-action text-center">
                          <a data-toggle="tooltip" data-placement="top"
                            title="Print Certificate" target="_blank" href="' . $url . '" class="btn btn-lg btn-default text-success"><i class="fa fa-print "></i></a><a data-toggle="tooltip" data-placement="top"
                            title="View Score" href="' . route('admin.driver.show', encodeC($data->id)) . '" class="btn btn-lg btn-default text-danger"><i class="fa fa-eye "></i></a></div>';

                    return $action_buttion;
                })



                /*:- edit column -:*/

                /*->editColumn('vehicle_type', function ($data) {
                    $vehicle_type = '';
                    if ($data->vehicle_type == 1) {
                        $vehicle_type = 'Yellow Taxi';
                    } else if ($data->vehicle_type == 2) {
                        $vehicle_type = 'Auto Rickshaw';
                    }
                    $status_color = $data->vehicle_type == 1 ? 'text-warning' : 'text-success';

                    return  ' <p class="' . $status_color . '">' . $vehicle_type . '</p>';
                })*/

                ->editColumn('created_at', function ($data) {
                    $date_of_joining = '';
                    if (!is_null($data->created_at)) {
                        $date_of_joining = date('d/m/Y h:iA', strtotime($data->created_at));
                    }

                    return ' <p class="text-nowrap">' .  $date_of_joining . '</p>';
                })


                ->editColumn('status', function ($data) {
                    $status = $data->status == '1' ? 'Active' : 'Inactive';
                    $status_color = $data->status == '1' ? 'text-center text-success' : 'text-center text-danger';

                    return  ' <p class="' . $status_color . '">' . $status . '</p>';
                })
                ->rawColumns(['action', 'name', 'created_at', 'status'])

                /*:- add new html column -:*/
                ->filterColumn('status', function ($query, $keyword) {
                    $query->whereRaw("if(status = '1' , 'Active' , IF(status = '0', 'Inactive', null) ) like ?", ["%$keyword%"]);
                })
                /* ->filterColumn('vehicle_type', function ($query, $keyword) {
                    $query->whereRaw("if(vehicle_type = '1' , 'Yellow Taxi' , IF(vehicle_type = '2', 'Auto Rickshaw', null) ) like ?", ["%$keyword%"]);
                })*/

                ->filterColumn('name', function ($query, $keyword) {
                    $query->whereRaw("CONCAT(first_name,' ', last_name)  like ?", ["%$keyword%"]);
                })

                ->filterColumn('created_at', function ($query, $keyword) use ($request) {
                    $create_at = $request->input('search')['value'];
                    if (strtotime($create_at)) {
                        $date_of_joining = date('Y-m-d', strtotime($create_at));
                        // $query->where('created_at', '>=', $create_at . ' 00:00:00');
                        // $query->where('created_at', '<=', $create_at . ' 23:59:59');
                        $query->whereDate('created_at',  $date_of_joining);
                    }
                })


                ->addIndexColumn()
                ->make(true);
        }

        return view('admin.parent.list');
    }



    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {

        return view('admin.parent.parent');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        // dd($request->all());
        # validation
        $this->customValidation($request);
        $data = $request->except('_token');
        if ($request->input('password') != null) {
            $data['password'] = Hash::make($data['password']);
        }


        $user = User::create($data);
        $user->assignRole(1);
        $request->session()->flash('notify', [
            'title' => 'Data created successfully.',
            'message' => '',
            'type' => 'info'
        ]);
        return redirect()->route('admin.parent.index');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Testimonial  $Testimonial
     * @return \Illuminate\Http\Response
     */
    public function show(Request $request, $id)
    {
        $id = decodeC($id);

        $data = [];
        $user = User::findOrFail($id);

        // dd($data->with('feedbackList')->get());

        $data = User::with('feedbackList')->where('id', $id)->get();
        return view('admin.parent.driver_scroe', compact('data'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Testimonial  $Testimonial
     * @return \Illuminate\Http\Response
     */
    public function edit(Request $request, $id)
    {

        $id = decodeC($id);
        $data = User::findOrFail($id);
        return view('admin.parent.parent', compact('data'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Testimonial  $Testimonial
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $id = decodeC($id);

        #validation
        $this->customValidation($request, $id);
        $form_inputs = $request->except('_token', '_method');
        if ($request->input('password') != null) {
            $data['password'] = Hash::make($form_inputs['password']);
        }

        $update_data = User::where('id', $id)->update($form_inputs);

        $request->session()->flash('notify', [
            'title' => 'Data updated successfully.',
            'message' => '',
            'type' => 'success'
        ]);
        return redirect()->route('admin.parent.index');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Testimonial  $Testimonial
     * @return \Illuminate\Http\Response
     */
    public function destroy(Request $request, $id)
    {
        $delete_data = User::findOrFail(decodeC($id));
        $delete_data->status = '2';
        $delete_data->update();

        $request->session()->flash('notify', [
            'title' => 'Data deleted successfully.',
            'message' => '',
            'type' => 'success'
        ]);

        return response()->json([
            'status' => 1,
            'title' => 'Data deleted successfully.',
            'message' => '',
            'type' => 'success'
        ]);
    }


    public function customValidation($request, $id = null)
    {

        $rules = [
            'first_name' => ['required', 'string', 'min:3'],
            'last_name' => ['required', 'string', 'min:3'],
            'email' => ['required', 'email', Rule::unique('users')->ignore($id)]
        ];

        if (!$id) {
            $rules['password'] = 'required|min:8';
        }
        $message = [
            'first_name.required' => 'Please enter the first name.',
            'last_name.required' => 'Please enter the last name.',
        ];

        Validator::make($request->all(), $rules, $message)->validate();
    }



    public function dashboard(Request $request)
    {
        return view('seekerAdmin.seeker_dashboard');
    }

    public function profileSetting(Request $request)
    {
        $userData = User::with(['userSkill', 'userAttachment'])->findOrFail(Auth::user()->id);


        if ($request->isMethod('post')) {
            $this->profileSettingValidation($request, $userData->id);
            $user_update = User::findOrFail($userData->id);


            // dd($request->all());
            $update_data = $request->except('_token', 'file', 'attachment');
            // $skills = $request->input('skills');
            // $attachments = $request->input('attachments');
            if ($request->hasFile('file')) {
                $files = $request->file('file');

                $img_name = uploadMultiImages($files, 'profile', $user_update->profile_pic, ['thumbnail' => [100, null], 'preview' => [200, null]]);

                $user_update->profile_pic = $img_name;

                //}
            }
            if ($request->hasFile('attachment')) {
                $files = $request->file('attachment');

                $attachment_link = uploadMultiImages($files, 'attachment', null, ['thumbnail' => [100, null], 'preview' => [200, null]]);
                $file_name
                    = pathinfo($request->file('attachment')->getClientOriginalName(), PATHINFO_FILENAME);

                AttachmentUserRelation::create([
                    'user_id' => $user_update->id,
                    'file_original_name' =>   $file_name,
                    'file_extension' => $request->file('attachment')->getClientOriginalExtension(),
                    'attachment_link' => $attachment_link
                ]);
            }
            $user_update->update($update_data);
            $request->session()->flash('alert-success', 'You have update profile successfully.');
            return  back();
        }
        $country = Country::all();
        return view('seekerAdmin.seeker_profile', compact('userData', 'country'));
    }

    public function profileSettingValidation($request, $id = '')
    {

        $rules = [
            'first_name' => ['required', 'string', 'min:1', 'max:10'],
            'email' => ['required', 'email', Rule::unique('users')->ignore($id)],
            'file' => 'mimes:jpeg,jpg,png|max:5000',
            'attachment' => 'mimes:jpeg,jpg,png,pdf,docx,doc|max:10000'
            // 'password' => 'required|min:6',
            // 'cpassword' => 'required|same:password'
        ];
        $message = [
            'cpassword.same' => 'The confirm passowrd not match with the password',
        ];

        Validator::make($request->all(), $rules, $message)->validate();
    }

    public function deleteAttachment(Request $request, $id)
    {
        // dd($id);
        $attchment = AttachmentUserRelation::findOrFail($id);
        if ((!empty($attchment->attachment_link) || !is_null($attchment->attachment_link)) && $attchment->attachment_link !== '') {
            $imgPath = public_path() . '/uploads/attachement/';
            $originalPath = $imgPath . '/original/';
            if (File::exists($originalPath . $attchment->attachment_link)) {
                unlink($originalPath . $attchment->attachment_link);
            }
        }
        $attchment->delete();
        $request->session()->flash('alert-success', 'You have deleted attachement successfully.');
        return back();
    }

    public function myJobs(Request $request)
    {
        $user_id = Auth::user()->id;

        $jobPagination = DB::table('jobs')
            ->join('job_user_rels', 'job_user_rels.job_id', '=', 'jobs.id')
            ->join('employment_types', 'employment_types.id', '=', 'jobs.employment_type_id')
            ->join('contract_types', 'contract_types.id', '=', 'jobs.contract_type_id')
            ->where('job_user_rels.user_id', $user_id)
            ->select('jobs.*', 'job_user_rels.id as my_job_id', 'job_user_rels.created_at as applied_dated', 'employment_types.name as employment_type_name', 'contract_types.name as contract_type_name')->paginate(10);

        return view('seekerAdmin.myJob', compact('jobPagination'));
    }


    public function accountSetting(Request $request)
    {
        if ($request->isMethod('post')) {
            dd($request->all());
        }
        dd('setting', $request->all(), Auth::user());
        return view('seekerAdmin.seeker_profile');
    }




    public function exportCsv(Request $request, $id)
    {

        $user_id = decodeC($id);

        // dd($user_id);
        $user = User::findOrFail($user_id);

        $fileName = $user->first_name . ' ' . $user->last_name . ".csv";
        $data = [];

        $feedback = Feedback::where('user_id', $user_id)->get();
        if (count($feedback) > 0) {
            $feedback = $feedback->toArray();

            $feedback = json_decode(json_encode($feedback), true);
        }
        // dd($feedback);

        view()->share([
            'feedback' => $feedback,
            'user' =>  $user
        ]);
        return Excel::download(new EmployeeTrainingListExport(), 'Reports_' . date('YmdHis') . '.xlsx');
    }
}
