<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cash;
use Carbon\Carbon;
use App\Models\Transbank;
use App\Models\bkash;
use App\Models\Bank;
use App\Models\Refference;
use App\Models\Comission;
use DB;
class RefferenceController extends Controller
{
    //
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(){
        $reff=Refference::all();
        return view('refference.newreffer',compact('reff'));
    }

    public function newreffadd(Request $request){
       $ref=new Refference();
       $ref->name=$request->name;
       $ref->phone=$request->phone;
       $ref->address="";
       $ref->email="";
       $ref->designation="";
       $ref->profesion=$request->profession;

       $ref->save();
       if($ref->save()){
            return redirect()->back()->with('message','added successfull.');
       }
     else{
         return redirect()->back()->with('error','Sorry!can\'t added.');
     }
    }

    public function deletereff($id){
        
        
        $ref=Refference::find($id);
        //   return $post;
        $ss=$ref->delete();
        if($ss){
            return redirect()->back()->with('message','delete successfull.');
        }
      else{
          return redirect()->back()->with('error','Sorry!can\'t delete.');
      }
    }
    
     function invoiceNumberr()
    {


         $latest = DB::table('expense_invoice')->latest()->select('invoice')->orderBy('invoice','Desc')->first();

            if (! $latest) {
                return 'cumexp0001';
            }
    
            $string = preg_replace("/[^0-9\.]/", '', $latest->invoice);
    
            return 'cumexp' . sprintf('%04d', $string+1);
    }

    public function editref(Request $request){
        $ref=Refference::findorfail($request->id);
        $ref->name=$request->name;
        $ref->phone=$request->phone;
        $ref->address="";
        $ref->email="";
        $ref->designation="";
        $ref->profesion=$request->profession;
 
        $ref->save();
        if($ref->save()){
             return redirect()->back()->with('message','update successfull.');
        }
      else{
          return redirect()->back()->with('error','Sorry!can\'t update.');
      }
    }

    public function comission(){
      
        $ref=DB::table('comissions')->get();
        //->join('refferences','refferences.id','rid')->select('refferences.*','comissions.*')
        $bank=DB::table('banks')->get();
        $mobile=DB::table('mobiles')->get();
        $rr=DB::table('refferences')->get();
        $invoice=$this->invoiceNumberr();
        return view('refference.comission',compact('ref','mobile','bank','rr','invoice'));
    }

    public function commisionadd(Request $request){

        $cash=new Cash();
        $trans=new Transbank();
        $bkas=new bkash();
      
        $cuDate=Carbon::createFromFormat('d-m-Y',  $request->date)->format('Y-m-d');
            $com=new Comission();
            $com->rid=$request->rid;
            $com->date=$cuDate;
            $com->amount=$request->amount;
            $com->event=$request->payment;
             $com->invoice=$request->invoice;
            
            $com->details=$request->details;
            
            $ar=array();
                $ar['invoice']=$request->invoice;
                try{
                      $sbb=DB::table('expense_invoice')->insert($ar);
                }catch(Exception $e) {
                     return redirect()->back()->with('erro','invoice entry duplicate');
                }
             
    if($sbb){
            $com->save();
            if($com->save()){ 
                
                if($request->payment=="cash"){
                    $cash->date=$cuDate;
                      $cash->amount=$request->amount;
                      $cash->status="debit";
                      $cash->debit=$request->amount;
                      $cash->event="comission";
                      $cash->details=$request->invoice;
                      $cash->save();
                      if($cash->save()){
                           return redirect()->back()->with('message','added successfull.');
                      }
                    else{
                        return redirect()->back()->with('error','Sorry!can\'t added.');
                    }
              }
              else if($request->payment=="bank"){
                $trans->date=$cuDate;
                $trans->amount=$request->amount;
                $trans->status="debit";
                $trans->event="comission";
                $trans->debit=$request->amount;
                $trans->details=$request->invoice;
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
            $bkas->date=$cuDate;
            $bkas->amount=$request->amount;
            $bkas->status="debit";
            $bkas->event="comission";
            $bkas->debit=$request->amount;
            $bkas->details=$request->invoice;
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
                //return redirect()->back()->with('message','added successfull.');
            }else{
                return redirect()->back()->with('error','Sorry!can\'t added.');
            }
            
    }else{
                return redirect()->back()->with('error','Sorry!can\'t added.');
            }
      
    }
    
    public function editcomission(Request $request){
        // return $request-> .' '.$request-> .' '.$request->.' '.$request->amount.' '.$request->;
         $data=array();
         $data2=array();
        $data['date']=$request->date;
        $cuDate=Carbon::createFromFormat('d-m-Y',  $request->date)->format('Y-m-d');   
        $data['date']=  $cuDate;
        $data['amount']=$request->amount;
       $data['rid']=$request->catagory;
        $data['details']=$request->details;
        $data['invoice']=$request->invoice;
        $inovoice=$request->invoice;

        $success=DB::table('comissions')->where('invoice',$inovoice)->update($data);
        if ($success) {
            // return redirect()->back()->with('info','Data added Successfully');
        
            if ($request->event == "cash") {
                $data2['date']=  $cuDate;
                $data2['amount']=$request->amount;
                $data2['debit']=$request->amount;
                
                $cash=DB::table('cashes')->where('details',$request->invoice)->where('event',"comission")->update($data2);

                if ($cash) {
                    return redirect()->back()->with('message', 'added successfull.');
                } else {
                    return redirect()->back()->with('error', 'Sorry!can\'t added.');
                }
            } elseif ($request->event=="bank") {
               $data2['date']=  $cuDate;
                $data2['amount']=$request->amount;
                $data2['debit']=$request->amount;
                
                $cash=DB::table('transbanks')->where('details',$request->invoice)->where('event',"comission")->update($data2);

                if ($cash) {
                    return redirect()->back()->with('message', 'added successfull.');
                } else {
                    return redirect()->back()->with('error', 'Sorry!can\'t added.');
                }
            } elseif ($request->event=="bkash") {
               $data2['date']=  $cuDate;
                $data2['amount']=$request->amount;
                $data2['debit']=$request->amount;
                
                $cash=DB::table('bkashes')->where('details',$request->invoice)->where('event',"comission")->update($data2);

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
