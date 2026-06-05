<?php

namespace App\Http\Controllers;
use DB;
use DataTables;
use Illuminate\Http\Request;
use Carbon\Carbon;
class TransbankController extends Controller
{
    //

    public function __construct()
    {
        $this->middleware('auth');
    }

    public function bankpay(){
       return view('transaction.bank');
    }

    public function getData(Request $request){
        if ($request->ajax()) {
            if(!empty($request->from_date))
            {
                $data = DB::table('transbanks')
                ->join('banks','banks.id','transbanks.bank')
                ->select('transbanks.date','banks.bank_name','banks.ac_name','transbanks.cheque','transbanks.event','transbanks.debit','transbanks.credit')
                ->where('transbanks.date', '>=', $request->from_date)
                ->where('transbanks.date', '<=', $request->to_date)
            //    ->whereBetween('bkashes.date', [$request->from_date, $request->to_date])
               ->get();
            }
            else
            {
                $data = DB::table('transbanks')
                ->join('banks','banks.id','transbanks.bank')
                ->select('transbanks.date','banks.bank_name','banks.ac_name','transbanks.cheque','transbanks.event','transbanks.debit','transbanks.credit')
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

}
