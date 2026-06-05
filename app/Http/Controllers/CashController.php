<?php

namespace App\Http\Controllers;
use DB;
use App\Models\Cash;
use App\Models\Bank;
use App\Models\Transbank;
use App\Models\bkash;
use DataTables;
use Carbon\Carbon;
use Illuminate\Http\Request;

class CashController extends Controller
{
    //
    public function __construct()
    {
        $this->middleware('auth');
    }
    public function index(){
        $cash=Cash::all();
        return view("transaction.cash",compact('cash'));
    }

    public function getData(Request $request){
        if ($request->ajax()) {
            if(!empty($request->from_date))
            {
                $data = DB::table('cashes')
          
                ->select('date','event','debit','credit')
                ->where('date', '>=', $request->from_date)
                ->where('date', '<=', $request->to_date)
            //    ->whereBetween('bkashes.date', [$request->from_date, $request->to_date])
               ->get();
            }
            else
            {
                $data = DB::table('cashes')
                ->select('date','event','debit','credit')
                ->get();
            }
            return Datatables::of($data)
                ->addIndexColumn()
                ->editColumn('date', function ($inquiry) {
              
                    return  Carbon::parse($inquiry->date  )->format('d-m-Y');
                })
                ->make(true);
        }
     }
     
    public function exchange(){
        $bank=Bank::all();
        $mobile=DB::table('mobiles')->get();
        return view('transaction.exchange',compact('bank','mobile'));
    }

    public function invest(){
        $bank=Bank::all();
        $mobile=DB::table('mobiles')->get();
        return view('transaction.invest',compact('bank','mobile'));
    }

    public function investadd(Request $request){
        $cash=new Cash();
        $trans=new Transbank();
        $bkas=new bkash();

        if($request->catagory=="capital"){
            $status="debit";
        }else if($request->catagory=="invest"){
            $status="credit";
        
        }else if($request->catagory=="expenditure"){
            $status="debit";
        }
        if ($request->payment == "cash") {
            $cash->date=$request->date;
            $cash->amount=$request->amount;
            $cash->status=$status;
            $cash->event=$request->catagory;
            $cash->credit=$request->amount;
            $cash->details=$request->details;
            $cash->save();
            if ($cash->save()) {
                return redirect()->back()->with('message', 'added successfull.');
            } else {
                return redirect()->back()->with('error', 'Sorry!can\'t added.');
            }
        } elseif ($request->payment=="bank") {
            $trans->date=$request->date;
            $trans->amount=$request->amount;
            $trans->status=$status;
            $trans->event=$request->catagory;
            $trans->credit=$request->amount;
            $trans->details=$request->details;
            $trans->bank=$request->acc;
            $trans->ac_num="";
            $trans->save();
            if ($trans->save()) {
                return redirect()->back()->with('message', 'added successfull.');
            } else {
                return redirect()->back()->with('error', 'Sorry!can\'t added.');
            }
        } elseif ($request->payment=="bkash") {
            $bkas->date=$request->date;
            $bkas->amount=$request->amount;
            $bkas->status=$status;
            $bkas->event=$request->catagory;
            $bkas->credit=$request->amount;
            $bkas->details=$request->details;
            $bkas->bkash_ac=$request->acc;
            $bkas->bkash_num="";
            $bkas->save();
            if ($bkas->save()) {
                return redirect()->back()->with('message', 'added successfull.');
            } else {
                return redirect()->back()->with('error', 'Sorry!can\'t added.');
            }
        }
    }
}
