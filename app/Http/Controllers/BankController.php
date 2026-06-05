<?php

namespace App\Http\Controllers;
use App\Models\Bank;
use App\Models\Mobile;
use DB;
use Illuminate\Http\Request;

class BankController extends Controller
{
    //
    public function __construct()
    {
        $this->middleware('auth');
    }


    public function newBank(){
        //print_r("hello");
        $bank=Bank::all();
        return view('bank.addbank',compact('bank'));
    }

    public function newbankadd(Request $request){
      $bank=new Bank();
      $bank->bank_name=$request->bank_name;
      $bank->ac_name=$request->ac_name;
      $bank->ac_number=$request->acc_number;
      $bank->branch=$request->branch;

      $bb=$bank->save();
      if($bb){
        return redirect()->back()->with('message','added successfull.');
    }
  else{
      return redirect()->back()->with('error','Sorry!can\'t added.');
    }
      

    }

    public function deleteBank($id){
       $bank=Bank::findorfail($id);
       $bb=$bank->delete();
       if($bb){
        return redirect()->back()->with('message','delete successfull.');
    }
  else{
      return redirect()->back()->with('error','Sorry!can\'t delete.');
    }
    }

    public function editbank(Request $request){
       $bank=array();
       $bank['bank_name']=$request->bank_name;
       $bank['ac_name']=$request->ac_name;
       $bank['ac_number']=$request->ac_number;
       $bank['branch']=$request->branch;
       
       $succes=DB::table('banks')->where('id',$request->bid)->update($bank);
    //    $bank->save();
        if($succes){
            return redirect()->back()->with('message','update successfull.');
        }
      else{
          return redirect()->back()->with('error','Sorry!can\'t update.');
        }
    }

    public function  mobile(){
      $mobile=Mobile::all();
      return view('bank.mobilebanking',compact('mobile'));
    }

    public function mobilebankadd(Request $request){
      $bank=array();
      $bank['ac_name']=$request->bank_name;
      $bank['user']=$request->ac_name;
      $bank['number']=$request->acc_number;
      $bank['details']=$request->branch;
      
      $succes=DB::table('mobiles')->insert($bank);
   //    $bank->save();
       if($succes){
           return redirect()->back()->with('message','add successfull.');
       }
     else{
         return redirect()->back()->with('error','Sorry!can\'t add.');
       }
    }

    public function editmobilebank(Request $request){
      $bank=array();
      $bank['ac_name']=$request->bank_name;
      $bank['user']=$request->ac_name;
      $bank['number']=$request->ac_number;
      $bank['details']=$request->branch;
       
       $succes=DB::table('mobiles')->where('id',$request->bid)->update($bank);
    //    $bank->save();
        if($succes){
            return redirect()->back()->with('message','update successfull.');
        }
      else{
          return redirect()->back()->with('error','Sorry!can\'t update.');
        }
    }

    public function deleteMobile($id){
      $bank=Mobile::findorfail($id);
      $bb=$bank->delete();
      if($bb){
       return redirect()->back()->with('message','delete successfull.');
   }
 else{
     return redirect()->back()->with('error','Sorry!can\'t delete.');
   }
    }
}
