<?php

namespace App\Http\Controllers;

use App\AttachmentUserRelation;
use App\Blog;
use App\Bookmark;
use App\Category;
use App\Comment;
use App\Contact;
use App\ContractType;
use App\EmploymentType;
use App\Job;
use App\JobUserRel;
use App\Tag;
use Illuminate\Http\Request;
use Carbon\Carbon;
use DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;


class HomeController extends Controller
{
    public function index()
    {
        return view('csa.home');
    }
    public function dashboard()
    {
        return view('csa.dashboard');
    }
    public function courseList()
    {
        return view('csa.courses-list');
    }
    public function courseDetails()
    {
        return view('csa.course-details');
    }
    public function courseRegister()
    {
        return view('csa.course-register');
    }
    public function courseAdded()
    {
        return view('csa.course-added');
    }
    public function courseSummery()
    {
        return view('csa.course-summary');
    }
    public function payment()
    {
        return view('csa.payment');
    }

    public function blogList(Request $request)
    {
        $tagList = Tag::get()->toArray();
        $featuredPost = Blog::with(['getCategory', 'getTags'])->where('featured_post', 1)->orderBy('blog_date', 'desc')->limit(6)->get()->toArray();
        $trendingdPost = Blog::with(['getCategory', 'getTags'])->where('trending_post', 1)->orderBy('blog_date', 'desc')->limit(3)->get()->toArray();
        $blogPagination = Blog::with(['getCategory', 'getTags'])->orderBy('blog_date', 'desc')->paginate(4);

        return view('frontend.blog_list', compact('tagList', 'featuredPost', 'trendingdPost', 'blogPagination'));
    }

    public function blogDetail(Request $request, $id)
    {
        $blogDetail = Blog::with(['getCategory', 'getTags'])->findOrFail($id);

        $tagList = Tag::get()->toArray();

        $trendingdPost = Blog::with(['getCategory', 'getTags'])->where('trending_post', 1)->orderBy('blog_date', 'desc')->limit(3)->get()->toArray();

        $jobPrev = DB::select(DB::raw('select id, blog_name from blogs where id = (select min(id) from blogs where id < ' . $id . ')
'));
        $jobNext = DB::select(DB::raw('select id, blog_name from blogs where id = (select min(id) from blogs where id > ' . $id . ')
'));

        $relatedPost = DB::table('blogs')
            ->join('categories', 'categories.id', '=', 'blogs.cat_id')
            ->where('blogs.blog_name', 'like', '%' . $blogDetail->blog_name . '%')
            ->orWhere('categories.category_name', 'like', '%' . $blogDetail->getCategory->category_name . '%')
            ->select('blogs.*', 'categories.category_name')
            ->get();

        $comments = Comment::with('childrenRecursive', 'user')->where('parent_id', 0)->where('blog_id', $id)->get();

        // dd($comments);

        return view('frontend.blog_detail', compact('blogDetail', 'tagList', 'trendingdPost', 'relatedPost',  'jobPrev', 'jobNext', 'comments'));
    }

    public function blogCommentPost(Request $request, $blog_id)
    {
        $this->commentValidation($request);
        $count_comment = Blog::with(['getComment'])->findOrFail($blog_id);

        if (is_null($count_comment->getComment)) {
            $parent_comment = 0;
        } else {
            $parent_comment = $request->input('comment_id');
        }

        Comment::create([
            'blog_id' => $blog_id,
            'user_id' => Auth::user()->id,
            'parent_id' =>  $parent_comment,
            'comment_txt' => $request->input('comment_txt'),
            'status' => 1,
            'comment_date' => Carbon::now()
        ]);
        $request->session()->flash('coment_msg', 'Your comment added.');
        return redirect()->route('blogDetail', [$blog_id]);
    }

    public function commentValidation($request, $id = null)
    {

        $rules = [
            'comment_txt' => 'required',
            'comment_id' => 'required',
        ];
        $message = [
            'comment_txt.required' => 'please enter comment your comment.',
            'comment_id.required' => 'please provide comment id.'
        ];

        Validator::make($request->all(), $rules, $message)->validate();
    }

    public function jobList(Request $request)
    {
        $tagList = Tag::get()->toArray();
        $employmentType = EmploymentType::get()->toArray();
        $contractType = ContractType::get()->toArray();
        $categoryList = Category::get()->toArray();

        $jobPagination = Job::with(['employmentType', 'contractType'])->orderBy('id', 'desc')->paginate(8);

        return view('frontend.job_list', compact('tagList', 'employmentType', 'contractType', 'jobPagination', 'categoryList'));
    }

    public function jobDetail(Request $request, $id)
    {
        $jobDetail = Job::with(['employmentType', 'contractType'])->findOrFail($id);
        return view('frontend.job_detail', compact('jobDetail'));
    }

    public function applyJob(Request $request, $id)
    {
        $this->applyJobValidation($request);


        $user_id = Auth::user()->id;
        $existing_job = JobUserRel::where(['user_id' =>  $user_id, 'job_id' => 3])->first();

        if (!is_null($existing_job)) {

            $request->session()->flash('job_applied_error', 'You have already aplied for this job. ');
            return back();
        }

        if ($request->hasFile('attachment')) {
            $files = $request->file('attachment');

            $attachment_link = uploadMultiImages($files, 'attachment', null, ['thumbnail' => [100, null], 'preview' => [200, null]]);
            $file_name
                = pathinfo($request->file('attachment')->getClientOriginalName(), PATHINFO_FILENAME);

            AttachmentUserRelation::create([
                'user_id' => $user_id,
                'file_original_name' =>   $file_name,
                'file_extension' => $request->file('attachment')->getClientOriginalExtension(),
                'attachment_link' => $attachment_link
            ]);
        }

        JobUserRel::create([
            'user_id' => $user_id,
            'job_id' => $id
        ]);
        $request->session()->flash('job_applied_success', 'You have successfully aplied for this job. ');
        return back();
    }

    public function applyJobValidation($request)
    {
        $rules = [
            'first_name' => ['required', 'string', 'min:1', 'max:10'],
            'email' => ['required', 'email', 'exists:users'],
            'attachment' => 'required|mimes:jpeg,jpg,png,pdf,docx,doc|max:10000'
        ];
        $message = [];

        Validator::make($request->all(), $rules, $message)->validate();
    }


    public function removeMyJob(Request $request, $id)
    {
        $myjob = JobUserRel::findOrFail($id);
        $myjob->delete();
        $request->session()->flash('my_job_removed', 'You have successfully removed this job.');
        return back();
    }



    public function contactUs(Request $request)
    {
        return view('frontend.contact_us');
    }

    public function contactPost(Request $request)
    {
        $form_inputs = $request->except('_token', '_method');
        Contact::create($form_inputs);
        $request->session()->flash('contact_us', 'Thank you for given your feedback. We will contact you soon.');
        return back();
    }

    public function userInterface(Request $request)
    {
        return view('frontend.user_interface');
    }
    public function userProfile(Request $request)
    {
        return view('userAdmin.user_profile');
    }
    public function userDashboard(Request $request)
    {
        return view('userAdmin.user_dashboard');
    }
}
