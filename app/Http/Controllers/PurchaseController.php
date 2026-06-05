<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;
use Carbon\Carbon;
use App\Models\Cash;
use App\Models\Transbank;
use App\Models\bkash;
use App\Models\Bank;
use App\Models\Dipo;
use DataTables;
use App\Models\Mobile;

use Illuminate\Support\Str;
class PurchaseController extends Controller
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
    public $vo= "";

    function invoiceNumber()
    {


        $latest = DB::table('pur_accounts')->latest()->select('voucher_no')->first();

        if (! $latest) {
            return '1';
        }

        $string = preg_replace("/[^0-9\.]/", '', $latest->voucher_no);

        return  $string+1;
    }
    public function index(){
        $supplier=DB::table('suppliers')->get();
        $product =DB::table('products')->get();
        $bank=Bank::all();
        $dipo=Dipo::all();
        $mobile=Mobile::all();
        $invoice=$this->invoiceNumber();
        return view('purchase.purchase_demo',compact('supplier','invoice','product','bank','dipo','mobile'));
    }



    public function addpur(Request $request){
        $data=array();
        $data['sup_id']=$request->input('sup_id');
        $data['voucher_id']=$request->input('voucher_id');
        $this->vo=$request->input('voucher_id');
        $data['date']=$request->input('cudate');
        $data['pid']=$request->input('pro_id');
        $data['pu_price']=$request->input('pprice');
        $data['s_price']=$request->input('sprice');
        $data['quant']=$request->input('qty');
        $data['expire_date']=$request->input('exdate');
        
        $success=DB::table('purchases')->insert($data);
        if($success){
            // return redirect()->back()->with('info','Data added Successfully');
            return response()->json(['success' => 'purchase successfull']);
        }else{
            return response()->json(['error' => 'purchase failed']);
        }
    }

    public function viewPurchase(Request $request){
        $member = $request->get('id');
            $pur=DB::table('purchases')
            ->join('products','products.id','purchases.pid')
            ->select('products.*','purchases.*')
            ->where('voucher_id',$member)
            ->get();
            return response()->json([
                'pur' => $pur,
            ]);
    }


    public function purchaseAccount(Request $request){
        $validated = $request->validate([
            'voucher_no' => 'required|unique:pur_accounts|max:255',
            'sno' => 'required',
            'subtotal' => 'required',
            'discount' => 'required',
            'oldamount' => 'required',
            'total' => 'required',
            'paid' => 'required',
            'due' => 'required',
            'rdio' => 'required',
        ]);
    
        $cash=new Cash();
        $trans=new Transbank();
        $bkas=new bkash();
        $data=array();
        $supplier=array();
        $data['subtotal']=$request->subtotal;
        $data['voucher_no']=$request->voucher_no;
        $data['sup_id']=$request->sno;
        $data['discount']=$request->discount;
        // $data['']=$request->oldamount;
        $data['total']=$request->total;
        $data['paid']=$request->paid;
        $data['due']=$request->due;
        $data['event']=$request->rdio;
        $date = Carbon::now();
        $cuDate=$date->format('Y-m-d');
        $data['date']=$cuDate;
        

        $supplier['sup_id']=$request->sno;
        $supplier['voucher_id']=$request->voucher_no;
        $supplier['status']="due";
        $supplier['event']=$request->rdio;
        $supplier['due']=$request->due;
        $a=intval($request->due);

        //cash add
        if($request->rdio=="cash"){
              $cash->date=$cuDate;
                $cash->amount=$request->paid;
                $cash->status="debit";
                $cash->event="purchase";
                $cash->details=$request->voucher_no;
        }
      




        $success=DB::table('pur_accounts')->insert($data);
        if($success){
            // if($a>0){

                     DB::table('suplierdues')->insert($supplier);
            // }
            if($request->rdio=="cash"){
                $cash->date=$cuDate;
                  $cash->amount=$request->paid;
                  $cash->status="debit";
                  $cash->debit=$request->paid;
                  $cash->event="purchase";
                  $cash->details=$request->voucher_no;
                  $cash->save();
                  if($cash->save()){
                       return redirect()->back()->with('message','added successfull.');
                  }
                else{
                    return redirect()->back()->with('error','Sorry!can\'t added.');
                }
          }
          else if($request->rdio=="bank"){
            $trans->date=$cuDate;
            $trans->amount=$request->paid;
            $trans->status="debit";
            $trans->event="purchase";
            $trans->debit=$request->paid;
            $trans->details=$request->voucher_no;
            $trans->bank=$request->bacc;
            $trans->ac_num=$request->acc_num;
            $trans->save();
            if($trans->save()){
                return redirect()->back()->with('message','added successfull.');
            }
        else{
            return redirect()->back()->with('error','Sorry!can\'t added.');
        }
     }
    else if($request->rdio=="bkash"){
        $bkas->date=$cuDate;
        $bkas->amount=$request->paid;
        $bkas->status="debit";
        $bkas->event="purchase";
        $bkas->debit=$request->paid;
        $bkas->details=$request->voucher_no;
        $bkas->bkash_ac=$request->acc_name;
        $bkas->bkash_num=$request->acc_num;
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

    public function managePurchase(){
        // $purchbill=DB::table('pur_accounts')
        //     ->join('suppliers','pur_accounts.sup_id','suppliers.id')
        //     ->select('pur_accounts.*','suppliers.sup_name')
        //     ->orderBy('id','DESC'),compact('purchbill')
        //     ->get();
        return view('purchase.manage_purchase');
    }

    public function purchaseDue(){
        $bank=DB::table('banks')->get();
        $pdue=DB::table('suplierdues')
            ->join('suppliers','suppliers.id','suplierdues.sup_id')
            ->select('suppliers.sup_name','suplierdues.*')
            ->get();
        $supp=DB::table('suppliers')->select('id','sup_name')->get();
        $bank=Bank::all();
        $mobile=Mobile::all();
        $invoice=$this->cusDueinvoiceNumber();
       return view('purchase.purchase_due',compact('invoice','pdue','supp','bank','bank','mobile'));
    }

    public function duesupplier(Request $request){
        $pur=DB::table('suplierdues')
        ->join('suppliers','suppliers.id','suplierdues.sup_id')
        ->select('suppliers.sup_name','suplierdues.*')
        ->where('sup_id',$request->id)
        ->get();

        // $dueam=DB::table('suplierdues')->where('sup_id',$request->id)->sum('suplierdues.due');
        //  $paidam= DB::table('suplierdues')->where('sup_id',$request->id)->sum('suplierdues.paid');
        $ff = DB::table('suplierdues')->latest()->select('due')->where('sup_id',$request->id)->first();
         $last=$ff;
  
        return response()->json([
            'pur' => $pur,
             'last' =>$last,
        ]);
    }

    public function insertSupDue(Request $request){
        $cash=new Cash();
        $trans=new Transbank();
        $bkas=new bkash();
        $cuDate=Carbon::createFromFormat('d-m-Y',  $request->date)->format('Y-m-d');
        $validated = $request->validate([
            'sup_id' => 'required',
            'bill_no' => 'required',
            'olddue' => 'required',
            'paid' => 'required',
            'due' => 'required',
            'payment' => 'required',
        ]);
       $data=array();
       $data['sup_id']=$request->sup_id;
       $data['voucher_id']=$request->bill_no;
       $data['status']='paid';
       $data['invoice']=$request->bill_no;
       $data['date']=$cuDate;
       $data['event']=$request->payment;
       $data['paid']=$request->paid;
       $data['due']=$request->due;
       $success= DB::table('suplierdues')->insert($data);
        if($success){   
            if($request->payment=="cash"){
                $cash->date=$cuDate;
                  $cash->amount=$request->paid;
                  $cash->status="debit";
                  $cash->debit=$request->paid;
                  $cash->event="purchase";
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
            $trans->status="debit";
            $trans->event="purchase";
            $trans->debit=$request->paid;
            $trans->details=$request->bill_no."/due";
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
        $bkas->amount=$request->paid;
        $bkas->status="debit";
        $bkas->event="purchase";
        $bkas->debit=$request->paid;
        $bkas->details=$request->bill_no."/due";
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
  
    }

    public function getoldamount(Request $request){

        $ff = DB::table('suplierdues')->latest()->select('due')->where('sup_id',$request->id)->first();
         $getoldamount=$ff;
  
        return response()->json([
            'getoldamount' => $getoldamount,
        ]);
    }
    
    public function reportPurchase(){
        $puReport=DB::table('pureport')
        ->join('products','pureport.pid','products.id')
        ->join('catagories','products.pro_cat','catagories.id')
        ->select('catagories.*','products.pro_name','products.kg','products.liter','pureport.*')->get();
       // print_r($puReport);
        return view("purchase.purchase_report")->with('pure',$puReport);
    }
    function cusDueinvoiceNumber()
    {


        $latest = DB::table('suplierdues')->latest()->select('invoice')->first();

        if (! $latest) {
            return 'cumpur0101';
        }

        $string = preg_replace("/[^0-9\.]/", '', $latest->invoice);

        return 'cumpur' . sprintf('%04d', $string+1);
    }

    public function salesHistory(){
        
    }
    public function getData(Request $request)
    {
        if ($request->ajax()) {
            // if(!empty($request->from_date))
            // {
            //     $data = DB::table('bkashes')
            //     ->join('mobiles','mobiles.id','bkashes.bkash_ac')
            //     ->select('bkashes.date','mobiles.ac_name','mobiles.number','bkashes.event','bkashes.debit','bkashes.credit')
            //     ->where('bkashes.date', '>=', $request->from_date)
            //     ->where('bkashes.date', '<=', $request->to_date)
            // //    ->whereBetween('bkashes.date', [$request->from_date, $request->to_date])
            //    ->get();
            // }
            // else
            // {
                $data =DB::table('pur_accounts')
                    ->join('suppliers','pur_accounts.sup_id','suppliers.id')
                    ->select('pur_accounts.date','voucher_no','chalan','event','subtotal','discount','total','paid','due','suppliers.sup_name')
                    ->orderBy('pur_accounts.id','DESC')
                    ->get();
            //}
         
            return Datatables::of($data)
            ->addIndexColumn()
            ->editColumn('date', function ($inquiry) {
              
                return  Carbon::parse($inquiry->date  )->format('d-m-Y');
            })
         ->addColumn('action', function($data){
                        $button = '<button type="button" data-toggle="modal" data-target="#modaldemo3" onclick="viewpurchase('.$data->voucher_no.')" name="edit" id="'.$data->voucher_no.'" class="edit btn btn-primary btn-sm">view</button>';
                        $button .= '&nbsp;&nbsp;&nbsp;<button type="button" name="edit"  id="'.$data->voucher_no.'//'.$data->event.'//'.$data->sup_name.'" class="delete btn btn-danger btn-sm">Delete</button>';
                        return $button;
                    })
            ->rawColumns(['action'])
            ->make(true);
        }
    }
}
