<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cash;
use App\Models\Bank;
use App\Models\Transbank;
use App\Models\bkash;
use App\Models\Dipo;
use Carbon\Carbon;
use App\Models\Mobile;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\DB;

class SalesController extends Controller
{
    //

                  /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
        {
            $this->middleware('auth');
        }

    function invoiceNumber()
        {


            $latest = DB::table('account_sales')->latest()->select('bill_no')->first();

            if (! $latest) {
                return 'cumilla0101';
            }

            $string = preg_replace("/[^0-9\.]/", '', $latest->bill_no);

            return 'cumilla' . sprintf('%04d', $string+1);
        }
    public function index(){

        $sales=DB::table('products')->select('pro_name','id')->get();
        $customer=DB::table('customers')->select('name','id')->get();

        $invoice=$this->invoiceNumber();
        $bank=DB::table('banks')->get();
        $dipo=Dipo::all();
        $employee=DB::table('employees')->select('id','name')->get();
        $mobile=Mobile::all();
        return view('sales.sales',compact('sales','customer','invoice','bank','dipo','employee','mobile'));
    }

    public function showproduct(Request $request){
        $id=$request->id;

        $pro=DB::table('billwisestock')
  ->join('products','products.id','billwisestock.pid')
  ->join('dipos','dipos.id','billwisestock.dipo')
//   ->where('billwisestock.stock','!=',0)
  ->where('products.pro_cat',$id)
 // ->whereNotIn( 'stock', [1, 2, 7])
  ->select('billwisestock.*','products.*','dipos.id as dipoid','dipo_name')->get();

        return response()->json([
            'pur' => $pro,
        ]);
    }

    public function catagoryfetch(){
        $catagory=DB::table('catagories')->get();
        return response()->json([
            'catagory' => $catagory,
        ]);
    }

public function productinfo(Request $request){
    $id=$request->id;
    //$stock=DB::table('stock')->where('pid',$id)->select("stock","puQuant")->first();
  //  $pro=DB::table('purchases')->latest()->where('pid',$id)->select("pu_price","s_price")->first();

  $pro=DB::table('billwisestock')
  ->join('products','products.id','billwisestock.pid')
  ->where('pro_cat',$id)
  ->select('billwisestock.*','products.*')->get();

    if($pro){
        return response()->json([
           'pro' => $pro,
          //'stock' => $stock,
        ]);
    }else{
        return response()->json([
            //'pro' => $pro,
            'pro' => 0,
        ]);
    }

}

public function addsales(Request $request){
    $data=array();
//return $request;
$cuDate=Carbon::createFromFormat('d-m-Y',  $request->date)->format('Y-m-d');

    $year = Carbon::createFromFormat('d-m-Y',  $request->date)->format('Y');
     $yearm = Carbon::createFromFormat('d-m-Y', $request->date)->format('m');
     $month = $year.'-'.$yearm;

        $data['bill_no']=$request->input('bill_no');
        $data['pid']=$request->input('pid');

        $data['ref_id']=$request->input('reff_id');
        $data['dipo']=$request->input('dipo');
        $data['emp_id']=$request->input('employee');

        $data['date']=$cuDate;
        $data['month']=$month;
        $data['price']=$request->input('salesprice');
        $data['quantity']=$request->input('qty');
        $data['total']=$request->input('total');
    $success=DB::table('sales')->insert($data);
    if($success){
            return response()->json(['success' => 'sales successfull']);
        }else{
            return response()->json(['error' => 'sales failed']);
        }
    }

public  function viewbillpro(Request $request){
    $member = $request->get('id');
    $pur=DB::table('sales')
    ->join('products','products.id','sales.pid')
    ->select('products.pro_name','products.kg','products.liter','sales.*')
    ->where('bill_no',$member)
    ->get();
    return response()->json([
        'pro' => $pur,
    ]);
}

public function deletepro(Request $request){
    $id=$request->id;

    $success=DB::table('sales')->where('id',$id)->delete();
    if($success){
         return response()->json(['success' => 'delete successfull']);
     }else{
         return response()->json(['error' => 'delete failed']);
     }
}

public function addAccount(Request $request){
    $cash=new Cash();
    $trans=new Transbank();
    $bkas=new bkash();
    $cus=array();
    $cuDate=Carbon::createFromFormat('d-m-Y',  $request->date)->format('Y-m-d');
    $data=array();
    $data['bill_no']=$request->bill_no;
    $data['cus_id']=$request->cus_id;
    $data['date']=$cuDate;
    $data['subtotal']=$request->subtotal;
    $data['discount']=$request->discount;
    $data['total']=$request->totalamount;
    $data['delivery']=$request->dilivery;
    $data['creator_role']=Auth::user()->role_id ;

    $data['paid']=$request->paid;
    $data['due']=$request->due;
    $data['event']=$request->payment;

    $data['employee']=$request->employee;
    //$data['event']=$request->payment;

    $data['totalPro']=$request->count_pro;
    $invoice=$request->bill_no;

    //for dues
    $cus['cus_id']=$request->cus_id;
    $cus['status']='due';
    $cus['date']=$cuDate;
    $cus['voucher_id']=$request->bill_no;
    $cus['invoice']=$request->bill_no;
    $cus['paid']=$request->paid;
    $cus['due']=$request->due;
    $cus['event']=$request->payment;
    //
    $success=DB::table('account_sales')->insert($data);
    if ($success) {
        DB::table('salesdue')->insert($cus);
        // return redirect()->back()->with('message','added successfull.');
        if ($request->paid !=0) {

        if ($request->payment =="cash") {
            $cash->date=$cuDate;
            $cash->amount=$request->paid;
            $cash->status="credit";
            $cash->credit=$request->paid;
            $cash->event="sales";
            $cash->details=$request->bill_no;
            $cash->save();
            if ($cash->save()) {
                return redirect()->action(
                    [SalesController::class, 'print'],
                    ['invoice' => $invoice]
                );
            } else {
                return redirect()->back()->with('error', 'Sorry!can\'t added.');
            }
        } elseif ($request->payment=="bank") {
            $trans->date=$cuDate;
            $trans->amount=$request->paid;
            $trans->status="credit";
            $trans->event="sales";
            $trans->credit=$request->paid;
            $trans->details=$request->bill_no;
            $trans->bank=$request->acc;
            $trans->ac_num="";
            $trans->save();
            if ($trans->save()) {
                return redirect()->action(
                    [SalesController::class, 'print'],
                    ['invoice' => $invoice]
                );
            } else {
                return redirect()->back()->with('error', 'Sorry!can\'t added.');
            }
        } elseif ($request->payment=="bkash") {
            $bkas->date=$cuDate;
            $bkas->amount=$request->paid;
            $bkas->status="credit";
            $bkas->event="sales";
            $bkas->credit=$request->paid;
            $bkas->details=$request->bill_no;
            $bkas->bkash_ac=$request->acc;
            $bkas->bkash_num="";
            $bkas->save();
            if ($bkas->save()) {
                return redirect()->action(
                    [SalesController::class, 'print'],
                    ['invoice' => $invoice]
                );
            } else {
                return redirect()->back()->with('error', 'Sorry!can\'t added.');
            }
        }
    }else{
        return redirect()->action(
            [SalesController::class, 'print'],
            ['invoice' => $invoice]
        );
    }

       // return response()->json(['success' => 'sales successfull']);
    }else{
        return redirect()->back()->with('error','Sorry!can\'t added.');
    }
  }
    public function printInvoice(){
        return view('sales.print');
    }

    public function salesHistory(){
        return view('sales.saleshistory');
    }

    public function getData(Request $request)
    {
        if ($request->ajax()) {
            $data=DB::table('totalprowithtotalliter')
                ->join('customers','totalprowithtotalliter.cus_id','customers.id')
                ->select('bill_no','totalprowithtotalliter.id','totalprowithtotalliter.date','bill_no','customers.name','customers.phone',
                'event','totalPro', DB::raw('SUM(`toLiter`) AS `totalLiter`'),'subtotal','discount','total','paid','due','creator_role',)
                ->groupBy('bill_no')
                ->get();
            return Datatables::of($data)
            ->addIndexColumn()
            ->editColumn('date', function ($inquiry) {

                return  Carbon::parse($inquiry->date  )->format('d-m-Y');
            })

            ->editColumn('creator_role', function ($inquiry) {
                if ($inquiry->creator_role == 1) return 'Admin';
                if ($inquiry->creator_role == 2) return 'User';
                return 'Cancel';
            })
            // ->editColumn('totalLiter', function ($inquiry) {
            //     return  $inquiry->totalLiter.' L';
            // })
         ->addColumn('action', function($data){
                        $button = '<button type="button" name="edit" id="'.$data->bill_no.'" class="edit btn btn-primary btn-sm">print</button>';
                        $button .= '&nbsp;&nbsp;&nbsp;<button type="button" name="edit"  id="'.$data->bill_no.'//'.$data->event.'//'.$data->name.'" class="delete btn btn-danger btn-sm">Delete</button>';
                        return $button;
                    })
            ->rawColumns(['action'])
            ->make(true);
        }
    }

    public function deletesalesbill(Request $request){
        $id=$request->id;
        $event=$request->event;
        $cus=$request->cus;

        $del=DB::table('account_sales')->where('bill_no',$id)->delete();
        $custom= DB::table('salesdue')->where('voucher_id',$id)->delete();

        if($del){

            $delet=DB::table('sales')->where('bill_no',$id)->delete();
            if($event == "cash"){
                        $cash=Cash::where('details',$id)->delete();
                        return response()->json(['success' => 'sales succesful']);
            }else if($event == "bank")
            {
                $cash=Transbank::where('details',$id)->delete();
                return response()->json(['success' => 'sales delete succesful']);
            }else if($event == "bkash"){
                $cash=bkash::where('details',$id)->delete();
                return response()->json(['success' => 'sales delete succesful']);
            }else{
                return response()->json(['success' => 'sales delete succesful']);
            }
        }else{
            return response()->json(['success' => 'sales delete failed']);
        }
    }

    public function viewSales(Request $request){
        $member = $request->get('id');
        $pur=DB::table('sales')
        ->join('products','products.id','sales.pid')
        ->select('products.*','sales.*')
        ->where('bill_no',$member)
        ->get();
        return response()->json([
            'pur' => $pur,
        ]);
    }

    public function destroy(Request $request){
        print("hel");
    }




public function print($invoice){
        $account=DB::table('account_sales')
        ->join('customers','customers.id','account_sales.cus_id')
        ->select('customers.*','account_sales.*')
        ->where('bill_no',$invoice)->first();
        $pro=DB::table('sales')
        ->join('products','sales.pid','products.id')
        ->select('products.*','sales.*')
        ->where('bill_no',$invoice)->get();
        return view('sales.print',compact('invoice','account','pro'));
}

public function salesDue(){
    $pdue=DB::table('salesdue')
    ->join('customers','customers.id','salesdue.cus_id')
    ->select('customers.name','salesdue.*')
    ->get();
$supp=DB::table('customers')->select('id','name')->get();
$bank=Bank::all();
$mobile=Mobile::all();
$invoice=$this->cusDueinvoiceNumber();
return view('sales.sales_due',compact('pdue','supp','bank','mobile','invoice'));
}

public function duesales(Request $request){
    $pur=DB::table('salesdue')
    ->join('customers','customers.id','salesdue.cus_id')
    ->select('customers.name','salesdue.*')
    ->where('cus_id',$request->id)
    ->get();

    // $dueam=DB::table('suplierdues')->where('sup_id',$request->id)->sum('suplierdues.due');
    //  $paidam= DB::table('suplierdues')->where('sup_id',$request->id)->sum('suplierdues.paid');
    $ff = DB::table('salesdue')->latest()->select('due')->where('cus_id',$request->id)->first();
     $last=$ff;

    return response()->json([
        'pur' => $pur,
         'last' =>$last,
    ]);
}

function cusDueinvoiceNumber()
        {


            $latest = DB::table('salesdue')->latest()->select('invoice')->first();

            if (! $latest) {
                return 'cumdue0101';
            }

            $string = preg_replace("/[^0-9\.]/", '', $latest->invoice);

            return 'cumdue' . sprintf('%04d', $string+1);
        }

public function cusdue(Request $request){

    $validated = $request->validate([
        'sup_id' => 'required',
        'bill_no' => 'required',
        'olddue' => 'required',
        'paid' => 'required',
        'due' => 'required',
        'payment' => 'required',
    ]);
    $cash=new Cash();
    $trans=new Transbank();
    $bkas=new bkash();
    $cuDate=Carbon::createFromFormat('d-m-Y',  $request->date)->format('Y-m-d');

   $data=array();
   $data['cus_id']=$request->sup_id;
   $data['voucher_id']=$request->bill_no;
   $data['invoice']=$request->bill_no;
   $data['status']='paid';
   $data['date']=$cuDate;
   $data['event']=$request->payment;
   $data['paid']=$request->paid;
   $data['due']=$request->due;
   $success= DB::table('salesdue')->insert($data);
    if($success){

        if($request->payment=="cash"){
            $cash->date=$cuDate;
              $cash->amount=$request->paid;
              $cash->status="credit";
              $cash->credit=$request->paid;
              $cash->event="sales";
              $cash->details=$request->bill_no."/due";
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
        $trans->amount=$request->paid;
        $trans->status="credit";
        $trans->event="sales";
        $trans->credit=$request->paid;
        $trans->details=$request->bill_no."/due";
        $trans->bank=$request->acc;
        $trans->ac_num="";
        $trans->cheque=$request->cheque;
        $trans->save();
        if($trans->save()){
            return redirect()->back()->with('message','added successfull.');
        } else{
        return redirect()->back()->with('error','Sorry!can\'t added.');
    }
    }



else if($request->payment=="bkash"){
    $bkas->date=$cuDate;
    $bkas->amount=$request->paid;
    $bkas->status="credit";
    $bkas->event="sales";
    $bkas->credit=$request->paid;
    $bkas->details=$request->bill_no."/due";
    $bkas->bkash_ac=$request->acc;
    $bkas->bkash_num=$request->cheque;
    $bkas->save();
    if ($bkas->save()) {
        return redirect()->back()->with('message', 'added successfull.');
    }
    else{
        return redirect()->back()->with('error','Sorry!can\'t added.');
    }
}
else{
    return redirect()->back()->with('error','Sorry!can\'t added.');
}
}

}

public function salesamountdue(Request $request){
    $ff = DB::table('salesdue')->latest()->select('due')->where('cus_id',$request->id)->first();
         $getoldamount=$ff;

        return response()->json([
            'getoldamount' => $getoldamount,
        ]);
}

public function salesreport(){
    $puReport=DB::table('salesreport')
    ->join('products','salesreport.pid','products.id')
    ->join('catagories','products.pro_cat','catagories.id')
    ->select('catagories.*','products.pro_name','products.kg','products.liter','salesreport.*')->get();
   // print_r($puReport);
    return view("sales.salesreport")->with('pure',$puReport);
}
}
