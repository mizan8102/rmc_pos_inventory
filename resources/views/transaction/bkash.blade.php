@extends('layouts.app')
@section('content')
<div class="sl-mainpanel">

  {{-- Page Header --}}
  <div class="rmc-page-header">
    <div>
      <h4 class="rmc-page-title"><i class="fa fa-exchange"></i> Mobile Banking</h4>
      <div class="rmc-breadcrumb">
        <a href="{{ route('home') }}">Home</a>
        <span class="sep">/</span>
        <span class="active">Mobile Banking Transaction</span>
      </div>
    </div>
  </div>

  {{-- Table Card --}}
  <div class="card">
    <div class="card-header">
      <h6><i class="fa fa-exchange"></i> Mobile Transaction History</h6>
    </div>
    <div class="card-body">
      <div class="row mb-3">
        <div class="col-md-4">
          <input type="text" name="from_date" id="from_date" class="form-control input-daterange" placeholder="From Date" readonly />
        </div>
        <div class="col-md-4">
          <input type="text" name="to_date" id="to_date" class="form-control input-daterange" placeholder="To Date" readonly />
        </div>
        <div class="col-md-4">
          <button type="button" name="filter" id="filter" class="btn btn-primary">Filter</button>
          <button type="button" name="refresh" id="refresh" class="btn btn-default">Refresh</button>
        </div>
      </div>
      <div class="table-responsive">
        <table id="example" class="display table-bordered data-table" style="width:100%">
          <thead>
            <tr>
              <th>#</th>
              <th>Date</th>
              <th>Account</th>
              <th>Number</th>
              <th>Event</th>
              <th>Debit</th>
              <th>Credit</th>
            </tr>
          </thead>
          <tbody></tbody>
          <tfoot>
            <tr>
              <th></th><th></th><th></th><th></th><th></th>
              <th class="text-center" style="width: 200px;color: black;"></th>
              <th class="text-center" style="width: 200px;color: black;"></th>
            </tr>
            <tr>
              <th></th><th></th><th></th>
              <th class="text-center" style="color: black;">Total Deposit</th>
              <th class="text-center" style="color: black;" id="datain"></th>
              <th></th><th></th>
            </tr>
          </tfoot>
        </table>
      </div>
    </div>
  </div>

</div>
@endsection

@push('script')
<script>
$(document).ready(function() {
  $('.input-daterange').datepicker({ dateFormat: 'yy-mm-dd' });
  loadData();

  $('#filter').click(function() {
    var from_date = $('#from_date').val();
    var to_date = $('#to_date').val();
    if (from_date != '' && to_date != '') {
      $('#example').DataTable().destroy();
      loadData(from_date, to_date);
    } else {
      alert('Both Date is required');
    }
  });

  $('#refresh').click(function() {
    $('#from_date').val('');
    $('#to_date').val('');
    $('#example').DataTable().destroy();
    loadData();
  });

  function loadData(from_date = '', to_date = '') {
    $('#example').DataTable({
      processing: true,
      serverSide: true,
      ajax: { url: '{{ route('bkashpaydatashow') }}', data: { from_date: from_date, to_date: to_date } },
      columns: [
        { data: 'DT_RowIndex', name: 'DT_RowIndex' },
        { data: 'date', name: 'date' },
        { data: 'ac_name', name: 'ac_name' },
        { data: 'number', name: 'number' },
        { data: 'event', name: 'event' },
        { data: 'debit', name: 'debit' },
        { data: 'credit', name: 'credit' },
      ],
      dom: 'Bfrtip',
      scrollY: '75vh',
      scrollCollapse: true,
      scrollX: true,
      buttons: [
        'copy', 'csv', 'excel', 'pdf',
        {
          extend: 'print', footer: true,
          exportOptions: { columns: [0, 1, 2, 3, 4, 5, 6] },
          message: "<center><h1>Mobile Banking Transaction</h1></center><br>" + new Date(),
        }
      ],
      paging: false,
      "footerCallback": function(row, data, start, end, display) {
        var api = this.api(), data;
        var intVal = function(i) { return typeof i === 'string' ? i.replace(/[\$,]/g, '') * 1 : typeof i === 'number' ? i : 0; };
        total = api.column(6).data().reduce(function(a, b) { return intVal(a) + intVal(b); }, 0);
        pageTotal = api.column(6, { page: 'current' }).data().reduce(function(a, b) { return intVal(a) + intVal(b); }, 0);
        var tueTotal = api.column(5).data().reduce(function(a, b) { return intVal(a) + intVal(b); }, 0);
        var tueTotalPage = api.column(5, { page: 'current' }).data().reduce(function(a, b) { return intVal(a) + intVal(b); }, 0);
        $(api.column(6).footer()).html('$' + pageTotal + ' ( $' + total + ' total)');
        $(api.column(5).footer()).html('$' + tueTotalPage + ' ( $' + tueTotal + ' total)');
        var mm = total - tueTotal;
        $('#datain').html(mm);
      }
    });
  }
});
</script>
@endpush
