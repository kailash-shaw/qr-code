<?php

namespace App;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use Notifiable;
    use HasRoles;
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    // protected $fillable = [
    //     'first_name', 'last_name', 'dob', 'email', 'password', 'profile_pic', 'status', 'provider', 'provider_id', 'phone_no', 'company_name', 'company_info', 'company_size', 'hear_about_us', 'credit_card_no', 'expiry_month', 'expiry_year', 'card_cvv', 'last_signedin_date'
    // ];
    protected $guarded = [];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'password', 'remember_token',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];


    public function userSkill()
    {
        return $this->belongsToMany('App\Skill', 'skill_user_relations', 'user_id', 'skill_id');
    }


    public function userAttachment()
    {
        return $this->hasMany('App\AttachmentUserRelation', 'user_id', 'id');
    }


    public function feedbackList()
    {
        return $this->hasMany('App\Feedback', 'user_id', 'id');
    }
    public function yellowTaxifeedbackList()
    {
        return $this->feedbackList()->where('vehicle_type', 'Yellow Taxi');
    }
    public function autoRickshawfeedbackList()
    {
        return $this->feedbackList()->where('vehicle_type', 'Auto Rickshaw');
    }

    public function userJob()
    {
        return $this->belongsToMany('App\Job', 'job_user_rels', 'user_id', 'job_id')->withPivot('created_at');
    }
}
