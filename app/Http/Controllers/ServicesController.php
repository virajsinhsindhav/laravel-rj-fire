<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use DB;

class ServicesController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(){
        $services = DB::table('services')->select('*')->get();
        return view('service.index',compact('services'));
    }

    public function create(){
       return view('service.create');
    }

    public function store(Request $request){
        
        $request->validate([
            'name' => 'required|unique:services|max:255',
            'excerpt' => 'required',
            'description' => 'required',
            'picture' => 'required|image|mimes:jpeg,png,jpg,gif|max:5048'

        ]);
        
        try {

            $dateTime = now()->toDateTimeString();

            //data access and store associative array
            $data['name'] = $request->name;         
            $data['slug'] = Str::slug(trim($request->name),'-');
            $data['excerpt'] = $request->excerpt;
            $data['description'] = $request->description;
            $data['picture'] = null;
            $data['created_at'] = $dateTime;
            $data['updated_at'] = $dateTime;

            //file upload 
            if ($request->hasFile('picture')) {
              ini_set('memory_limi', -1);
              $path = $request->file('picture')->store('service','public');
              $data['picture'] = $path;
            }
 
            DB::table('services')->insert($data);

            return redirect('admin/service')->with('success', 'service added!');

        } catch (\Illuminate\Database\QueryException $ex){ 
            //dd($ex);
            return back()->withInput()->with('error', 'Somthing wrong!');
        }
    }

    public function edit($service){
        //dd($service);
        $service = DB::table('services')->select('*')->where('id',$service)->first();
        return view('service.edit',compact('service'));
    }

    public function update(Request $request, $service){

        $request->validate([
            'name' => 'required|max:255',
            'excerpt' => 'required',
            'description' => 'required',
            'picture' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5048'

        ]);
        
        try {

            $dateTime = now()->toDateTimeString();

            //data access and store associative array
            $data['name'] = $request->name;
            $data['slug'] = Str::slug(trim($request->name),'-');
            $data['excerpt'] = $request->excerpt;
            $data['description'] = $request->description;
            $data['updated_at'] = $dateTime;

            //file upload 
            if ($request->hasFile('picture')) {
              ini_set('memory_limi', -1);
              $path = $request->file('picture')->store('serviceservice','public');
              $data['picture'] = $path;
            }
 
            DB::table('services')->where('id',$service)->update($data);

            return redirect('admin/service')->with('success', 'service updated!');

        } catch (\Illuminate\Database\QueryException $ex){ 
            return back()->withInput()->with('error', 'Somthing wrong!');
        }
    }


    public function destroy($service){
        //dd($service);
        DB::table('services')->where('id',$service)->delete();
        return redirect('admin/service')->with('success', 'service deleted!');
    }

    public function status(Request $request){
        $service = $request->id;
        $data['status'] = $request->status == 'true' ? 'active' : 'deactive';

        //dd($data);
        DB::table('services')->where('id',$service)->update($data);
        return response()->json(array('msg'=> 'status changed!'), 200);
    }

    public function homestatus(Request $request){
        $service = $request->id;
        $data['homestatus'] = $request->homestatus == 'true' ? 'Active' : 'Deactive';

        //dd($data);
        DB::table('services')->where('id',$service)->update($data);
        return response()->json(array('msg'=> 'status changed!'), 200);
    }
}
