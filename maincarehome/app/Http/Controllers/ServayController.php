<?php

namespace App\Http\Controllers;

use Illuminate\Database\QueryException;
use App\Models\Response;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Mail;
use App\Mail\Survey;
use App\Models\Setting;

class ServayController extends Controller
{
    public function index(){
        //dd(Cookie::get('submitted'));
        return view('index');
    }
    
    public function start($type){
        if($type == 'staff' || $type == 'relative' || $type == 'user'){
        return view('start-survey',["type" => $type]);
        }else{
            abort(500);
        }
    }
    
    public function submitted(){
        $url = Setting::where('settings','contact_url')->first();
        
        return view('thankyou',['contact'=>$url->value]);
    }
    public function servay(Request $request,$type){
        
        Session::put('full_name',$request->full_name);
        Session::put('email',$request->email);
        Session::put('tel',$request->tel);
        if($type == 'staff'){
            Session::put('job_title',$request->job_title);
            Session::put('department',$request->department);
            return redirect('/staffs-survey');
        }elseif($type == 'user'){
            return redirect('/users-survey');
        }elseif($type == 'relative'){
            return redirect('/relatives-survey');
        }
        
        
    }
public function store(Request $request,$type)
{
    $request->validate([
        "q1" => "required",
        "q2" => "required",
        "q3" => "required",
        "q4" => "required",
        "q5" => "required",
        "q6" => "required",
        "q7" => "required",
        "q8" => "required",
        "q9" => "required",
        "q10" => "required",
        "q11" => "required",
        "q12" => "required",
        "q13" => "required",
        "q14" => "required",
        "q15" => "required",
        "q16" => "required",
        "q17" => "required",
        "q18" => "required",
        "q19" => "required",
        "q20" => "required",
        "q21" => "required",
        "q22" => "required",
        "q23" => "required",
        "q24" => "required",
        "q25" => "required",
        "q26" => "required",
        "q27" => "required",
        "q28" => "required",
        "q29" => "required",
        "q30" => "required",
        "q31" => "required",
        "q32" => "required",
        "q33" => "required",
        "q34" => "required",
        "q35" => "required",
    ]);
    $num = 0;
    try {
            // Create a new Response instance
        $data = new Response();
        $data->full_name = Session::get('full_name');
        $data->email = Session::get('email');
        $data->tel = Session::get('tel');
        if($type == 'staff'){
            $data->type = "staff";
            $num = 40;
        }elseif($type == 'relative'){
            $data->type = "relative";
            $num = 38;
        }elseif($type == 'user'){
            $data->type = "user";
            $num = 39;
        }
        $data->job_role = Session::get('job_title');
        $data->department = Session::get('department');
        
            // Loop to assign all questionnaire responses
            foreach (range(1, $num) as $i) {
                $questionKey = "q{$i}";
                $data->$questionKey = $request->$questionKey;
            }

            $data->save();
            $info = [];
            $info['full_name'] = Session::get('full_name');
            $info['email'] = Session::get('email');
            $info['tel'] = Session::get('tel');
            $info['q1'] = $request->q1;
            $info['type'] = $type;
            $info['id'] = $data->id;
            $mail = Setting::where('settings','recive_email')->first();
            Mail::to($mail->value) //Finance@woodlandscare.co.uk
            ->send(new Survey($data));
            // Clear session data related to the survey
            Session::forget(['full_name', 'email', 'tel', 'job_title', 'department','pass']);
            // Set the cookie to indicate the survey has been submitted
            $cookieDuration = 60 * 24 * 30 * 5; // 5 months in minutes
            Cookie::queue(Cookie::make('submitted', 'yes', $cookieDuration, '/'));
            // Return the thank you view
            
            return view('thankyou');
            
        } catch (QueryException $e) {
            if ($e->errorInfo[1] == 1062) {
            // Handle duplicate entry error
            return back()->with('error', 'This email already exists.');
            }
            $errorMessage = $e->getMessage();
            return back()->with('error', 'Something went wrong: ' . $errorMessage);
        }
    }
}
