<?php

namespace App\Http\Controllers;
use Carbon\Carbon;
use Illuminate\Http\Request;
use DB;
class SupplierController extends Controller
{
    //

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
        $supplier=DB::table('suppliers')->get();
        return view('supplier.supplierinfo',compact('supplier'));
    }

    public function addsup(Request $request)
    {
        $data=array();
        $data['sup_name']=$request->com_name;
        $data['address']=$request->address;

        $data['phone']=$request->phone;
        $data['details']=$request->details;
        $date = Carbon::now();
        $cuDate=$date->format('d-m-Y');
        $data['date']=$cuDate;
       
        $success=DB::table('suppliers')->insert($data);
        if($success){
            // return redirect()->back()->with('info','Data added Successfully');
            return redirect()->back()->with('message','added successfull.');
        }else{
            return redirect()->back()->with('error','Sorry!can\'t added.');
        }
    }
}
