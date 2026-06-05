<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;
use Carbon\Carbon;
use App\Models\EmployeeTarget;
class EmployeeTargetController extends Controller
{
    //
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(){

        $product=DB::table('products')->get();
        $employee=DB::table('employees')->get();
        return view('salestarget.addtarget',compact('product','employee'));
    }

    public function inserttarget(Request $request){
        $date = Carbon::now();
        $cuDate=$date->format('F');

        if (count($request->pro_id) > 0) {
            foreach ($request->pro_id as $item=>$v) {

                $data2=array(
                'emp_id'=>$request->emp_id,
                'month'=>$cuDate,
                'pid'=>$request->pro_id[$item],
               
                'qty'=>$request->qty[$item],
            );
    
            EmployeeTarget::insert($data2);
            }
            return redirect()->back()->with('message','Added successfull.');

        }
    }

    public function targetreport(){
        $date = Carbon::now();
        $cuDate=$date->format('F');
        $ss=DB::table('salestargetrecord')
        ->join('products','products.id','pid')
        ->join('employees','employees.id','emp_id')
        ->select('employees.name','products.pro_name','salestargetrecord.*')
        ->where('month',$cuDate)->get();
    
        return view('salestarget.target',compact('ss'));
    }
}
