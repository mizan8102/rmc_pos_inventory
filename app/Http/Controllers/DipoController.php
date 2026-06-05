<?php

namespace App\Http\Controllers;
use App\Models\Dipo;
use Illuminate\Http\Request;

class DipoController extends Controller
{
    //
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(){
       $dipo=Dipo::all();
       return view('dipo.dip',compact('dipo'));
    }


    public function dipoadd(Request $request){
      $dipo=new Dipo();
      $dipo->dipo_name=$request->diponame;
      $dipo->location=$request->location;
      $dipo->save();
      if($dipo->save()){
        return redirect()->back()->with('message', 'added successfull.');
    } else {
        return redirect()->back()->with('error', 'Sorry!can\'t added.');
    }
    }
    public function deletedipo($id){
        $dipo=Dipo::findorfail($id);
        $bb=$dipo->delete();
        if($bb){
         return redirect()->back()->with('message','delete successfull.');
     }
   else{
       return redirect()->back()->with('error','Sorry!can\'t delete.');
     }
    }

    public function editdipo(Request $request){
        $dipo=Dipo::find($request->id);
        $dipo->dipo_name=$request->diponame;
        $dipo->location=$request->location;
        $dipo->save();
        if($dipo->save()){
          return redirect()->back()->with('message', 'update successfull.');
      } else {
          return redirect()->back()->with('error', 'Sorry!can\'t update.');
      }
    }


}
