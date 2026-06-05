<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return Redirect()->route('login');
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');



            //stock 
            Route::get('/stock', [App\Http\Controllers\StockController::class, 'stock'])->name("stock");
            Route::get('/dipostock', [App\Http\Controllers\StockController::class, 'dipostock'])->name("dipostock");
            Route::get('/stockmanaging', [App\Http\Controllers\StockController::class, 'stockmanaging'])->name("stockmanaging");
            Route::post('/insertwarningstock', [App\Http\Controllers\StockController::class, 'insertwarningstock']);
            Route::get('/managewarning', [App\Http\Controllers\StockController::class, 'managewarning'])->name("managewarning");
            Route::post('tabledit/action', [App\Http\Controllers\StockController::class, 'action'])->name('tabledit.action');
            Route::get('/fetchstock', [App\Http\Controllers\StockController::class, 'fetchstock']);
            Route::get('/warningdata', [App\Http\Controllers\StockController::class, 'warningdata']);
            
            
            
            //
             //customer 
            Route::get('/customer', [App\Http\Controllers\CustomerController::class, 'index'])->name("customer");
            Route::post('/customeradd', [App\Http\Controllers\CustomerController::class, 'insertcustomer']);
            Route::post('/editcustomer', [App\Http\Controllers\CustomerController::class, 'editData']);



 // product sales
            Route::get('/salesproduct', [App\Http\Controllers\SalesController::class, 'index'])->name("product.sales");
            Route::get('/showproduct', [App\Http\Controllers\SalesController::class, 'showproduct']);
            Route::get('/productinfo', [App\Http\Controllers\SalesController::class, 'productinfo']);
            Route::post('/sales_add', [App\Http\Controllers\SalesController::class, 'addsales']);
            Route::get('/viewbillpro', [App\Http\Controllers\SalesController::class, 'viewbillpro']);
            Route::get('/deletepro', [App\Http\Controllers\SalesController::class, 'deletepro']);
            Route::get('/deletesalesbill', [App\Http\Controllers\SalesController::class, 'deletesalesbill']);

            
            Route::post('/add_sales', [App\Http\Controllers\SalesController::class, 'addAccount']);
            Route::get('/printinvoice', [App\Http\Controllers\SalesController::class, 'printInvoice']);
            Route::get('/salesHistory', [App\Http\Controllers\SalesController::class, 'salesHistory'])->name("sales.history");
            Route::get('/historysales', [App\Http\Controllers\SalesController::class, 'viewSales']);
            Route::get('/print/{invoice}', [App\Http\Controllers\SalesController::class, 'print']);
            Route::patch('/preferences/{id}',[
                'as' => 'user.preferences.update',
                'uses' => 'UserController@update'
            ]);
            Route::get('/salesDue', [App\Http\Controllers\SalesController::class, 'salesDue'])->name("sales.due");
            Route::get('/duesales', [App\Http\Controllers\SalesController::class, 'duesales']);
            Route::post('/add_sales_due', [App\Http\Controllers\SalesController::class, 'cusdue']);
            Route::get('/salesamountdue', [App\Http\Controllers\SalesController::class, 'salesamountdue']);
            Route::get('/salesReport', [App\Http\Controllers\SalesController::class, 'salesreport'])->name("sales.report");

            Route::get('/salesReport', [App\Http\Controllers\SalesController::class, 'salesreport'])->name("sales.report");
            Route::get('/catagoryfetch', [App\Http\Controllers\SalesController::class, 'catagoryfetch']);
            Route::get('saleshistorshow',  [App\Http\Controllers\SalesController::class, 'getData'])->name('saleshistorshow');
            
           
           
             //Expense Report
            Route::get('/expenseItem', [App\Http\Controllers\ExpenseController::class, 'item'])->name("expense.item");
            // Route::get('/expenseAdd', [App\Http\Controllers\ExpenseController::class, 'add'])->name("expense.add");
            Route::get('/expenseManage', [App\Http\Controllers\ExpenseController::class, 'manage'])->name("expense.manage");
            // Route::get('/expenseStatement', [App\Http\Controllers\ExpenseController::class, 'statement'])->name("expense.statement");
            Route::post('/addItem', [App\Http\Controllers\ExpenseController::class, 'addItem']);
            Route::get('/deleteItem/{id}', [App\Http\Controllers\ExpenseController::class, 'deleteItem']);
            Route::post('/addexpense', [App\Http\Controllers\ExpenseController::class, 'addexpense']);
            Route::post('/editExpense', [App\Http\Controllers\ExpenseController::class, 'editExpense']);
            
            
            
             //Refference or engineer 
            Route::get('/newreffer', [App\Http\Controllers\RefferenceController::class, 'index'])->name("new.reffer");
            Route::post('/newreffadd', [App\Http\Controllers\RefferenceController::class, 'newreffadd']);
            Route::get('/deleteref/{id}', [App\Http\Controllers\RefferenceController::class, 'deletereff']);
            Route::post('/editref', [App\Http\Controllers\RefferenceController::class, 'editref']);
            Route::get('/comission', [App\Http\Controllers\RefferenceController::class, 'comission'])->name("comission");
            Route::post('/commisionadd', [App\Http\Controllers\RefferenceController::class, 'commisionadd']);
             Route::post('/editcomission', [App\Http\Controllers\RefferenceController::class, 'editcomission']);
            
            // Employee salary
             Route::get('/employee_salary', [App\Http\Controllers\EmployeeController::class, 'salary'])->name('employee_salary');
             Route::post('/add_emsalary', [App\Http\Controllers\EmployeeController::class, 'addsalary']);
             Route::post('/editEmployeeSalary',[App\Http\Controllers\EmployeeController::class, 'editEmployeeSalary']);
             Route::get('/deleteEmpldel/{invoice}/{event}', [App\Http\Controllers\EmployeeController::class, 'deleteEmpldel']);
             
//---------------------------------only access admin-------------------------------------------------------------------//

Route::group(['middleware' =>['admin' ,'auth'] ], function(){
            // Employee route
            Route::get('/employeere', [App\Http\Controllers\EmployeeController::class, 'index'])->name('employee');
            Route::post('/add_employee', [App\Http\Controllers\EmployeeController::class, 'addEmployee']);
            Route::get('delete_employee/{id}', [App\Http\Controllers\EmployeeController::class, 'delEmployee']);
           
            Route::post('/editEmployee', [App\Http\Controllers\EmployeeController::class, 'editEmployee']);
            
            Route::get('/salestarget', [App\Http\Controllers\SalestargetController::class, 'index'])->name('employee.target');
            Route::post('/inserttargetsales', [App\Http\Controllers\SalestargetController::class, 'store']);
            Route::post('/updateEmployeestatus', [App\Http\Controllers\EmployeeController::class, 'statusUpdate']);
            Route::get('/datashowtarget', [App\Http\Controllers\SalestargetController::class, 'getData'])->name('datashowtarget');
           
            //Product controller
            Route::get('/product', [App\Http\Controllers\ProductController::class, 'index'])->name("product");
            Route::post('/productadd', [App\Http\Controllers\ProductController::class, 'addpro']);
            Route::get('/catagory', [App\Http\Controllers\ProductController::class, 'catagory'])->name("catagory");
            Route::post('/catagoriesadd', [App\Http\Controllers\ProductController::class, 'addCat']);
            Route::get('/catdelete/{id}', [App\Http\Controllers\ProductController::class, 'catdelete']);

            Route::post('/autocomplete/fetch', [App\Http\Controllers\ProductController::class, 'fetch'])->name('autocomplete.fetch');
            
            //Supplier Information
            Route::get('/supplier', [App\Http\Controllers\SupplierController::class, 'index'])->name("supplierinfo");
            Route::post('/add_supplier', [App\Http\Controllers\SupplierController::class, 'addsup']);

            // purchase  route
            Route::get('/purchase', [App\Http\Controllers\PurchaseController::class, 'index'])->name("purchase.add");
            Route::post('/purchase_add', [App\Http\Controllers\PurchaseController::class, 'addpur']);
            Route::get('/purch', [App\Http\Controllers\PurchaseController::class, 'viewPurchase']);

            Route::post('/purchase_account', [App\Http\Controllers\PurchaseController::class, 'purchaseAccount']);
            Route::get('/managepurcahse', [App\Http\Controllers\PurchaseController::class, 'managePurchase'])->name("manage.purchase");
            Route::get('/purchaseDue', [App\Http\Controllers\PurchaseController::class, 'purchaseDue'])->name("purchase.due");
            Route::get('/duepurch', [App\Http\Controllers\PurchaseController::class, 'duesupplier']);
            Route::post('/add_supplier_due', [App\Http\Controllers\PurchaseController::class, 'insertSupDue']);
            Route::get('/getoldamount', [App\Http\Controllers\PurchaseController::class, 'getoldamount']);
            Route::get('/purchasereport', [App\Http\Controllers\PurchaseController::class, 'reportPurchase'])->name("purchase.report");

            Route::post('/purchaseInfoadd', [App\Http\Controllers\PurchaseDemoController::class, 'purchaseInfoadd']);
            Route::get('/purchasehistory', [App\Http\Controllers\PurchaseController::class, 'getData'])->name("purchasehistory");
            Route::get('/deletepurchasebill', [App\Http\Controllers\PurchaseDemoController::class, 'deletepurchasebill']);
            
           

           
            // Return purchase
         
            Route::get('/purchaseReturn', [App\Http\Controllers\ReturnController::class, 'purchaseReturn'])->name("return.purchase");
            Route::get('/billfetch', [App\Http\Controllers\ReturnController::class, 'billfetch']);
            Route::get('/billdata', [App\Http\Controllers\ReturnController::class, 'billdata']);
            Route::get('/returnbilladd', [App\Http\Controllers\ReturnController::class, 'returnbilladd']);
            
            //Return sales
            Route::get('/salesReturn', [App\Http\Controllers\SalesReturnController::class, 'index'])->name("return.sales");
            Route::get('/salesbillfetch', [App\Http\Controllers\SalesReturnController::class, 'salesbillfetch']);
            Route::get('/salesbilldata', [App\Http\Controllers\SalesReturnController::class, 'salesbilldata']);
            Route::get('/returnsalesbilladd', [App\Http\Controllers\SalesReturnController::class, 'returnsalesbilladd']);
            
          
            //cash route
            Route::get('/handcash', [App\Http\Controllers\CashController::class, 'index'])->name("handcash");
            Route::get('/invest', [App\Http\Controllers\CashController::class, 'invest'])->name("invest");
            Route::post('/investadd', [App\Http\Controllers\CashController::class, 'investadd']);
            Route::get('cashpaydatashow',  [App\Http\Controllers\CashController::class, 'getData'])->name('cashpaydatashow');
            
            //Bank route 
            Route::get('/newbank', [App\Http\Controllers\BankController::class, 'newBank'])->name("add.bank");
            Route::post('/newbankadd', [App\Http\Controllers\BankController::class, 'newbankadd']);
            Route::get('/deleteBank/{id}', [App\Http\Controllers\BankController::class, 'deleteBank']);
            Route::post('/editbank', [App\Http\Controllers\BankController::class, 'editbank']);
            
            Route::post('/mobilebankadd', [App\Http\Controllers\BankController::class, 'mobilebankadd']);
            Route::get('/mobilebank', [App\Http\Controllers\BankController::class, 'mobile'])->name("mobile.bank");
            Route::post('/editmobilebank', [App\Http\Controllers\BankController::class, 'editmobilebank']);
            Route::get('/deleteMobile/{id}', [App\Http\Controllers\BankController::class, 'deleteMobile']);
            
            Route::get('/bankpaydatashow', [App\Http\Controllers\TransbankController::class, 'getData'])->name("bankpaydatashow");
            
            //TransBank
            Route::get('/bankpay', [App\Http\Controllers\TransbankController::class, 'bankpay'])->name("bankpay");
            
            //bkash
            Route::get('/bkashpay', [App\Http\Controllers\BkashController::class, 'index'])->name("bkashpay");
            
            Route::get('bkashpaydatashow',  [App\Http\Controllers\BkashController::class, 'getData'])->name('bkashpaydatashow');

            //Account Manage
            Route::get('/cashbook', [App\Http\Controllers\AccountController::class, 'index'])->name("account.report");
            Route::get('/incomesheet', [App\Http\Controllers\AccountController::class, 'incomesheet'])->name("incomesheet");
            Route::get('/balancesheet', [App\Http\Controllers\AccountController::class, 'balancesheet'])->name("balancesheet");
            Route::get('/fetchincome', [App\Http\Controllers\AccountController::class, 'fetchincome']);
            Route::get('/balancedata', [App\Http\Controllers\AccountController::class, 'balancedata']);


            Route::get('/fetchincomemonth', [App\Http\Controllers\AccountController::class, 'fetchincomemonth']);
            
              Route::get('/exchange', [App\Http\Controllers\CashController::class, 'exchange'])->name("exchange");
               Route::post('/exchange_add', [App\Http\Controllers\AccountController::class, 'addExchange']);
          
           
            
            //dipo route
            Route::get('/dipo', [App\Http\Controllers\DipoController::class, 'index'])->name("dipo");
            Route::post('/dipoadd', [App\Http\Controllers\DipoController::class, 'dipoadd']);
            Route::get('/deletedipo/{id}', [App\Http\Controllers\DipoController::class, 'deletedipo']);
            Route::post('/editdipo', [App\Http\Controllers\DipoController::class, 'editdipo']);


            //sales target

            Route::get('/addtarget', [App\Http\Controllers\EmployeeTargetController::class, 'index'])->name("addtarget");
            Route::get('/targetreport', [App\Http\Controllers\EmployeeTargetController::class, 'targetreport'])->name("targetreport");
            Route::post('/inserttarget', [App\Http\Controllers\EmployeeTargetController::class, 'inserttarget']);
            
            
 });
//---------------------------------only access admin-------------------------------------------------------------------//


   