<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use DB;

class SettingsController extends Controller
{
    public function edit($settings){
        //dd($settings);
        $contact = DB::table('frontcontactus')->select('*')->where('id',$settings)->first();
        return view('frontcontactus.edit',compact('contact'));
    }

    public function update(Request $request, $settings){

        $request->validate([
            'address' => 'required',
            'mobileNo' => 'required',
            'email' => 'required'
        ]);
        
        try {

            $dateTime = now()->toDateTimeString();

            //data access and store associative array
            $data['address'] = $request->address;
            $data['mobileNo'] = $request->mobileNo;
            $data['email'] = $request->email;
            $data['updated_at'] = $dateTime;
 
            DB::table('frontcontactus')->where('id',$settings)->update($data);

            return redirect()->back()->with('success', 'Settings updated!');

        } catch (\Illuminate\Database\QueryException $ex){ 
            return back()->withInput()->with('error', 'Somthing wrong!');
        }
    }
}
