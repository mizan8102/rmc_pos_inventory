<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;
class ReturnController extends Controller
{
    //
    public function __construct()
    {
        $this->middleware('auth');
    }



    public function purchaseReturn(){
        $sup=DB::table('suppliers')->select('id','sup_name')->get();
        return view('return.returnpurchase',compact('sup'));
    }

    public function billfetch(Request $request){
        $id=$request->id;
        $data=DB::table('pur_accounts')->select('voucher_no')->where('sup_id',$id)->get();

        return response()->json([
            'data' => $data,
        ]);
    }

    public function billdata(Request $request){
        $id=$request->id;
        $data=DB::table('purchases')
        ->join('products','products.id','purchases.pid')
        ->select('products.*','purchases.*')
        ->where('voucher_id',$id)
        ->get();

        $billdata=DB::table('pur_accounts')->where('voucher_no',$id)->first();

        return response()->json([
            'pur' => $data,
            'billdata' => $billdata,
        ]);
    }

    public function returnbilladd(Request $request){

        $data=array();
        $arr=array();
        $sup=$request->sup;
        $bill=$request->bill;
        $pid=$request->pid;


       
        $data['total']=$request->stotal;
        $data['subtotal']=$request->sbt;
        $data['paid']=$request->rpaid;
        
        $arr['quant']=$request->fquant;


        $purup=DB::table('purchases')->where('sup_id',$sup)->where('voucher_id',$bill)->where('pid',$pid)->update($arr);
        if($purup){
            $success=DB::table('pur_accounts')->where('voucher_no',$bill)->where('sup_id',$sup)->update($data);

            $suc=DB::table('pur_accounts')->select('event')->where('voucher_no',$bill)->where('sup_id',$sup);

            


        if($success){
            return response()->json(['success' =>"return successfull!"]);
            }else{
                return response()->json(['error' => 'return  failed']);
            }
        }




   
    }
}
