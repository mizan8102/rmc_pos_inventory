@extends('layouts.app')
@section('content')
<div class="sl-mainpanel">

  {{-- Page Header --}}
  <div class="rmc-page-header">
    <div>
      <h4 class="rmc-page-title"><i class="fa fa-money"></i> Employee Salary</h4>
      <div class="rmc-breadcrumb">
        <a href="{{ route('home') }}">Home</a>
        <span class="sep">/</span>
        <span class="active">Employee Salary</span>
      </div>
    </div>
  </div>

  {{-- Form Card --}}
  <div class="card mb-4">
    <div class="card-header">
      <h6><i class="fa fa-plus-circle"></i> Add Employee Salary</h6>
    </div>
    <div class="card-body">
      <form action="{{ url('/add_emsalary') }}" method="post">
        @csrf
        <div class="form-layout">
          <div class="row mg-b-25">
            <div class="col-lg-3">
              <label class="form-control-label">Salary Invoice: <span class="tx-danger">*</span></label>
              <input class="form-control" readonly type="text" value="{{ $invoice }}" required name="invoice" id="s_invoice" placeholder="">
            </div>
            <div class="col-lg-3">
              <label class="form-control-label">Date: <span class="tx-danger">*</span></label>
              <input class="form-control" type="text" required name="date" id="tbDate" value="{{ date("d-m-Y") }}" placeholder="date">
              <input class="form-control" type="hidden" readonly required name="employee_id" id="employee_id">
            </div>
            <div class="col-lg-3">
              <label class="form-control-label">Employee: <span class="tx-danger">*</span></label>
              <select class="form-control" id="empss" data-placeholder="Choose employee">
                <option label="Choose one"></option>
                @foreach ($employee as $row)
                  <option value="{{ $row->id.'\\'.$row->designation.'\\'.$row->salary }}">{{ $row->name.'--'.$row->phone }}</option>
                @endforeach
              </select>
            </div>
            <div class="col-lg-3">
              <label class="form-control-label">Designation:</label>
              <input type="text" name="position" id="position" class="form-control" readonly placeholder="position">
            </div>
          </div><!-- row -->

          <div class="row mg-b-25">
            <div class="col-lg-3">
              <label class="form-control-label">Category: <span class="tx-danger">*</span></label>
              <select name="catagory" id="catagory" class="form-control">
                <option value="">choose one..</option>
                <option value="salary+Commision+expense">salary+Commision+expense</option>
                <option value="salary">salary</option>
                <option value="salesCommision">Sales Commision</option>
                <option value="bonus">Bonus</option>
                <option value="workingExpense">Working Expense</option>
              </select>
            </div>
            <div class="col-lg-3">
              <label class="form-control-label">Salary: <span class="tx-danger">*</span></label>
              <input class="form-control" type="number" id="salary" name="salary" required placeholder="Enter salary">
            </div>
            <div class="col-lg-3">
              <label class="form-control-label">Choose payment method: <span class="tx-danger">*</span></label>
              <select name="payment" id="payment" class="form-control">
                <option value="cash">Cash</option>
                <option value="bank">Bank</option>
                <option value="bkash">Mobile Banking</option>
              </select>
            </div>
            <div class="col-lg-3">
              <label class="form-control-label">Mobile/Bank Type</label>
              <input class="form-control" type="hidden" name="bacc" id="bacc">
              <select class="form-control" name="acc" id="acc" data-placeholder="Choose one..">
                <option value="">choose one..</option>
              </select>
              <input type="text" id="transno" name="cheque" class="form-control" placeholder="cheque no/reff id">
            </div>
            <div class="col-lg-6">
              <label class="form-control-label">Description</label>
              <textarea id="details" name="details" rows="4" cols="50" class="form-control"></textarea>
            </div>
          </div><!-- row -->

          <div class="form-layout-footer">
            <button class="btn btn-primary mg-r-5">Submit</button>
          </div><!-- form-layout-footer -->
        </div><!-- form-layout -->
      </form>
    </div>
  </div>

  {{-- Table Card --}}
  <div class="card">
    <div class="card-header">
      <h6><i class="fa fa-list"></i> Employee Salary Information</h6>
    </div>
    <div class="card-body">
      <div class="table-responsive">
        <table id="example" class="table table-bordered display">
          <thead class="bg-transparent">
            <tr>
              <th>Date</th>
              <th>Invoice</th>
              <th>Name</th>
              <th>Position</th>
              <th>Category</th>
              <th>Salary</th>
              <th>Event</th>
              <th>Des</th>
              <th>#</th>
            </tr>
          </thead>
          @php
            use Carbon\Carbon;
          @endphp
          <tbody>
            @foreach ($salary as $sl)
              <tr>
                @php
                  $ddate = Carbon::parse($sl->date)->format('d-m-Y');
                  $objectDate = (object) ['date' => $ddate];
                @endphp
                <td>{{ $ddate }}</td>
                <td>{{ $sl->invoice }}</td>
                <td>{{ $sl->name }}</td>
                <td>{{ $sl->designation }}</td>
                <td>{{ $sl->catagory }}</td>
                <td>{{ $sl->paid_salary }}</td>
                <td>{{ $sl->event }}</td>
                <td>{{ $sl->details }}</td>
                <td>
                  <a href="" class="btn btn-sm btn-info" data-bs-toggle="modal" onclick="datacheck({{ json_encode($sl) }},{{ json_encode($objectDate) }})" data-bs-target="#modaldemo3"><i class="fa fa-pencil"></i></a>
                  <a href="{{ URL::to('deleteEmpldel/'.$sl->invoice).'/'.$sl->event }}" class="btn btn-sm btn-danger" id="delete"><i class="fa fa-trash-o"></i></a>
                </td>
              </tr>
            @endforeach
          </tbody>
          <tfoot>
            <tr>
              <th></th>
              <th></th>
              <th></th>
              <th></th>
              <th>Page Total</th>
              <th></th>
              <th></th>
              <th></th>
              <th></th>
            </tr>
          </tfoot>
        </table>
      </div>
    </div>
  </div>

  {{-- Edit Modal --}}
  <div id="modaldemo3" class="modal fade">
    <div class="modal-dialog modal-lg" role="document">
      <div class="modal-content tx-size-sm">
        <div class="modal-header pd-x-20">
          <h6 class="tx-14 mg-b-0 tx-uppercase tx-inverse tx-bold">Edit Salary Information</h6>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <form action="{{ url('/editEmployeeSalary') }}" method="post">
          <div class="modal-body pd-20">
            @csrf
            <div class="form-layout">
              <div class="row mg-b-25">
                <div class="col-lg-4">
                  <label class="form-control-label">Salary Invoice:</label>
                  <input class="form-control" readonly type="text" required name="invoice" id="invoicee" placeholder="">
                </div>
                <div class="col-lg-4">
                  <label class="form-control-label">Date: <span class="tx-danger">*</span></label>
                  <input class="form-control tddcate" type="text" required name="date" id="tbDate" placeholder="date">
                  <input class="form-control" type="hidden" readonly required name="event" id="eventty">
                  <input class="form-control" type="hidden" readonly required name="emp_id" id="emp_id">
                </div>
                <div class="col-lg-4">
                  <label class="form-control-label">Name:</label>
                  <input type="text" name="emp_name" id="emp_name" class="form-control" readonly placeholder="position">
                </div>
              </div><!-- row -->
              <div class="row mg-b-25">
                <div class="col-lg-4">
                  <label class="form-control-label">Category:</label>
                  <select name="catagory" id="catagory" class="form-control">
                    <option value="">choose one..</option>
                    <option value="salary">salary</option>
                    <option value="salesCommision">Sales Commision</option>
                    <option value="bonus">Bonus</option>
                    <option value="workingExpense">Working Expense</option>
                  </select>
                </div>
                <div class="col-lg-4">
                  <label class="form-control-label">Salary:</label>
                  <input class="form-control" type="number" id="sssalary" name="salary" required placeholder="Enter salary">
                </div>
                <div class="col-lg-4">
                  <label class="form-control-label">Description</label>
                  <input type="text" id="detailssfd" name="details" class="form-control"/>
                </div>
              </div><!-- row -->
            </div><!-- form-layout -->
          </div><!-- modal-body -->
          <div class="modal-footer">
            <button type="submit" class="btn btn-info pd-x-20">Save changes</button>
            <button type="button" class="btn btn-secondary pd-x-20" data-bs-dismiss="modal">Close</button>
          </div>
        </form>
      </div>
    </div><!-- modal-dialog -->
  </div><!-- modal -->

</div>
@endsection
@push('script')
<script>

function datacheck(mm, dateF) {
  $("#invoicee").val(mm.invoice);
  $(".tddcate").val(dateF.date);
  $("#emp_name").val(mm.name);
  $("#sssalary").val(mm.paid_salary);
  $("#detailssfd").val(mm.details);
  $("#eventty").val(mm.event);
  $("#emp_id").val(mm.employee_id);
  $("#catagory option[value='"+mm.catagory+"']").attr("selected", "selected");
}

$('#example').DataTable({
  dom: 'Bfrtip',
  buttons: [
    'copy', 'csv', 'excel', 'pdf',
    {
      extend: 'print', footer: true,
      exportOptions: { columns: [0, 1, 2, 3, 4, 5, 6, 7] },
      message: "<center><h1>Invoice History</h1></center><br>" + new Date(),
      customize: function(win) { $(win.document.body).css('font-size', '10pt').prepend('<img src="{{ asset('assets/img/logo3.png') }}" style="position:absolute; opacity: 0.2;  top:0; left:0;" />'); $(win.document.body).find('table').addClass('compact').css('font-size', 'inherit'); }
    }
  ],
  "footerCallback": function(row, data, start, end, display) {
    var api = this.api(), data;
    var intVal = function(i) {
      return typeof i === 'string' ? i.replace(/[\$,]/g, '') * 1 : typeof i === 'number' ? i : 0;
    };
    total = api.column(5).data().reduce(function(a, b) { return intVal(a) + intVal(b); }, 0);
    pageTotal = api.column(5, { page: 'current' }).data().reduce(function(a, b) { return intVal(a) + intVal(b); }, 0);
    $(api.column(5).footer()).html('$' + pageTotal + ' total' + '= $' + total);
  }
});

$('#empss').on('change', function() {
  var res = this.value.split("\\");
  document.getElementById("position").value = res[1];
  document.getElementById("salary").value = res[2];
  document.getElementById("employee_id").value = res[0];
});

$('input[id$=tbDate]').datepicker({ dateFormat: 'dd-mm-yy' });

$("#acc").prop("disabled", true);
$("#transno").hide();

$('#payment').on('change', function() {
  var res = this.value;
  if (res == 'cash') {
    $("#transno").hide();
    $('#acc').html(" ");
    $("#acc").append('<option label="choose one..">Choose one..</option>');
    $("#acc").prop("disabled", true);
  }
  if (res == 'bkash') {
    $("#acc").prop("disabled", false);
    $('#acc').html(" ");
    $("#transno").show();
    $("#acc").append('<option label="choose one..">Choose one..</option>');
    @foreach ($mobile as $rr)
      $("#acc").append('<option value="{{ $rr->id }}">{{ $rr->ac_name."  __ A/C -".$rr->number }}</option>');
    @endforeach
  }
  if (res == 'bank') {
    $("#acc").prop("disabled", false);
    $('#acc').html(" ");
    $("#transno").show();
    $("#acc").append('<option label="choose one..">Choose one..</option>');
    @foreach ($bank as $rr)
      $("#acc").append('<option value="{{ $rr->id }}">{{ $rr->bank_name."  __ A/C -".$rr->ac_number }}</option>');
    @endforeach
  }
});

</script>
@endpush
