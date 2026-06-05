<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;
use DataTables;
class SalestargetController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
        $employee=DB::table('employees')->select('id','name')->get();
        return view('employee.empTarget',compact('employee'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
      $data=array();
      $data['emp_id']=$request->name;
      $data['month']=$request->month;
      $data['wprice']=$request->wprice;
      $data['wtotal']=$request->wtotalamount;
      $data['wqty']=$request->wqty;
      $data['rprice']=$request->rprice;
      $data['rtotal']=$request->rtotalamount;
      $data['rqty']=$request->rqty;
      $success=DB::table('emptargets')->insert($data);
      if($success){
              return response()->json(['success' => 'added successfull']);
          }else{
              return response()->json(['error' => 'added failed']);
          }
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }

    public function getData(Request $request)
    {   
        if ($request->ajax()) {
         
            if(!empty($request->from_date))
            {
                $data=DB::table('emptargetshow')
                ->select('emp_id','month','wqty','rqty','totalqty','totalamount','squant','stotalamount')
                ->where('emp_Id',$request->emp_id)
                ->where('month', '>=', $request->from_date)
                ->where('month', '<=', $request->to_date)
            //    ->whereBetween('bkashes.date', [$request->from_date, $request->to_date])
               ->get();
            }
            else
            {
                $data = DB::table('emptargetshow')
                ->select('emp_id','month','wqty','rqty','totalqty','totalamount','squant','stotalamount')
                ->get();
            }
            return Datatables::of($data)
                ->addIndexColumn()
               
                ->make(true);
        }
    }
}
