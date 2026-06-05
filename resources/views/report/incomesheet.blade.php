@extends('layouts.app')
@section('content')
<style>
td { text-align: center; }
#le { text-align: center; }
.table tfoot { background-color: white; }
.table tfoot td { background: 0 0; border-bottom: none; white-space: nowrap; text-align: center; padding: 10px 20px; font-size: 1.2em; border-top: 1px solid #aaa }
.table tfoot tr:first-child td { border-top: none }
.table tfoot tr:last-child td { color: #ee1717; font-size: 1.4em; border-top: 1px solid #ee0909 }
.table tfoot tr td:first-child { border: none }
.toggleSwitch span span { display: none; }
@media only screen {
  .toggleSwitch { display: inline-block; height: 18px; position: relative; overflow: visible; padding: 0; margin-left: 50px; cursor: pointer; width: 40px }
  .toggleSwitch * { -webkit-box-sizing: border-box; -moz-box-sizing: border-box; box-sizing: border-box; }
  .toggleSwitch > span { position: absolute; left: -50px; width: 100%; margin: 0; padding-right: 50px; text-align: left; white-space: nowrap; }
  .toggleSwitch a { position: absolute; right: 50%; z-index: 4; display: block; height: 100%; padding: 0; left: 2px; width: 18px; background-color: #fff; border: 1px solid #CCC; border-radius: 100%; -webkit-transition: all 0.2s ease-out; -moz-transition: all 0.2s ease-out; transition: all 0.2s ease-out; box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05); }
  .toggleSwitch > span:before { content: ''; display: block; width: 100%; height: 100%; position: absolute; left: 50px; top: -2px; background-color: #fafafa; border: 1px solid #ccc; border-radius: 30px; -webkit-transition: all 0.2s ease-out; -moz-transition: all 0.2s ease-out; transition: all 0.2s ease-out; }
  .toggleSwitch.xlarge { width: 80px; height: 36px; }
  .toggleSwitch.xlarge a { width: 36px; }
  .toggleSwitch.xlarge > span { height: 38px; line-height: 37px; }
  .toggleSwitch.xlarge input:checked ~ a { left: 52px; }
  .toggleSwitch.xlarge > span span { font-size: 1.4em; }
}
</style>

<div class="sl-mainpanel">

  {{-- Page Header --}}
  <div class="rmc-page-header">
    <div>
      <h4 class="rmc-page-title"><i class="fa fa-bar-chart"></i> Income Sheet</h4>
      <div class="rmc-breadcrumb">
        <a href="{{ route('home') }}">Home</a>
        <span class="sep">/</span>
        <span class="active">Income Sheet</span>
      </div>
    </div>
  </div>

  {{-- Main Card --}}
  <div class="card">
    <div class="card-header d-sm-flex align-items-center justify-content-between">
      <div class="mg-b-20 mg-sm-b-0">
        <h6 class="card-title mg-b-5 tx-13 tx-uppercase tx-bold tx-spacing-1">Income Statistics</h6>
        <span class="d-block tx-12">{{ date("F  d, Y") }}</span>
      </div>
      <div class="d-flex align-items-center">
        <p class="mb-0 mr-3">
          <label class="toggleSwitch xlarge" onclick="">
            <input type="checkbox" />
            <span><span>mon</span><span>year</span></span>
            <a></a>
          </label>
        </p>
        <div class="btn-group" role="group">
          <select name="" id="year" class="form-control" style="height: 40px;">
            <option value="2022">2022</option>
            <option value="2021">2021</option>
            <option value="2020">2020</option>
            <option value="2019">2019</option>
            <option value="2018">2018</option>
            <option value="2017">2017</option>
            <option value="2016">2016</option>
            <option value="2015">2015</option>
            <option value="2014">2014</option>
          </select><br>
          <select name="" id="month" class="form-control" style="height: 40px;">
            <option value="">select month</option>
            <option value="1">january</option>
            <option value="2">february</option>
            <option value="3">march</option>
            <option value="4">april</option>
            <option value="5">may</option>
            <option value="6">june</option>
            <option value="7">july</option>
            <option value="8">auguest</option>
            <option value="9">september</option>
            <option value="10">october</option>
            <option value="11">november</option>
            <option value="12">december</option>
          </select><br>
          <button id="printInvoice" class="btn btn-info"><i class="fa fa-print"></i> Print</button>
          <a href="javascript:;" class="btn btn-secondary tx-12 active">Developed by:</a>
          <a href="https://utcworld.net" target="blank" class="btn btn-secondary tx-12">Universal Technology Corporation</a>
        </div>
      </div>
    </div>
    <div class="card-body pd-20">
      <div class="d-flex justify-content-center">
        <div id="section-to-print">
          <table class="table table-bordered" style="width: 800px; background: white;">
            <thead>
              <tr class="bg-info">
                <th colspan="3">
                  <div class="bg-info text-center white pd-5">
                    <img src="{{ asset('assets/img/logo2.png') }}" style="width: 50px;height: 50px;" alt="" srcset="">
                    <p style="font-size: 18px; color: white; font-weight: bold; font-family: 'Times New Roman', Times, serif;">
                      RMC Chemical Co.Ltd<br>
                      Income Statement
                      <div id="title" style="font-size: 18px; color: white; font-weight: bold; font-family: 'Times New Roman', Times, serif;"></div>
                    </p>
                  </div>
                </th>
              </tr>
              <tr>
                <th scope="col">Particulars</th>
                <th scope="col" id="le">Credit</th>
                <th scope="col" id="le">Debit</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <th scope="row">Sales</th>
                <td id="sales"></td>
                <td>0</td>
              </tr>
              <tr style="background-color: rgb(235, 235, 235);">
                <td style="text-align: right; font-size: 18px;font-family: 'Times New Roman', Times, serif;font-weight: bold;">Total Revenue:</td>
                <td id="revenue"></td>
                <td></td>
              </tr>
              <tr style="background-color: rgb(50, 92, 230);">
                <td style="text-align: left;color: rgb(255, 255, 255); font-size: 20px;font-family: 'Times New Roman', Times, serif;font-weight: bold;" colspan="2">Expenses</td>
                <td></td>
              </tr>
              <tr>
                <th scope="row">Suppliers expense</th>
                <td>0</td>
                <td id="sup"></td>
              </tr>
              <tr>
                <th scope="row">Utilities expense</th>
                <td>0</td>
                <td id="ex"></td>
              </tr>
              <tr>
                <th scope="row">Wage expense</th>
                <td>0</td>
                <td id="emp"></td>
              </tr>
              <tr>
                <th scope="row">Commission expense</th>
                <td>0</td>
                <td id="com"></td>
              </tr>
              <tr style="background-color: rgb(235, 235, 235);">
                <td colspan="2" style="text-align: right; font-size: 18px;font-family: 'Times New Roman', Times, serif;font-weight: bold;">Total Expenses:</td>
                <td id="totalexp"></td>
              </tr>
            </tbody>
            <tfoot>
              <tr style="background-color: white;">
                <td style="text-align: left;color: black; font-size: 28px;font-family: 'Times New Roman', Times, serif;font-weight: bold;" colspan="2"></td>
                <td></td>
              </tr>
              <tr>
                <td colspan="2" style="text-align: right;">Total Revenue:</td>
                <td id="trevenue"></td>
              </tr>
              <tr>
                <td colspan="2" style="text-align: right;">Total Expense:</td>
                <td id="ttotalexp"></td>
              </tr>
              <tr>
                <td colspan="2" style="text-align: right;">Net Income:</td>
                <td id="netincome"></td>
              </tr>
            </tfoot>
          </table>
        </div>
      </div>
    </div>
  </div>

</div>
@endsection
@push('script')
<script>
$('#month').on('change', function() {
  var res = this.value;
  var year = $("#year").val();
  fetchDataMonth("dd", res, year);
  var mmn = "";
  if (res == 1) { mmn = "January"; } else if (res == 2) { mmn = "February"; } else if (res == 3) { mmn = "March"; }
  else if (res == 4) { mmn = "April"; } else if (res == 5) { mmn = "May"; } else if (res == 6) { mmn = "June"; }
  else if (res == 7) { mmn = "July"; } else if (res == 8) { mmn = "August"; } else if (res == 9) { mmn = "September"; }
  else if (res == 10) { mmn = "October"; } else if (res == 11) { mmn = "November"; } else if (res == 12) { mmn = "December"; }
  $("#title").html('Month: ' + mmn);
});

$("#title").html('Month: {{ date("F") }}');
fetchData('month');
$('input[type="checkbox"]').click(function() {
  if ($(this).prop("checked") == true) {
    $("#title").html(' Year :{{ date("Y") }}');
    fetchData('year');
  } else if ($(this).prop("checked") == false) {
    $("#title").html('Month: {{ date("F") }}');
    fetchData('month');
  }
});

function fetchData(id) {
  $("#sales").html(""); $("#revenue").html(""); $("#trevenue").html("");
  $("#sup").html(""); $("#emp").html(""); $("#ex").html(""); $("#totalexp").html(""); $("#ttotalexp").html(""); $("#com").html(""); $("#netincome").html("");
  var url = '{{ url('fetchincome') }}';
  $.ajax({
    type: "GET", url: url, data: { id: id }, dataType: "json",
    success: function(response) {
      if (response != "") {
        $("#sales").html(response.sales); $("#revenue").html(response.sales); $("#trevenue").html(response.sales);
        $("#sup").html(response.sup); $("#emp").html(response.emp); $("#ex").html(response.ex);
        $("#totalexp").html(response.totalexp); $("#ttotalexp").html(response.totalexp);
        $("#com").html(response.com); $("#netincome").html(response.netincome);
      }
    }
  });
}

function fetchDataMonth(id, res, year) {
  $("#sales").html(""); $("#revenue").html(""); $("#trevenue").html("");
  $("#sup").html(""); $("#emp").html(""); $("#ex").html(""); $("#totalexp").html(""); $("#ttotalexp").html(""); $("#com").html(""); $("#netincome").html("");
  var url = '{{ url('fetchincomemonth') }}';
  $.ajax({
    type: "GET", url: url, data: { id: id, res: res, year: year }, dataType: "json",
    success: function(response) {
      if (response != "") {
        $("#sales").html(response.sales); $("#revenue").html(response.sales); $("#trevenue").html(response.sales);
        $("#sup").html(response.sup); $("#emp").html(response.emp); $("#ex").html(response.ex);
        $("#totalexp").html(response.totalexp); $("#ttotalexp").html(response.totalexp);
        $("#com").html(response.com); $("#netincome").html(response.netincome);
      }
    }
  });
}

$('#printInvoice').click(function() {
  Popup($('#section-to-print')[0].outerHTML);
  function Popup(data) {
    document.body.style.visibility = "hidden";
    document.getElementById('section-to-print').style.visibility = "visible";
    window.print();
    document.body.style.visibility = "visible";
    return true;
  }
});
</script>
@endpush
