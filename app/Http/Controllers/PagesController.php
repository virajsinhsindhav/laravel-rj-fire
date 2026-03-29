<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use DB;

class PagesController extends Controller
{
    public function edit($pages){
        //dd($pages);
        $about = DB::table('frontaboutus')->select('*')->where('id',$pages)->first();
        return view('frontaboutus.edit',compact('about'));
    }

    public function update(Request $request, $pages){

        $request->validate([
            'aboutus' => 'required'
        ]);
        
        try {

            $dateTime = now()->toDateTimeString();

            //data access and store associative array
            $data['aboutus'] = $request->aboutus;
            $data['updated_at'] = $dateTime;
 
            DB::table('frontaboutus')->where('id',$pages)->update($data);

            return redirect()->back()->with('success', 'Pages updated!');

        } catch (\Illuminate\Database\QueryException $ex){ 
            return back()->withInput()->with('error', 'Somthing wrong!');
        }
    }
}
