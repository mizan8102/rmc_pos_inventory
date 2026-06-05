<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;
use Carbon\Carbon;
use App\Models\Cash;
use App\Models\Bank;
use App\Models\Transbank;
use App\Models\bkash;
class ExpenseController extends Controller
{
    //
    public function __construct()
    {
        $this->middleware('auth');
    }
    
     function invoiceNumber()
        {
            $latest = DB::table('expense_invoice')->latest()->select('invoice')->orderBy('invoice','Desc')->first();

            if (! $latest) {
                return 'cumexp0001';
            }
    
            $string = preg_replace("/[^0-9\.]/", '', $latest->invoice);
    
            return 'cumexp' . sprintf('%04d', $string+1);
        }

    public function item(){
        $item=DB::table('expense_item')->get();
        return view("expense.item",compact("item"));
    }
    // public function add(){
        
    // }
    public function manage(){
        $expense=DB::table('expense_item')->get();
        $bank=Bank::all();
        $mobile=DB::table('mobiles')->get();
        $te=DB::table('expense')
        ->join("expense_item","expense_item.id","expense.item")
        ->select('expense_item.item as itt','expense.*')
        ->orderBy('expense.id',"DESC")
        ->get();
        return view("expense.manageExpense")->with('exp',$expense)->with("te",$te)->with('bank',$bank)->with('mobile',$mobile)->with('invoice',$this->invoiceNumber());
    }
    public function statement(){
        
    }

    //add item
    public function addItem(Request $request){
        $data=array();
        $cash=new Cash();
        $data['item']=$request->item_name;
        $success=DB::table('expense_item')->insert($data);
        if($success){

            // return redirect()->back()->with('info','Data added Successfully');
            return redirect()->back()->with('message','Added successfull.');
        }else{
            return redirect()->back()->with('error','added failed.');
        }
    }

    public function deleteItem($id){
        $success=DB::table('expense_item')->where('id',$id)->delete();
        if($success){
            // return redirect()->back()->with('info','Data added Successfully');
            return redirect()->back()->with('message','Delete successfull.');
        }else{
            return redirect()->back()->with('error','Delete failed.');
        }
    }

    public function addexpense(Request $request){
        $data=array();
        $cash=new Cash();
        $trans=new Transbank();
        $bkas=new bkash();
        $data['item']=$request->item;
        $cuDate=Carbon::createFromFormat('d-m-Y',  $request->date)->format('Y-m-d');   
        $data['date']=  $cuDate;
        $data['amount']=$request->amount;
        $data['event']=$request->payment;
        $data['details']=$request->details;
        $data['invoice_expense']=$request->invoice;
        $inovoice=$request->invoice;
 $ar=array();
                $ar['invoice']=$request->invoice;
                try{
                      $sbb=DB::table('expense_invoice')->insert($ar);
                }catch(Exception $e) {
                     return redirect()->back()->with('erro','invoice entry duplicate');
                }
    if($sbb){
        
                
        $success=DB::table('expense')->insert($data);
        if ($success) {
            
            
            // return redirect()->back()->with('info','Data added Successfully');
        
            if ($request->payment == "cash") {
                $cash->date=  $cuDate;
                $cash->amount=$request->amount;
                $cash->status="debit";
                $cash->event="Expenses";
                $cash->debit=$request->amount;
                $cash->details=$inovoice;
                $cash->save();
                if ($cash->save()) {
                    return redirect()->back()->with('message', 'added successfull.');
                } else {
                    return redirect()->back()->with('error', 'Sorry!can\'t added.');
                }
            } elseif ($request->payment=="bank") {
                $trans->date=  $cuDate;
                $trans->amount=$request->amount;
                $trans->status="debit";
                $trans->event="Expenses";
                $trans->debit=$request->amount;
                $trans->details=$inovoice;
                $trans->bank=$request->acc;
                $trans->ac_num="";
                $trans->cheque=$request->cheque;
                $trans->save();
                if ($trans->save()) {
                    return redirect()->back()->with('message', 'added successfull.');
                } else {
                    return redirect()->back()->with('error', 'Sorry!can\'t added.');
                }
            } elseif ($request->payment=="bkash") {
                $bkas->date=  $cuDate;
                $bkas->amount=$request->amount;
                $bkas->status="debit";
                $bkas->event="Expenses";
                $bkas->debit=$request->amount;
                $bkas->details=$inovoice;
                $bkas->bkash_ac=$request->acc;
                $bkas->bkash_num=$request->cheque;
                $bkas->save();
                if ($bkas->save()) {
                    return redirect()->back()->with('message', 'added successfull.');
                } else {
                    return redirect()->back()->with('error', 'Sorry!can\'t added.');
                }
               
            
                // return redirect()->back()->with('message','Added successfull.');
            } else {
                return redirect()->back()->with('error', 'added failed.');
            }
        } else {
                return redirect()->back()->with('error', 'added failed.');
            }
        }
    }
    
    public function editExpense(Request $request){
         $data=array();
         $data2=array();
        $data['item']=$request->item;
        $cuDate=Carbon::createFromFormat('d-m-Y',  $request->date)->format('Y-m-d');   
        $data['date']=  $cuDate;
        $data['amount']=$request->amount;
      
        $data['details']=$request->details;
        $data['invoice_expense']=$request->invoice;
        $inovoice=$request->invoice;

        $success=DB::table('expense')->where('invoice_expense',$inovoice)->update($data);
        if ($success) {
            // return redirect()->back()->with('info','Data added Successfully');
        
            if ($request->payment == "cash") {
                $data2['date']=  $cuDate;
                $data2['amount']=$request->amount;
                $data2['debit']=$request->amount;
                
                $cash=DB::table('cashes')->where('details',$request->invoice)->where('event',"Expenses")->update($data2);

                if ($cash) {
                    return redirect()->back()->with('message', 'added successfull.');
                } else {
                    return redirect()->back()->with('error', 'Sorry!can\'t added.');
                }
            } elseif ($request->payment=="bank") {
               $data2['date']=  $cuDate;
                $data2['amount']=$request->amount;
                $data2['debit']=$request->amount;
                
                $cash=DB::table('transbanks')->where('details',$request->invoice)->where('event',"Expenses")->update($data2);

                if ($cash) {
                    return redirect()->back()->with('message', 'added successfull.');
                } else {
                    return redirect()->back()->with('error', 'Sorry!can\'t added.');
                }
            } elseif ($request->payment=="bkash") {
               $data2['date']=  $cuDate;
                $data2['amount']=$request->amount;
                $data2['debit']=$request->amount;
                
                $cash=DB::table('bkashes')->where('details',$request->invoice)->where('event',"Expenses")->update($data2);

                if ($cash) {
                    return redirect()->back()->with('message', 'added successfull.');
                } else {
                    return redirect()->back()->with('error', 'Sorry!can\'t added.');
                }
               
            
                // return redirect()->back()->with('message','Added successfull.');
            } else {
                return redirect()->back()->with('error', 'added failed.');
            }
            
        } else {
                    return redirect()->back()->with('error', 'Sorry!can\'t added.');
                }
    }
}
