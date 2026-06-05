<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use  DB;
use Carbon\Carbon;
use App\Models\Cash;
use App\Models\Transbank;
use App\Models\bkash;
use App\Models\Bank;

use App\Models\Mobile;

use App\Models\Dipo;
use App\Models\Purchase;
use Illuminate\Support\Str;
class PurchaseDemoController extends Controller
{
    //

    public function __construct()
    {
        $this->middleware('auth');
    }

    public function purchaseInfoadd(Request $request){
        $data=$request->all();
        $cash=new Cash();
        $trans=new Transbank();
        $bkas=new bkash();
        $data=array();
       $cuDate=Carbon::createFromFormat('d-m-Y',  $request->date)->format('Y-m-d');
        $bill_no=$request->bill_no;
        $sup_id=$request->sup_id;
        $date=$cuDate;
        if(count($request->pro_id) > 0)
        {
        foreach($request->pro_id as $item=>$v){
            $data2=array(
                'voucher_id'=>$bill_no,
                'sup_id'=>$sup_id,
                'date'=>$date,
                'pid'=>$request->pro_id[$item],
                'pu_price'=>$request->price[$item],
                'quant'=>$request->qty[$item],


                'a_price'=>$request->averprice[$item],
                'm_price'=>$request->minprice[$item],
                'expire_date'=>"",

                'dipo'=>$request->dipo[$item],
                'ref_id'=>$request->ref[$item],
            );
    
            Purchase::insert($data2);
      }


        $supplier=array();
        $data['subtotal']=$request->sub_total;
        $data['voucher_no']=$request->bill_no;
        $data['sup_id']=$request->sup_id;
        $data['discount']=$request->discount;
        // $data['']=$request->oldamount;
        $data['total']=$request->total_amount;
        $data['paid']=$request->paid;
        $data['due']=$request->due;
        $data['event']=$request->payment;
        $data['chalan']=$request->chalan;
        $data['date']=$date;
        

        $supplier['sup_id']=$request->sup_id;
        $supplier['voucher_id']=$request->bill_no;

        $supplier['invoice']=$request->bill_no;
        $supplier['date']=$cuDate;

        $supplier['status']="due";
        $supplier['event']=$request->payment;
        $supplier['due']=$request->due;
        $a=intval($request->due);

        //cash add
        if($request->payment=="cash"){
              $cash->date=$date;
                $cash->amount=$request->paid;
                $cash->status="debit";
                $cash->event="purchase";
                $cash->details=$request->bill_no;
        }
      




        $success=DB::table('pur_accounts')->insert($data);
        if($success){
            // if($a>0){

                     DB::table('suplierdues')->insert($supplier);
            // }
            if($request->payment=="cash"){
                $cash->date=$date;
                  $cash->amount=$request->paid;
                  $cash->status="debit";
                  $cash->debit=$request->paid;
                  $cash->event="purchase";
                  $cash->details=$request->bill_no;
                  $cash->save();
                  if($cash->save()){
                       return redirect()->back()->with('message','added successfull.');
                  }
                else{
                    return redirect()->back()->with('error','Sorry!can\'t added.');
                }
          }
          else if($request->payment=="bank"){
            $trans->date=$date;
            $trans->amount=$request->paid;
            $trans->status="debit";
            $trans->event="purchase";
            $trans->debit=$request->paid;
            $trans->details=$request->bill_no;
            $trans->bank=$request->acc;
            $trans->ac_num="";
            $trans->cheque=$request->cheque;
            $trans->save();
            if($trans->save()){
                return redirect()->back()->with('message','added successfull.');
            }
        else{
            return redirect()->back()->with('error','Sorry!can\'t added.');
        }
     }
    else if($request->payment=="bkash"){
        $bkas->date=$date;
        $bkas->amount=$request->paid;
        $bkas->status="debit";
        $bkas->event="purchase";
        $bkas->debit=$request->paid;
        $bkas->details=$request->bill_no;
        $bkas->bkash_ac=$request->acc;
        $bkas->bkash_num=$request->cheque;
        $bkas->save();
        if($bkas->save()){
            return redirect()->back()->with('message','added successfull.');
        }
    else{
        return redirect()->back()->with('error','Sorry!can\'t added.');
    }
    }
       
            // return redirect()->back()->with('info','Data added Successfully');
           
        }else{
            return redirect()->back()->with('error','Sorry!can\'t added.');
        }
     }
     return redirect()->back()->with('info','Data added Successfully');
}

public function deletepurchasebill(Request $request){
    $id=$request->id;
    $event=$request->event;
    $sup=$request->sup;

    $del=DB::table('pur_accounts')->where('voucher_no',$id)->delete();
    $custom= DB::table('suplierdues')->where('voucher_id',$id)->delete();

    if($del){

        $delet=DB::table('purchases')->where('voucher_id',$id)->delete();
        if($event == "cash"){
                    $cash=Cash::where('details',$id)->delete();
                    return response()->json(['success' => 'purchase succesful']);
        }else if($event == "bank")
        {
            $cash=Transbank::where('details',$id)->delete();
            return response()->json(['success' => 'purchase delete succesful']);
        }else if($event == "bkash"){
            $cash=bkash::where('details',$id)->delete();
            return response()->json(['success' => 'purchase delete succesful']);
        }else{
            return response()->json(['success' => 'purchase delete succesful']);
        }
    }else{
        return response()->json(['success' => 'purchase delete failed']);
    }
}
 
}
