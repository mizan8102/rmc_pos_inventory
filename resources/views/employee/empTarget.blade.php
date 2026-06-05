@extends('layouts.app')
@section('content')
<link rel="stylesheet" href="{{ asset('assets/css/salestable.css') }}">
<style>
.invoice-price { background: #f0f3f4; display: table; width: 100% }
.invoice-price .invoice-price-left, .invoice-price .invoice-price-right { display: table-cell; padding: 20px; font-size: 20px; font-weight: 600; width: 75%; position: relative; vertical-align: middle }
.invoice-price .invoice-price-left .sub-price { display: table-cell; vertical-align: middle; padding: 0 20px }
.invoice-price small { font-size: 12px; font-weight: 400; display: block }
.invoice-price .invoice-price-row { display: table; float: left }
.invoice-price .invoice-price-right { width: 25%; background: #2d353c; color: #fff; font-size: 28px; text-align: right; vertical-align: bottom; font-weight: 300 }
.invoice-price .invoice-price-right small { display: block; opacity: .6; position: absolute; top: 10px; left: 10px; font-size: 12px }
.tab { overflow: hidden; border: 1px solid #ccc; background-color: #f1f1f1; }
.tab button { background-color: inherit; float: left; border: none; outline: none; cursor: pointer; padding: 14px 16px; transition: 0.3s; font-size: 17px; }
.tab button:hover { background-color: #ddd; }
.tab button.active { background-color: #ccc; }
.table, .table tr, .table td { background-color: white !important; }
.ui-datepicker-calendar { display: none; }
.tabcontent { display: none; padding: 6px 12px; border: 1px solid #ccc; border-top: none; }
</style>

<div class="sl-mainpanel">

  {{-- Page Header --}}
  <div class="rmc-page-header">
    <div>
      <h4 class="rmc-page-title"><i class="fa fa-bullseye"></i> Employee Sales Target</h4>
      <div class="rmc-breadcrumb">
        <a href="{{ route('home') }}">Home</a>
        <span class="sep">/</span>
        <span class="active">Sales Target</span>
      </div>
    </div>
  </div>

  {{-- Tab Card --}}
  <div class="card mb-4">
    <div class="card-header">
      <h6><i class="fa fa-bullseye"></i> Sales Target Management</h6>
    </div>
    <div class="card-body">

      <div class="tab bg-info">
        <button class="tablinks" onclick="openCity(event, 'London')"><i class="fa fa-cogs"></i> Setup target</button>
        <button class="tablinks" onclick="openCity(event, 'Paris')"><i class="fa fa-check-square-o" aria-hidden="true"></i> Manage sales target</button>
      </div>

      <div id="London" class="tabcontent pd-10 pd-sm-15">
        <form id="contactForm">
          <div class="form-row justify-content-md-center pd-sm-5">
            <div class="form-group col-md-3 col-md-offset-3">
              <label for="inputEmail4">Employee</label>
              <select class="select2-show-search form-control" style="width: 200px;" name="emp_id" id='emp_id'>
                <option label='Select employee'>-- Select employee --</option>
                @foreach ($employee as $row)
                  <option value="{{ $row->id }}">{{ $row->name }}</option>
                @endforeach
              </select>
            </div>
            <div class="form-group col-md-3">
              <label for="inputPassword4">Month</label>
              <input name="startDate" readonly id="startDate" autocomplete="off" class="date-picker form-control" placeholder="--Select month--" />
            </div>
          </div>
          <div class="form-row">
            <div class="form-group col-md-2">
              <label></label>
              <h3><span class="badge badge-danger">Whole Targets</span></h3>
            </div>
            <div class="form-group col-md-3">
              <label>Quantity</label>
              <div class="input-group">
                <input type="number" class="form-control" name="wqty" id="wqty">
                <span class="input-group-addon">Liter/KG</span>
              </div>
            </div>
            <div class="form-group col-md-3">
              <label>Unity Price</label>
              <input type="number" class="form-control" name="wprice" id="wprice">
            </div>
            <div class="form-group col-md-3">
              <label>Total Amount</label>
              <input type="number" readonly class="form-control" id="wtotalamount">
            </div>
          </div>

          <div class="form-row">
            <div class="form-group col-md-2">
              <label></label>
              <h3><span class="badge badge-danger">Retail Targets</span></h3>
            </div>
            <div class="form-group col-md-3">
              <label>Quantity</label>
              <div class="input-group">
                <input type="number" class="form-control" name="rqty" id="rqty">
                <span class="input-group-addon">Liter/KG</span>
              </div>
            </div>
            <div class="form-group col-md-3">
              <label>Unity Price</label>
              <input type="number" class="form-control" name="rprice" id="rprice">
            </div>
            <div class="form-group col-md-3">
              <label>Total Amount</label>
              <input type="number" readonly class="form-control" id="rtotalamount">
            </div>

            <div class="invoice-price">
              <div class="invoice-price-left">
                <div class="invoice-price-row">
                  <div class="sub-price"><small>Whole Quantity</small><span class="text-inverse" id="wholetqty">0</span></div>
                  <div class="sub-price"><i class="fa fa-plus text-muted"></i></div>
                  <div class="sub-price"><small>Retails Quantity</small><span class="text-inverse" id="retailtqty">0</span></div>
                </div>
              </div>
              <div class="invoice-price-right"><small>TOTAL QUANTITY</small> <span class="f-w-600" id="totalquantity">0</span></div>
            </div>
            <div class="invoice-price">
              <div class="invoice-price-left">
                <div class="invoice-price-row">
                  <div class="sub-price"><small>WHOLE TOTAL</small><span class="text-inverse" id="wholetotal">0</span></div>
                  <div class="sub-price"><i class="fa fa-plus text-muted"></i></div>
                  <div class="sub-price"><small>RETAILS TOTAL</small><span class="text-inverse" id="retailtotal">0</span></div>
                </div>
              </div>
              <div class="invoice-price-right"><small>TOTAL</small> <span class="f-w-600" id="totala">0</span></div>
            </div>
          </div><br>

          <div class="form-group text-right">
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target=".bd-example-modal-lg">Large modal</button>
            <button type="submit" class="btn btn-primary">Save</button>
          </div>
        </form>
      </div>

      <div id="Paris" class="tabcontent">
        <div class="form-row">
          <div class="col-3">
            <select class="select2-show-search form-control" style="width: 200px;" name="emp_id" id='emo'>
              <option value="">-- Select employee --</option>
              @foreach ($employee as $row)
                <option value="{{ $row->id }}">{{ $row->name }}</option>
              @endforeach
            </select>
          </div>
          <div class="col-3">
            <input type="text" readonly class="form-control date-picker" id="from_date" placeholder="--From month--">
          </div>
          <div class="col-3">
            <input type="text" readonly class="form-control date-picker" id="to_date" placeholder="--To month--">
          </div>
          <div class="col-3">
            <button class="btn btn-info" id="filter"><i class="fa fa-search"></i> search</button>
          </div>
        </div><br>

        <div class="table-responsive">
          <table class="table table-bordered" id="example">
            <thead>
              <th>Month</th>
              <th>Whole Target(Ltr/Kg)</th>
              <th>Retail Target(Ltr/Kg)</th>
              <th>Total Target(Ltr/Kg)</th>
              <th>Fill Up Target(Ltr/Kg)</th>
              <th>Target Amount</th>
              <th>Fill Up Amount</th>
            </thead>
            <tbody></tbody>
          </table>
        </div>
      </div>

      <div id="Tokyo" class="tabcontent">
        <h3>Tokyo</h3>
        <p>Tokyo is the capital of Japan.</p>
      </div>

    </div>
  </div>

</div><!-- sl-mainpanel -->

<div class="modal fade bd-example-modal-lg" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Employee Sales Targets</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="container bootdey mt-4">
          <div class="row invoice row-printable">
            <div class="col-md-12">
              <div class="panel panel-default plain" id="dash_0">
                <div class="panel-body p30">
                  <div class="row">
                    <div class="col-lg-6">
                      <div class="invoice-logo"><img width="100" src="{{ asset('assets/img/logo4.png') }}" alt="Invoice logo"></div>
                    </div>
                    <div class="col-lg-6">
                      <div class="invoice-from">
                        <ul class="list-unstyled text-right">
                          <li>RMC</li>
                          <li>Chemical Company Ltd.</li>
                          <li>Mfg. The Quality Product of</li>
                          <li>Construction Chemicals &amp; Paints</li>
                        </ul>
                      </div>
                    </div>
                    <div class="col-lg-12">
                      <div class="invoice-details mt25">
                        <div class="well">
                          <ul class="list-unstyled mb0">
                            <li><strong>Employee id:</strong> #936988</li>
                            <li>Target Month:<strong id="dateintr"> 324</strong></li>
                          </ul>
                        </div>
                      </div>
                      <div class="invoice-items">
                        <div class="table-responsive">
                          <table class="">
                            <thead>
                              <tr>
                                <th class="per70 text-center">Description</th>
                                <th class="per5 text-center">Qty</th>
                                <th class="per5 text-center">Unit Price</th>
                                <th class="per25 text-center">Total</th>
                              </tr>
                            </thead>
                            <tbody>
                              <tr>
                                <td>Whole sales products</td>
                                <td class="text-center" id="iwqty">1</td>
                                <td class="text-center" id="iwprice">1</td>
                                <td class="text-center" id="iwtotal">$25.00 USD</td>
                              </tr>
                              <tr>
                                <td>Retails sales products</td>
                                <td class="text-center" id="irqty">1</td>
                                <td class="text-center" id="irprice">1</td>
                                <td class="text-center" id="irtotal">$200.00 USD</td>
                              </tr>
                            </tbody>
                            <tfoot>
                              <tr>
                                <th class="text-right">Sub Quantity:</th>
                                <th class="text-center">$237.00 USD</th>
                                <th class="text-right">Total Amount:</th>
                                <th class="text-center">$237.00 USD</th>
                              </tr>
                            </tfoot>
                          </table>
                        </div>
                      </div>
                      <div class="invoice-footer mt25">
                        <p class="text-center">Generated on Monday, October 08th, 2015 <a href="#" class="btn btn-default ml15"><i class="fa fa-print mr5"></i> Print</a></p>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

@endsection
@push('script')
<script>

$('#filter').click(function() {
  var emp_id = $('#emo').val();
  var from_date = $('#from_date').val();
  var to_date = $('#to_date').val();
  if (from_date != '' && to_date != '' && emp_id != '') {
    loadData(emp_id, from_date, to_date);
  } else {
    alert('Both Date is required');
  }
});

function loadData(emp = '', from_date = '', to_date = '') {
  $('#example').DataTable({
    processing: true,
    serverSide: true,
    ajax: { url: '{{ route('datashowtarget') }}', data: { emp_id: emp, from_date: from_date, to_date: to_date } },
    columns: [
      { data: 'month', name: 'month' },
      { data: 'wqty', name: 'wqty' },
      { data: 'rqty', name: 'rqty' },
      { data: 'totalqty', name: 'totalqty' },
      { data: 'squant', name: 'squant' },
      { data: 'totalamount', name: 'totalamount' },
      { data: 'stotalamount', name: 'stotalamount' },
    ],
    dom: 'Bfrtip',
    buttons: [
      'copy', 'csv', 'excel', 'pdf',
      {
        extend: 'print', footer: true,
        exportOptions: { columns: [0, 1, 2, 3, 4, 5, 6] },
        message: "<center><h1>Employee Sales Target Report</h1></center><br>" + new Date(),
        customize: function(win) { $(win.document.body).css('font-size', '10pt').prepend('<img src="{{ asset('assets/img/logo3.png') }}" style="position:absolute; opacity: 0.2;top:0; left:0;" />'); $(win.document.body).find('table').addClass('compact').css('font-size', 'inherit'); }
      }
    ],
  });
}

toastr.options = { "closeButton": true, "newestOnTop": true, "positionClass": "toast-top-right" };

$('#contactForm').on('submit', function(event) {
  event.preventDefault();
  name = $('#emp_id').val();
  month = $('#startDate').val();
  rqty = $('#rqty').val();
  rprice = $('#rprice').val();
  wqty = $('#wqty').val();
  wprice = $('#wprice').val();
  wtotalamount = $('#wtotalamount').val();
  rtotalamount = $('#rtotalamount').val();
  $.ajax({
    url: "{{ url("/inserttargetsales") }}",
    type: "POST",
    data: { "_token": "{{ csrf_token() }}", name: name, month: month, rqty: rqty, rprice: rprice, wqty: wqty, wprice: wprice, wtotalamount: wtotalamount, rtotalamount: rtotalamount },
    success: function(response) {
      if (response.success) { toastr.success(response.success); document.getElementById("contactForm").reset(); }
      else { toastr.error(response.error); }
    },
  });
});

function setData() {
  var rqty = $("#rqty").val();
  var wqty = $("#wqty").val();
  $("#wholetqty").html(wqty);
  $("#retailtqty").html(rqty);
  var qty = parseInt(rqty) + parseInt(wqty);
  $("#totalquantity").html(qty);
  var rp = $("#rtotalamount").val();
  var wp = $("#wtotalamount").val();
  $("#wholetotal").html(wp);
  $("#retailtotal").html(rp);
  var price = parseInt(rp) + parseInt(wp);
  $("#totala").html(price);
}

$("#rprice").keyup(function() { var res = $(this).val(); var qty = $("#rqty").val(); $("#rtotalamount").val(res * qty); setData(); });
$("#rqty").keyup(function() { var res = $(this).val(); var qty = $("#rprice").val(); $("#rtotalamount").val(res * qty); setData(); });
$("#wprice").keyup(function() { var res = $(this).val(); var qty = $("#wqty").val(); $("#wtotalamount").val(res * qty); setData(); });
$("#wqty").keyup(function() { var res = $(this).val(); var qty = $("#wprice").val(); $("#wtotalamount").val(res * qty); setData(); });

$(function() {
  $('.date-picker').datepicker({
    dateFormat: "yy-mm",
    changeMonth: true,
    changeYear: true,
    showButtonPanel: true,
    onClose: function(dateText, inst) {
      function isDonePressed() { return ($('#ui-datepicker-div').html().indexOf('ui-datepicker-close ui-state-default ui-priority-primary ui-corner-all ui-state-hover') > -1); }
      if (isDonePressed()) {
        var month = $("#ui-datepicker-div .ui-datepicker-month :selected").val();
        var year = $("#ui-datepicker-div .ui-datepicker-year :selected").val();
        $(this).datepicker('setDate', new Date(year, month, 1)).trigger('change');
        $('.date-picker').focusout();
      }
    },
    beforeShow: function(input, inst) {
      inst.dpDiv.addClass('month_year_datepicker');
      if ((datestr = $(this).val()).length > 0) {
        year = datestr.substring(datestr.length - 4, datestr.length);
        month = datestr.substring(0, 2);
        $(this).datepicker('option', 'defaultDate', new Date(year, month - 1, 1));
        $(this).datepicker('setDate', new Date(year, month - 1, 1));
        $(".ui-datepicker-calendar").hide();
      }
    }
  });
});

$(function() {
  'use strict';
  $('.select2').select2({ minimumResultsForSearch: Infinity });
  $('.select2-show-search').select2({ minimumResultsForSearch: '' });
  $('.select2-tag').select2({ tags: true, tokenSeparators: [',', ' '] });
});

openCity(event, 'London');
function openCity(evt, cityName) {
  var i, tabcontent, tablinks;
  tabcontent = document.getElementsByClassName("tabcontent");
  for (i = 0; i < tabcontent.length; i++) { tabcontent[i].style.display = "none"; }
  tablinks = document.getElementsByClassName("tablinks");
  for (i = 0; i < tablinks.length; i++) { tablinks[i].className = tablinks[i].className.replace(" active", ""); }
  document.getElementById(cityName).style.display = "block";
  evt.currentTarget.className += " active";
}

$(".js-example-basic-multiple-limit").select2({ maximumSelectionLength: 2 });
</script>
@endpush
