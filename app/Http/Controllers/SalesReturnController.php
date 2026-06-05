<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;
class SalesReturnController extends Controller
{
    //
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(){
        $cus=DB::table('customers')->select('id','name')->get();
       return view("return.returnsales",compact('cus'));
    }

    public function salesbillfetch(Request $request){
        $id=$request->id;
        $data=DB::table('account_sales')->select('bill_no')->where('cus_id',$id)->get();

        return response()->json([
            'data' => $data,
        ]);
    
    }
    public function salesbilldata(Request $request){
        $id=$request->id;
        $data=DB::table('sales')
        ->join('products','products.id','sales.pid')
        ->select('products.*','sales.*')
        ->where('bill_no',$id)
        ->get();

       $billdata=DB::table('account_sales')->where('bill_no',$id)->first();

        return response()->json([
            'pur' => $data,
            'billdata' => $billdata,
        ]);
    }

    public function returnsalesbilladd(Request $request){
        
        $data=array();
        $arr=array();
        $sup=$request->sup;
        $bill=$request->bill;
        $pid=$request->pid;


       
        $data['total']=$request->stotal;
        $data['subtotal']=$request->sbt;
        $data['paid']=$request->rpaid;
        
        $arr['quantity']=$request->fquant;
        $arr['total']=$request->psc;
        


        $purup=DB::table('sales')->where('bill_no',$bill)->where('pid',$pid)->update($arr);
        if($purup){
            $success=DB::table('account_sales')->where('bill_no',$bill)->where('cus_id',$sup)->update($data);
     
        if($success){
            return response()->json(['success' =>"return successfull!"]);
            }else{
                return response()->json(['error' => 'return  failed']);
            }
        }




   
    
    }
}
