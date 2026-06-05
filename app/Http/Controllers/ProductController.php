<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;
class ProductController extends Controller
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

    public function index()
        {
            $pro=DB::table('products')
                ->join('catagories','catagories.id','pro_cat')
                ->select('products.*','catagories.*')
                ->get();
            $cat=DB::table('catagories')->get();
        return view("product.product",compact('pro','cat'));
        }

    public function addpro(Request $request){
        $validated = $request->validate([
            'pro_name' => 'required',
            'cat_id' => 'required',
            'qty' => 'required',
            'scale' => 'required',
        
        ]);
        $data=array();
        $data['pro_name']=$request->pro_name;
        $data['pro_cat']=$request->cat_id;
        $data['details']="";
        if($request->scale=='liter'){
            $data['liter']=$request->qty;
        }else{
            $data['liter']=$request->qty;
        }
        $success=DB::table('products')->insert($data);
        if($success){
            // return redirect()->back()->with('info','Data added Successfully');
            return redirect()->back()->with('message','added sucessful.');
        }else{
            return redirect()->back()->with('error','added sucessfull.');
        }
    }



    // function fetch(Request $request)
    // {
    //  if($request->get('query'))
    //  {
    //     $query = $request->get('query');
    //     $data = DB::table('products')
    //       ->where('pro_name', 'LIKE', "%{$query}%")
    //       ->get();
    //     $output = '<ul class="dropdown-menu" style="display:block; position:relative">';
    //     foreach($data as $row)
    //     {
    //      $output .= '
    //      <li class="border border-primary"><a href="#">'.$row->pro_name.'</a></li>
    //      ';
    //     }
    //     $output .= '</ul>';
    //     echo $output;
    //  }
    // }

    public function catagory(){
        $cat=DB::table('catagories')->get();
        return view('product.catagories',compact('cat'));
        
    }

    public function addCat(Request $request){
        $data=array();
        $data['cat_name']=$request->cat_name;
        $success=DB::table('catagories')->insert($data);
        if($success){
         return redirect()->back()->with('message','Data added Successfully');
            //return redirect()->back()->with('message','কক্ষ সফলভাবে যুক্ত হয়েছে।.');
        }else{
            return redirect()->back()->with('error','failed added !.');
        }
    }

    public function catdelete($id){
        $success=DB::table('catagories')->where('id',$id)->delete();
        if($success){
         return redirect()->back()->with('message','Delete Successfully');
            //return redirect()->back()->with('message','কক্ষ সফলভাবে যুক্ত হয়েছে।.');
        }else{
            return redirect()->back()->with('error','failed delete !.');
        }
    }



}
