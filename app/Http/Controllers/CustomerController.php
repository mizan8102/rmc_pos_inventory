<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;
use Carbon\Carbon;
class CustomerController extends Controller
{
        /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(){
        $cus=DB::table('customers')->get();
        return view("customer.customer",compact('cus'));
    }

    public function insertcustomer(Request $request){
        $rules = [
            'name' => 'required',
            'phone' => 'required',
            'address' => 'required|max:250',
           
        ];
        $customMessages = [
            'required' => 'The :attribute field is empty.'
        ];
        $this->validate($request, $rules, $customMessages);

        $data=array();
        $data['name']=$request->name;
        $data['phone']=$request->phone;
        $data['address'] =$request->address;
        $data['shop']="";
        $data['details']=$request->details;
        $data['payment_method']="";
        $data['date']=Carbon::now()->format('Y-m-d');
        $success=DB::table('customers')->insert($data);
        if($success){
            // return redirect()->back()->with('info','Data added Successfully');
            return redirect()->back()->with('message','added Successfully.');
        }else{
            return redirect()->back()->with('error','added failed.');
        }
    
    }

    public function editData(Request $request){
        $data=array();
        $data['name']=$request->name;
        $data['phone']=$request->phone;
        $data['address'] =$request->address;
        $data['shop']="";
        $data['details']=$request->details;
        $data['payment_method']="";
        $id=$request->id;
        $success=DB::table('customers')
        ->where('id',$id)
        ->update($data);
        if($success){
            // return redirect()->back()->with('info','Data added Successfully');
            return redirect()->back()->with('message','added Successfully.');
        }else{
            return redirect()->back()->with('error','added failed.');
        }
    }
}
