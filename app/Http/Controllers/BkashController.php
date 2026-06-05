<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;
use App\Models\bkash;
use DataTables;
use Carbon\Carbon;
class BkashController extends Controller
{
    //
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(Request $request){
       return view('transaction.bkash');
    }

    public function getData(Request $request)
    {
        if ($request->ajax()) {
            if(!empty($request->from_date))
            {
                $data = DB::table('bkashes')
                ->join('mobiles','mobiles.id','bkashes.bkash_ac')
                ->select('bkashes.date','mobiles.ac_name','mobiles.number','bkashes.event','bkashes.debit','bkashes.credit')
                ->where('bkashes.date', '>=', $request->from_date)
                ->where('bkashes.date', '<=', $request->to_date)
            //    ->whereBetween('bkashes.date', [$request->from_date, $request->to_date])
               ->get();
            }
            else
            {
                $data = DB::table('bkashes')
                ->join('mobiles','mobiles.id','bkashes.bkash_ac')
                ->select('bkashes.date','mobiles.ac_name','mobiles.number','bkashes.event','bkashes.debit','bkashes.credit')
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
