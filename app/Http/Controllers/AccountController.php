<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;
use Carbon\Carbon;
use App\Models\Cash;
use App\Models\Transbank;
use App\Models\bkash;
class AccountController extends Controller
{
    //

    public function __construct()
    {
        $this->middleware('auth');
    }
    public function index(){
        
        $cashdebit=DB::table('cashes')->where('STATUS','debit')->select('amount')->sum('amount');
        $cashcredit=DB::table('cashes')->where('STATUS','credit')->select('amount')->sum('amount');
        $handcash=intval($cashcredit)-intval($cashdebit);
        //print_r($handcash);

        $bkashdebit=DB::table('bkashes')->where('STATUS','debit')->select('amount')->sum('amount');
        $bkashcredit=DB::table('bkashes')->where('STATUS','credit')->select('amount')->sum('amount');
        $bkashcash=intval($bkashcredit)-intval($bkashdebit);
        //print_r($bkashcash);

        $bankdebit=DB::table('transbanks')->where('STATUS','debit')->select('amount')->sum('amount');
        $bankcredit=DB::table('transbanks')->where('STATUS','credit')->select('amount')->sum('amount');
        $bankcash=intval($bankcredit)-intval($bankdebit);
        //print_r($bankcash);

        $bankasset=DB::table('transbanks')->where('event','capital')->select('amount')->sum('amount');
        $handcashasset=DB::table('cashes')->where('event','capital')->select('amount')->sum('amount');
        $bkashasset=DB::table('bkashes')->where('event','capital')->select('amount')->sum('amount');

        $total=$handcash+ $bkashcash+ $bankcash;
         return view('report.account',compact('handcash','bkashcash','bankcash','total','bankasset','handcashasset','bkashasset'));
    }

    public function incomesheet(){
       //   DB::table('transbanks')->sum('transbanks.amount')->where('transbanks.','')->groupBy('transbanks.event')->get();
  return view('report.incomesheet');
    }


    public function balancesheet(){
        return view('report.balancesheet');
    }

    public function balancedata(){

  //capital liabilities
  $bankcapital=DB::table('transbanks')->where('event','capital')->select('amount')->sum('amount');
  $handcashcapital=DB::table('cashes')->where('event','capital')->select('amount')->sum('amount');
  $bkashacapital=DB::table('bkashes')->where('event','capital')->select('amount')->sum('amount');

  $capital=$bankcapital+ $handcashcapital+ $bkashacapital;
  //suppliers

  $bankpurchase=DB::table('transbanks')->where('event','purchase')->select('amount')->sum('amount');
  $handcashpurchase=DB::table('cashes')->where('event','purchase')->select('amount')->sum('amount');
  $bkashapurchase=DB::table('bkashes')->where('event','purchase')->select('amount')->sum('amount');

  $purchase=$bankpurchase+ $handcashpurchase+ $bkashapurchase;
// wage expense

$bankemployee=DB::table('transbanks')->where('event','employee')->select('amount')->sum('amount');
$handcashemployee=DB::table('cashes')->where('event','employee')->select('amount')->sum('amount');
$bkashaemployee=DB::table('bkashes')->where('event','employee')->select('amount')->sum('amount');

$employee=$bankemployee+ $handcashemployee+ $bkashaemployee;
//Expenses
$bankExpenses=DB::table('transbanks')->where('event','Expenses') ->orWhere('event', 'comission')->select('amount')->sum('amount');
$handcashExpenses=DB::table('cashes')->where('event','Expenses')->orWhere('event','comission')->select('amount')->sum('amount');
$bkashExpenses=DB::table('bkashes')->where('event','Expenses')->orWhere('event','comission')->select('amount')->sum('amount');

$Expenses=$bankExpenses+ $handcashExpenses+ $bkashExpenses;


$currentliabilities= $purchase+$employee+$Expenses;

$totalliabilities= $capital+$currentliabilities;





// inventory or stock
            $sk=DB::table('stock')->get();
         
            $total=0;
            foreach($sk as $row){
                if(!isset($row->stock)){
                    $tt=$row->puQuant*$row->price;
                }else{
                    $tt=$row->stock * $row->price;
                }
                $total = $total+$tt;
            }
//cash in hand
            $cashdebit=DB::table('cashes')->where('STATUS','debit')->select('amount')->sum('amount');
            $cashcredit=DB::table('cashes')->where('STATUS','credit')->select('amount')->sum('amount');
            $handcash=intval($cashcredit)-intval($cashdebit);
            //mobile bank 
            $bkashdebit=DB::table('bkashes')->where('STATUS','debit')->select('amount')->sum('amount');
            $bkashcredit=DB::table('bkashes')->where('STATUS','credit')->select('amount')->sum('amount');
            $bkashcash=intval($bkashcredit)-intval($bkashdebit);

            //bank
            $bankdebit=DB::table('transbanks')->where('STATUS','debit')->select('amount')->sum('amount');
            $bankcredit=DB::table('transbanks')->where('STATUS','credit')->select('amount')->sum('amount');
            $bankcash=intval($bankcredit)-intval($bankdebit);
            //invest
            $bankinvest=DB::table('transbanks')->where('event','invest')->select('amount')->sum('amount');
            $handcashinvest=DB::table('cashes')->where('event','invest')->select('amount')->sum('amount');
            $bkashinvest=DB::table('bkashes')->where('event','invest')->select('amount')->sum('amount');

            $invest=$bankinvest+ $handcashinvest+ $bkashinvest;


            $currentasset=$total+$handcash+$bkashcash+$bankcash;


            $asset=$invest+$currentasset;
          
            $goodwell=$totalliabilities-$asset;

            $totalasset=$asset+$goodwell;

        return response()->json([
            'inventory' =>  $total,
            'handcash' => $handcash,
            'bkashcash' => $bkashcash,
            'bankcash' => $bankcash,
            'invest' => $invest,
            'currentasset' =>$currentasset,
            'totalasset' => $totalasset,
            'goodwell'=> $goodwell,
            //liabilities
            'capital' => $capital,
            'purchase' => $purchase,
            'employee' => $employee,
            'Expenses' => $Expenses,
            'currentliabilities' => $currentliabilities,
            'totalliabilities' =>$totalliabilities,


        ]);
    }

    public function fetchincome(Request $request){


        if($request->id == "year"){
            $salesbank=DB::table('transbanks')->where('event','sales')->select('amount')->sum('amount');
            $salesbkash=DB::table('bkashes')->where('event','sales')->select('amount')->sum('amount');
            $saleshandcash=DB::table('cashes')->where('event','sales')->select('amount')->sum('amount');
            $sales=intval($salesbank)+intval($salesbkash)+intval($saleshandcash);
    
            $supbank=DB::table('transbanks')->where('event','purchase')->select('amount')->sum('amount');
            $supbkash=DB::table('bkashes')->where('event','purchase')->select('amount')->sum('amount');
            $suphandcash=DB::table('cashes')->where('event','purchase')->select('amount')->sum('amount');
            $sup=intval($supbank)+intval($supbkash)+intval($suphandcash);
    
            $empbank=DB::table('transbanks')->where('event','employee')->select('amount')->sum('amount');
            $empbkash=DB::table('bkashes')->where('event','employee')->select('amount')->sum('amount');
            $emphandcash=DB::table('cashes')->where('event','employee')->select('amount')->sum('amount');
            $emp=intval($empbkash)+intval($empbank)+intval($emphandcash);
    
            // $exbank=DB::table('transbanks')->where('event','Expenses')->select('amount')->sum('amount');
            // $exbkash=DB::table('bkashes')->where('event','Expenses')->select('amount')->sum('amount');
            // $exhandcash=DB::table('cashes')->where('event','Expenses')->select('amount')->sum('amount');
            // $ex=intval($exbank)+intval($exbkash)+intval($exhandcash);
    //wage
            $exbank=DB::table('transbanks')->where('event','Expenses') ->select('amount')->sum('amount');
            $exhandcash=DB::table('cashes')->where('event','Expenses')->select('amount')->sum('amount');
            $exbkash=DB::table('bkashes')->where('event','Expenses')->select('amount')->sum('amount');

            $ex=intval($exbank)+intval($exbkash)+intval($exhandcash);
    
            $combank=DB::table('transbanks')->where('event','comission')->select('amount')->sum('amount');
            $comhandcash=DB::table('cashes')->where('event','comission')->select('amount')->sum('amount');
            $combkash=DB::table('bkashes')->where('event','comission')->select('amount')->sum('amount');
            $com=intval($combank)+intval($comhandcash)+intval($combkash);
     
            $totalexp=$sup+$emp+$ex+$com;


            // $totalexp=$sup+$emp+$ex;
            $netincome=$sales- $totalexp;
    
        }else{
            $now = Carbon::now();
            $salesbank=DB::table('transbanks')->where('event','sales')->whereMonth('date', Carbon::now()->month)->whereYear('date', $now->year)->select('amount')->sum('amount');
            $salesbkash=DB::table('bkashes')->where('event','sales')->whereMonth('date', Carbon::now()->month)->whereYear('date', $now->year)->select('amount')->sum('amount');
            $saleshandcash=DB::table('cashes')->where('event','sales')->whereMonth('date', Carbon::now()->month)->whereYear('date', $now->year)->select('amount')->sum('amount');
            $sales=intval($salesbank)+intval($salesbkash)+intval($saleshandcash);
     
            $supbank=DB::table('transbanks')->where('event','purchase')->whereMonth('date', Carbon::now()->month)->whereYear('date', $now->year)->select('amount')->sum('amount');
            $supbkash=DB::table('bkashes')->where('event','purchase')->whereMonth('date', Carbon::now()->month)->whereYear('date', $now->year)->select('amount')->sum('amount');
            $suphandcash=DB::table('cashes')->where('event','purchase')->whereMonth('date', Carbon::now()->month)->whereYear('date', $now->year)->select('amount')->sum('amount');
            $sup=intval($supbank)+intval($supbkash)+intval($suphandcash);
     
            $empbank=DB::table('transbanks')->where('event','employee')->whereMonth('date', Carbon::now()->month)->whereYear('date', $now->year)->select('amount')->sum('amount');
            $empbkash=DB::table('bkashes')->where('event','employee')->whereMonth('date', Carbon::now()->month)->whereYear('date', $now->year)->select('amount')->sum('amount');
            $emphandcash=DB::table('cashes')->where('event','employee')->whereMonth('date', Carbon::now()->month)->whereYear('date', $now->year)->select('amount')->sum('amount');
            $emp=intval($empbkash)+intval($empbank)+intval($emphandcash);
     
            $exbank=DB::table('transbanks')->where('event','Expenses')->whereMonth('date', Carbon::now()->month)->whereYear('date', $now->year)->select('amount')->sum('amount');
            $exbkash=DB::table('bkashes')->where('event','Expenses')->whereMonth('date', Carbon::now()->month)->whereYear('date', $now->year)->select('amount')->sum('amount');
            $exhandcash=DB::table('cashes')->where('event','Expenses')->whereMonth('date', Carbon::now()->month)->whereYear('date', $now->year)->select('amount')->sum('amount');
            $ex=intval($exbank)+intval($exbkash)+intval($exhandcash);
     

            $combank=DB::table('transbanks')->where('event','comission')->whereMonth('date', Carbon::now()->month)->whereYear('date', $now->year)->select('amount')->sum('amount');
            $comhandcash=DB::table('cashes')->where('event','comission')->whereMonth('date', Carbon::now()->month)->whereYear('date', $now->year)->select('amount')->sum('amount');
            $combkash=DB::table('bkashes')->where('event','comission')->whereMonth('date', Carbon::now()->month)->whereYear('date', $now->year)->select('amount')->sum('amount');
            $com=intval($combank)+intval($comhandcash)+intval($combkash);
     
            $totalexp=$sup+$emp+$ex+$com;
            $netincome=$sales- $totalexp;
     
     
        }
        return response()->json([
            'sales' => $sales,
            'sup' => $sup,
            'emp' => $emp,
            'ex' => $ex,
            'totalexp' => $totalexp,
            'netincome' => $netincome,
            'com' => $com,
        ]);
    }

    public function fetchincomemonth(Request $request){

            $res=$request->res;
            $year=$request->year;
         
            $salesbank=DB::table('transbanks')->where('event','sales')->whereMonth('date', $res)->whereYear('date', $year)->select('amount')->sum('amount');
            $salesbkash=DB::table('bkashes')->where('event','sales')->whereMonth('date', $res)->whereYear('date', $year)->select('amount')->sum('amount');
            $saleshandcash=DB::table('cashes')->where('event','sales')->whereMonth('date', $res)->whereYear('date', $year)->select('amount')->sum('amount');
            $sales=intval($salesbank)+intval($salesbkash)+intval($saleshandcash);
     
            $supbank=DB::table('transbanks')->where('event','purchase')->whereMonth('date', $res)->whereYear('date', $year)->select('amount')->sum('amount');
            $supbkash=DB::table('bkashes')->where('event','purchase')->whereMonth('date', $res)->whereYear('date', $year)->select('amount')->sum('amount');
            $suphandcash=DB::table('cashes')->where('event','purchase')->whereMonth('date', $res)->whereYear('date', $year)->select('amount')->sum('amount');
            $sup=intval($supbank)+intval($supbkash)+intval($suphandcash);
     
            $empbank=DB::table('transbanks')->where('event','employee')->whereMonth('date', $res)->whereYear('date', $year)->select('amount')->sum('amount');
            $empbkash=DB::table('bkashes')->where('event','employee')->whereMonth('date', $res)->whereYear('date', $year)->select('amount')->sum('amount');
            $emphandcash=DB::table('cashes')->where('event','employee')->whereMonth('date', $res)->whereYear('date', $year)->select('amount')->sum('amount');
            $emp=intval($empbkash)+intval($empbank)+intval($emphandcash);
     
            $exbank=DB::table('transbanks')->where('event','Expenses')->whereMonth('date', $res)->whereYear('date', $year)->select('amount')->sum('amount');
            $exbkash=DB::table('bkashes')->where('event','Expenses')->whereMonth('date', $res)->whereYear('date', $year)->select('amount')->sum('amount');
            $exhandcash=DB::table('cashes')->where('event','Expenses')->whereMonth('date', $res)->whereYear('date', $year)->select('amount')->sum('amount');
            $ex=intval($exbank)+intval($exbkash)+intval($exhandcash);
     

            $combank=DB::table('transbanks')->where('event','comission')->whereMonth('date', $res)->whereYear('date', $year)->select('amount')->sum('amount');
            $comhandcash=DB::table('cashes')->where('event','comission')->whereMonth('date', $res)->whereYear('date', $year)->select('amount')->sum('amount');
            $combkash=DB::table('bkashes')->where('event','comission')->whereMonth('date', $res)->whereYear('date', $year)->select('amount')->sum('amount');
            $com=intval($combank)+intval($comhandcash)+intval($combkash);
     
            $totalexp=$sup+$emp+$ex+$com;
            $netincome=$sales- $totalexp;
     
     
        
        return response()->json([
            'sales' => $sales,
            'sup' => $sup,
            'emp' => $emp,
            'ex' => $ex,
            'totalexp' => $totalexp,
            'netincome' => $netincome,
            'com' => $com,
        ]);


    }
    
    public function addExchange(Request $request){
          $cash=new Cash();
        $trans=new Transbank();
        $bkas=new bkash();
        $cuDate=Carbon::createFromFormat('d-m-Y',  $request->date)->format('Y-m-d');
           $date=$cuDate;
         if($request->from=="cash"){
                $cash->date=$date;
                  $cash->amount=$request->amount;
                  $cash->status="debit";
                  $cash->debit=$request->amount;
                  $cash->event="exchange out";
                  $cash->details="Taka exchange from Cash";
                  $cash->save();
                  if($cash->save()){
        //               return response()->json([
        //     'success' =>"successful",
        // ]);
                  }
                else{
                      return response()->json([
                            'error' =>"added failed",
                        ]);
                }
          }
          else if($request->from=="bank"){
            $trans->date=$date;
            $trans->amount=$request->amount;
            $trans->status="debit";
            $trans->event="exchange out";
            $trans->debit=$request->amount;
            $trans->details="Taka exchange from Cash";
            $trans->bank=$request->acc;
            $trans->ac_num="";
            $trans->cheque="";
            $trans->save();
            if($trans->save()){
        //         return response()->json([
        //     'success' =>"successful",
        // ]);
            }
        else{
              return response()->json([
            'error' =>"added failed",
        ]);
        }
     }
    else if($request->from=="bkash"){
        $bkas->date=$date;
        $bkas->amount=$request->amount;
        $bkas->status="debit";
        $bkas->event="exchange out";
        $bkas->debit=$request->amount;
        $bkas->details="Taka exchange from Cash";
        $bkas->bkash_ac=$request->acc;
        $bkas->bkash_num="";
        $bkas->save();
        if($bkas->save()){
        //   return response()->json([
        //     'success' =>"successful",
        // ]);
        }
    else{
          return response()->json([
            'error' =>"added failed",
        ]);
    }
    }else{
          return response()->json([
            'error' =>"added failed",
        ]);
    }
  
  
  // to
  
   if($request->to=="cash"){
                $cash->date=$date;
                  $cash->amount=$request->amount;
                  $cash->status="credit";
                  $cash->credit=$request->amount;
                  $cash->event="exchange in";
                  $cash->details="Taka exchange from Cash";
                  $cash->save();
                  if($cash->save()){
                       return response()->json([
            'success' =>"successful",
        ]);
                  }
                else{
                      return response()->json([
                            'error' =>"added failed",
                        ]);
                }
          }
          else if($request->to=="bank"){
            $trans->date=$date;
            $trans->amount=$request->amount;
            $trans->status="credit";
            $trans->event="exchange in";
            $trans->credit=$request->amount;
            $trans->details="Taka exchange to bank";
            $trans->bank=$request->toacc;
            $trans->ac_num="";
            $trans->cheque="";
            $trans->save();
            if($trans->save()){
                return response()->json([
            'success' =>"successful",
        ]);
            }
        else{
              return response()->json([
            'error' =>"added failed",
        ]);
        }
     }
    else if($request->to=="bkash"){
        $bkas->date=$date;
        $bkas->amount=$request->amount;
        $bkas->status="credit";
        $bkas->event="exchange in";
        $bkas->credit=$request->amount;
        $bkas->details="Taka exchange from mobile bank";
        $bkas->bkash_ac=$request->toacc;
        $bkas->bkash_num="";
        $bkas->save();
        if($bkas->save()){
           return response()->json([
            'success' =>"successful",
        ]);
        }
    else{
          return response()->json([
            'error' =>"added failed",
        ]);
    }
    }
  
      
    }


}
