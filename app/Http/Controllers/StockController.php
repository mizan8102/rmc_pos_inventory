<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;
use App\Models\Warnigngstock;
class StockController extends Controller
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


    public function stock(){
        $stock=DB::table('stock')
        ->join('products','products.id','stock.pid')
        ->select('products.pro_name','products.kg','products.liter','stock.*')->orderBy('stock.stock',"ASC")
        ->get();
      
        return view("stock.stock",compact('stock'));
    }

    public function dipostock(){
        $dipo=DB::table('dipostock')
        ->join('dipos','dipos.id','dipo')
        ->join('products','products.id','dipostock.pid')
        ->select('products.pro_name','products.kg','products.liter','dipos.dipo_name','dipostock.*')
        ->get();
        return view('stock.dipostock',compact('dipo'));
        
    }

    public function stockmanaging(){
        $product=DB::table('products')->get();
        return view("stock.stockmanaging",compact('product'));
    }

    public function insertwarningstock(Request $request){
                if (count($request->pro_id) > 0) {
                    foreach ($request->pro_id as $item=>$v) {
        
                        $data2=array(
                      
                        'pid'=>$request->pro_id[$item],
                       
                        'stock'=>$request->qty[$item],
                    );
            
                    Warnigngstock::insert($data2);
                    }
                    return redirect()->back()->with('message','Added successfull.');
        
                }
    }

    public function managewarning(){
        $data=DB::table('warnigngstocks')
        ->join('products','warnigngstocks.pid','products.id')
        ->get();
        return view('stock.warningmanage',compact('data'));
    }

    function action(Request $request)
    {
    	if($request->ajax())
    	{
    		if($request->action == 'edit')
    		{
    			$data = array(
    				'stock'		=>	$request->stock,
    			
    			);
    			DB::table('warnigngstocks')
    				->where('pid', $request->id)
    				->update($data);
    		}
    		if($request->action == 'delete')
    		{
    			DB::table('warnigngstocks')
    				->where('pid', $request->id)
    				->delete();
    		}
    		return response()->json($request);
    	}
    }

    public function fetchstock(){


        // $ws=DB::table('warningstockrecord')
        // ->join('products','products.id','pid')->get();
        $wstock=DB::table('wstock')->orderBy('id', 'DESC')->first();
        $hh=$wstock->target;
        $ws=DB::table('stock')
        ->join('products','products.id','stock.pid')
        ->select('pro_name','stock.*')
        ->where('stock','<',$wstock->target)
        ->get();
        return response()->json([
            'ws' => $ws,
            'wsstock' => $hh,
        ]);
    }

    public function warningdata(Request $request){
        $data=array();
        $data['target']=$request->id;

        $success=DB::table('wstock')->insert($data);
    if($success){
            return response()->json(['success' => ' successfull']);
        }else{
            return response()->json(['error' => ' failed']);
        }
    }

}
