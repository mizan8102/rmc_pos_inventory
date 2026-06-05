<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;
use Carbon\Carbon;
class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        // $students =DB::table('chartSales')->whereMonth('created_at', Carbon::now()->month)->get();
        $cuDate=date("Y-m-d");
        $now = Carbon::now();
        $tsales=DB::table('account_sales')->where('date',$cuDate)
        ->sum('total');
        $post = DB::table('salesforchart')->whereMonth('date',$now->month)->whereYear('date', '=', $now->year)->get('*')->toArray();
        $data=array();
        $pu=array();
      foreach($post as $row)
       {
          $data[] = array
           (
            'label'=>$row->date,
            'y'=>$row->total
           ); 
       }

       $pust = DB::table('purchaseforchart')->whereMonth('date',$now->month)->whereYear('date', '=', $now->year)->get('*')->toArray();
       foreach($pust as $row)
        {
           $pu[] = array
            (
             'label'=>$row->date,
             'y'=>$row->total
            ); 
        }
        
      return view('home',['data' => $data,'pu'=>$pu],compact('tsales'));
        //return view('');
    }
}
