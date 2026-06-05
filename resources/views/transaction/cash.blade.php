@extends('layouts.app')
@section('content')
<div class="sl-mainpanel">

  {{-- Page Header --}}
  <div class="rmc-page-header">
    <div>
      <h4 class="rmc-page-title"><i class="fa fa-exchange"></i> Hand Cash</h4>
      <div class="rmc-breadcrumb">
        <a href="{{ route('home') }}">Home</a>
        <span class="sep">/</span>
        <span class="active">Hand Cash Transaction</span>
      </div>
    </div>
  </div>

  {{-- Table Card --}}
  <div class="card">
    <div class="card-header">
      <h6><i class="fa fa-exchange"></i> Hand Cash Transaction History</h6>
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
        <table id="example" class="display table-bordered" style="width:100%">
          <thead>
            <tr>
              <th>#</th>
              <th>Date</th>
              <th>Event</th>
              <th class="text-center">Debit</th>
              <th class="text-center">Credit</th>
            </tr>
          </thead>
          <tbody></tbody>
          <tfoot>
            <tr>
              <th colspan="2" style="text-align:right">
                <th style="text-align:right"></th>
                <th style="width: 200px;color: black;"></th>
                <th style="width: 200px;color: black;"></th>
              </th>
            </tr>
            <tr>
              <th></th>
              <th></th>
              <th style="text-align:right; color: black;">Total Deposit</th>
              <th class="text-center" id="datain" style="color: black;"></th>
              <th style="text-align:right"></th>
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
      ajax: { url: '{{ route('cashpaydatashow') }}', data: { from_date: from_date, to_date: to_date } },
      columns: [
        { data: 'DT_RowIndex', name: 'DT_RowIndex' },
        { data: 'date', name: 'date' },
        { data: 'event', name: 'event' },
        { data: 'debit', name: 'debit' },
        { data: 'credit', name: 'credit' },
      ],
      dom: 'Bftip',
      scrollY: '75vh',
      scrollCollapse: true,
      scrollX: true,
      buttons: [
        'copy', 'csv', 'excel', 'pdf',
        {
          extend: 'print',
          footer: true,
          exportOptions: { columns: [0, 1, 2, 3, 4] },
          message: "<center><h1>Hand Cash Transaction</h1></center><br>" + new Date(),
        }
      ],
      paging: false,
      "footerCallback": function(row, data, start, end, display) {
        var api = this.api(), data;
        var intVal = function(i) { return typeof i === 'string' ? i.replace(/[\$,]/g, '') * 1 : typeof i === 'number' ? i : 0; };
        total = api.column(4).data().reduce(function(a, b) { return intVal(a) + intVal(b); }, 0);
        pageTotal = api.column(4, { page: 'current' }).data().reduce(function(a, b) { return intVal(a) + intVal(b); }, 0);
        var tueTotal = api.column(3).data().reduce(function(a, b) { return intVal(a) + intVal(b); }, 0);
        var tueTotalPage = api.column(3, { page: 'current' }).data().reduce(function(a, b) { return intVal(a) + intVal(b); }, 0);
        $(api.column(4).footer()).html('$' + pageTotal);
        $(api.column(3).footer()).html('$' + tueTotalPage);
        var mm = total - tueTotal;
        $('#datain').html(mm);
      }
    });
  }
});
</script>
@endpush
