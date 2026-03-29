<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Mail;
use App\Mail\contactUs;
use DB;

class FrontPageController extends Controller
{

    public function FrontPage()
    {
        $services = DB::table('services')->select('*')->where('homestatus','active')->orderBy('id','desc')->get();

        $aboutuss = DB::table('frontaboutus')->select('*')->get();

        $fooservices = DB::table('services')->select('*')->where('status','active')->orderBy('id','desc');
        $fooservices = $fooservices->get();

        $contacts = DB::table('frontcontactus')->select('*')->get();

        return view('welcome',compact('services', 'aboutuss', 'fooservices', 'contacts'));
    }

    public function Services($slug = null)
    {
        $services = DB::table('services')->select('*')->where('status','active')->orderBy('id','desc')->get();

        $fooservices = DB::table('services')->select('*')->where('status','active')->orderBy('id','desc')->get();

        $contacts = DB::table('frontcontactus')->select('*')->get();

        return view('services',compact('services', 'fooservices', 'contacts'));
    }

    public function addServices(Request $request)
    {
        $ids = $request->input('id');
        //dd($ids);

        $data = DB::table('services')->select('*')->whereIn('id',$ids)->orderBy('id','desc')->get();
        
        $fooservices = DB::table('services')->select('*')->where('status','active')->orderBy('id','desc')->get();
        $contacts = DB::table('frontcontactus')->select('*')->get();

        //dd($data);

        return view('add-services',compact('data', 'fooservices', 'contacts'));
    }

    public function store(Request $request){
        //dd($request->all());


        /*$request->validate([
            'personName' => 'required|max:255',
            'personPhone' => 'required|max:10',
            'companyName' => 'required',
            'companyEmail' => 'required'
        ]);*/

        try {

            $dateTime = now()->toDateTimeString();
            //data access and store associative array
            $data['serviceId'] = json_encode($request->serviceId);
            $data['personName'] = $request->personName; 
            $data['personPhone'] = $request->personPhone;
            $data['companyName'] = $request->companyName;
            $data['companyEmail'] = $request->companyEmail;
            $data['message'] = $request->message;
            $data['created_at'] = $dateTime;
            $data['updated_at'] = $dateTime;
 
            $d = DB::table('inquiry')->insert($data);
//dd($d);
            return redirect('services')->with('success', 'Thanks!');

        } catch (\Illuminate\Database\QueryException $ex){ 
            //dd($ex);
            return redirect('services')->with('error', 'Somthing wrong!');
        }
    }

    public function servicesShow(Request $request)
    {
        $slug = $request->slug;
        $service = DB::table('services')->where('slug',$slug)->first();
        //dd($service);

        $contacts = DB::table('frontcontactus')->select('*')->get();

        $fooservices = DB::table('services')->select('*')->where('status','active')->orderBy('id','desc')->get();
        return view('service-show',compact('service', 'contacts', 'fooservices'));
    }

    public function contactUs()
    {  
        $contacts = DB::table('frontcontactus')->select('*')->get();

        $fooservices = DB::table('services')->select('*')->get();
        return view('contact-us',compact('contacts', 'fooservices'));
    }

    public function sendMessage(Request $request)
    {

        $request->validate([
            'inputName' => 'required|max:55',
            'inputEmail' => 'required|email|max:255',
            'inputPhone' => 'required|numeric|min:11',
            'inputMessage' => 'required',
        ]);
        
        try {

            $all_input['name'] = $request->inputName;
            $all_input['sender_email'] = $request->inputEmail;
            $all_input['phone'] = $request->inputPhone;
            $all_input['message'] = $request->inputMessage;

            $admin_email = env('ADMIN_EMAIL');

            Mail::to($admin_email)->send(new contactUs($all_input));

            return back()->with('success', 'Send Message!');

        } catch (Exception $ex){ 
            return back()->withInput()->with('error', 'Somthing wrong!');
        }
    }
}