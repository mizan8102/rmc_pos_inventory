<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Models\Cash;
use App\Models\Transbank;
use App\Models\bkash;
use DB;
use Illuminate\Support\Str;
use Illuminate\Support\Arr;
class EmployeeController extends Controller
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


            $latest = DB::table('employees')->latest()->select('eid')->orderBy('id','Desc')->first();

            if (! $latest) {
                return 'cumemp0001';
            }
    
            $string = preg_replace("/[^0-9\.]/", '', $latest->eid);
    
            return 'cumemp' . sprintf('%04d', $string+1);
        }
    public function index(){
        $employee=DB::table('employees')->get();
        $invoicee=$this->invoiceNumber();
          return view('employee.employee',compact('employee','invoicee'));
    }

    public function addEmployee(Request $request){
         
        $validated = $request->validate([
            'name' => 'required',
            'phone' => 'required',
            'position' => 'required',
            'address' => 'required',
            'salary' => 'required',
            'zone' => 'required',

            'permanent' => 'required',
            'description' => 'required',
            'nid' => 'required',
            'email' => 'required',
            
         
        ]);



        $data=array();
      
        $data['name']=$request->name;
        $data['phone']=$request->phone;
        $data['address'] =$request->address;
        $data['designation']=$request->position;
        $data['salary']=$request->salary;
        $data['joining']=Carbon::now()->format('Y-m-d');
        $data['zone']=$request->zone;
            $data['eid']=$request->eid;
   
        $data['permanent']=$request->permanent;
        $data['description']=$request->description;
        $data['nid']=$request->nid;
        $data['email']=$request->email;
        
        $image=$request->image;
        $document=$request->document;


        if($image){
            $image_name=Str::random(20);
            $ext=strtolower($image->getClientOriginalExtension());
            $image_ful_name=$image_name.'.'.$ext;
            $upload_path='public/employee/';
            $image_url=$upload_path.$image_ful_name;

            $success=$image->move($upload_path, $image_ful_name);
            if($success){
                $data['image']=$image_url;
                $post=DB::table('employees')->insert($data);
                if($post){
                    return redirect()->back()->with('info','Data added Successfully');
                  
                }else{
                    return redirect()->back()->with('error','data added failed.');
                }
            }
        }
    }

    public function statusUpdate(Request $request){
        $id=$request->editid;
        $m=$request->m;
        $data=array();
            $data['status']=$m;
        $ed=DB::table('employees')->where('id',$id)->update($data);
        if($ed){
                return "successful update";
        }else{
                return "failed";
        }
    }

    public function editEmployee(Request $request){
        $data=array();
      
        $data['name']=$request->name;
        $data['phone']=$request->phone;
        $data['address'] =$request->address;
        $data['designation']=$request->position;
        $data['salary']=$request->salary;
        $data['joining']=Carbon::now()->format('Y-m-d');
        $data['zone']=$request->zone;

   
        // $data['permanent']=$request->zone;
        // $data['description']="";
        // $data['nid']=$request->nid;
        // $data['email']=$request->email;
        
        // $image=$request->image;
        // $document=$request->document;


        // if($image){
        //     $image_name=str_random(20);
        //     $ext=strtolower($image->getClientOriginalExtension());
        //     $image_ful_name=$image_name.'.'.$ext;
        //     $upload_path='public/employee/';
        //     $image_url=$upload_path.$image_ful_name;

        //     $success=$image->move($upload_path, $image_ful_name);
        //     if($success){
        //         $data['image']=$image_url;
        $post=DB::table('employees')->where('id', $request->id)->update($data);
        if ($post) {
        
        
                    // return redirect()->back()->with('info','Data added Successfully');
            return redirect()->back()->with('message', 'update Successfully.');
        } else {
            return redirect()->back()->with('error', 'update failed.');
        }
    //      }
    // }

       
    }

    public function delEmployee($id){
        $data=array();
        $data['status']=0;
       $del=DB::table('employees')->where('id',$id)->update($data);
       if($del){
        // return redirect()->back()->with('info','Data added Successfully');
        return redirect()->back()->with('message','delete successfull.');
    }else{
        return redirect()->back()->with('error','কক্ষ সফলভাবে যুক্ত হয়েছে।.');
    }
    }

    function invoiceNumberr()
    {


           $latest = DB::table('expense_invoice')->latest()->select('invoice')->orderBy('invoice','Desc')->first();

            if (! $latest) {
                return 'cumexp0001';
            }
    
            $string = preg_replace("/[^0-9\.]/", '', $latest->invoice);
    
            return 'cumexp' . sprintf('%04d', $string+1);
    }


    public function salary(){
        $employee=DB::table('employees')->where('status','1')->get();
        $bank=DB::table('banks')->get();
        $mobile=DB::table('mobiles')->get();
        $salary=DB::table('employeesalarys')
        ->join('employees','employees.id','employeesalarys.employee_id')
        ->select('employeesalarys.*','employees.*')
        ->orderBy('employeesalarys.id','DESC')
        ->get();
        $invoice=$this->invoiceNumberr();
       return view('employee.employee_salary',compact('employee','salary','bank','mobile','invoice'));
    } 

    public function addsalary(Request $request){

        $cash=new Cash();
        $trans=new Transbank();
        $bkas=new bkash();
        $data=array();
        $cuDate=Carbon::createFromFormat('d-m-Y',  $request->date)->format('Y-m-d');
        $monthName = "";
        
        $data['employee_id']=$request->employee_id;
        $data['month']=$monthName;
        $data['date']=$cuDate;
        $data['paid_salary']=$request->salary;
        $data['catagory']=$request->catagory;
        $data['invoice']=$request->invoice;
        $data['event']=$request->payment;
        $data['details']=$request->details;
        

        //$empl=DB::table('employeesalarys')->where('employee_id',$request->employee_id)->where('catagory',"salary")->where('month',$monthName)->first();
    //     if ($empl == "")
    //   {
         $ar=array();
                $ar['invoice']=$request->invoice;
                try{
                      $sbb=DB::table('expense_invoice')->insert($ar);
                }catch(Exception $e) {
                     return redirect()->back()->with('erro','invoice entry duplicate');
                }
    if($sbb){
        
    
          $success=DB::table('employeesalarys')->insert($data);
        if($success){
              
             if($request->payment=="cash"){
                $cash->date=$cuDate;
                  $cash->amount=$request->salary;
                  $cash->status="debit";
                  $cash->event="employee";
                  $cash->debit=$request->salary;
                  $cash->details=$request->invoice;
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
                $trans->amount=$request->salary;
                $trans->status="debit";
                $trans->event="employee";
                $trans->debit=$request->salary;
                $trans->details=$request->invoice;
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
            $bkas->amount=$request->salary;
            $bkas->status="debit";
            $bkas->event="employee";
            $bkas->debit=$request->salary;
            $bkas->details=$request->invoice;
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
            // return redirect()->back()->with('info','Data added Successfully');
            //return redirect()->back()->with('message','কক্ষ সফলভাবে যুক্ত হয়েছে।.');
        }else{
            return redirect()->back()->with('error','Sorry!can\'t added.');
        }
      }else{
          
        return redirect()->back()->with('error','Sorry!can\'t already salary paid in this month.');
    }
        
    }
    
    // employee salary edit
    
    public function editEmployeeSalary(Request $request){
         $cash=new Cash();
        $trans=new Transbank();
        $bkas=new bkash();
        $data=array();
        $dataedit=array();
        $cuDate=Carbon::createFromFormat('d-m-Y',  $request->date)->format('Y-m-d');
        $monthName = "";
        
        $data['month']=$monthName;
        $data['date']=$cuDate;
        $data['paid_salary']=$request->salary;
        $data['catagory']=$request->catagory;
        $data['invoice']=$request->invoice;
        $data['details']=$request->details;
        $event=$request->event;
          $success=DB::table('employeesalarys')->where('employee_id',$request->emp_id)->where('invoice',$request->invoice)->update($data);
          
           if($success){
               if($event == "cash"){
                   $dataedit['date']=$cuDate;
                   $dataedit['amount']=$request->salary;
                   $dataedit['debit']=$request->salary;
                    $salaryEdit=DB::table('cashes')->where('details',$request->invoice)->where('event',"employee")->update($dataedit);
                    if($salaryEdit){
                        return redirect()->back()->with('message','edit successfull.');
                    }
               }
               // return redirect()->back()->with('message','added successfull.');
               
                else if($event=="bank"){
                    $dataedit['date']=$cuDate;
                   $dataedit['amount']=$request->salary;
                   $dataedit['debit']=$request->salary;
                    $salaryEdit=DB::table('transbanks')->where('details',$request->invoice)->where('event',"employee")->update($dataedit);
                    if($salaryEdit){
                        return redirect()->back()->with('message','edit successfull.');
                    }
                    
         }
        else if($event=="bkash"){
                    $dataedit['date']=$cuDate;
                   $dataedit['amount']=$request->salary;
                   $dataedit['debit']=$request->salary;
                    $salaryEdit=DB::table('bkashes')->where('details',$request->invoice)->where('event',"employee")->update($dataedit);
                    if($salaryEdit){
                        return redirect()->back()->with('message','edit successfull.');
                    }
                    
            }
               
           }
        else{
            return redirect()->back()->with('error','Sorry!can\'t added.');
        }
    
    }
    
    //employee delete 
    
    public function deleteEmpldel($invoice,$event){
        $de=DB::table("employeesalarys")->where('invoice',$invoice)->delete();
         if($de){
              DB::table('expense_invoice')->where('invoice',$invoice)->delete();
              
                if($event == "cash"){
                    $salaryEdit=DB::table('cashes')->where('details',$invoice)->where('event',"employee")->delete();
                    if($salaryEdit){
                        return redirect()->back()->with('message','delete successfull.');
                    }
               }
               // return redirect()->back()->with('message','added successfull.');
               
                else if($event=="bank"){
                    $salaryEdit=DB::table('transbanks')->where('details',$invoice)->where('event',"employee")->delete();
                    if($salaryEdit){
                        return redirect()->back()->with('message','delete successfull.');
                    }
                    
         }
        else if($event=="bkash"){
                    $salaryEdit=DB::table('bkashes')->where('details',$request->invoice)->where('event',"employee")->delete();
                    if($salaryEdit){
                        return redirect()->back()->with('message','delete successfull.');
                    }
                    
            }
             
                return redirect()->back()->with('message','delete successfull.');
            }
        else{
            return redirect()->back()->with('error','Sorry!can\'t delete.');
        }
        
    }


}
