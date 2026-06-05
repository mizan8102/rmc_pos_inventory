@extends('layouts.app')
@section('content')
<div class="sl-mainpanel">

  {{-- Page Header --}}
  <div class="rmc-page-header">
    <div>
      <h4 class="rmc-page-title"><i class="fa fa-balance-scale"></i> Balance Sheet</h4>
      <div class="rmc-breadcrumb">
        <a href="{{ route('home') }}">Home</a>
        <span class="sep">/</span>
        <a href="{{ route('account.report') }}">Accounts</a>
        <span class="sep">/</span>
        <span class="active">Balance Sheet</span>
      </div>
    </div>
    <div>
      <button class="btn btn-primary btn-sm" onclick="window.print()">
        <i class="fa fa-print"></i> Print
      </button>
    </div>
  </div>

  <div class="card" id="section-to-print">
    <div class="card-header">
      <h6><i class="fa fa-balance-scale"></i> Balance Sheet</h6>
      <span class="badge" style="background:#f1f5f9;color:#64748b;font-size:.75rem">
        {{ now()->format('d F Y') }}
      </span>
    </div>
    <div class="card-body p-0">
      <div class="table-responsive">
        <table class="table table-bordered mb-0" style="background:#fff">
          <thead>
            <tr>
              <th class="text-center" style="width:50%">Assets</th>
              <th class="text-center" style="width:50%">Liabilities &amp; Net Worth</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              {{-- Assets Column --}}
              <td class="p-3 align-top">
                <table class="table table-sm mb-3">
                  <thead>
                    <tr><td colspan="2" class="fw-bold" style="background:#f8fafc;border-left:3px solid #2563eb;padding-left:10px">Current Assets</td></tr>
                  </thead>
                  <tbody>
                    <tr><td>Cash in Bank</td><td class="text-end" id="bankcash">—</td></tr>
                    <tr><td>Cash in Hand</td><td class="text-end" id="handcash">—</td></tr>
                    <tr><td>Cash in Mobile Bank</td><td class="text-end" id="bkashcash">—</td></tr>
                    <tr><td>Inventory / Stock</td><td class="text-end" id="inventory">—</td></tr>
                    <tr><td>Goodwill</td><td class="text-end" id="goodwell">—</td></tr>
                  </tbody>
                  <tfoot>
                    <tr style="background:#eff6ff">
                      <td class="fw-bold text-end">Total Current Assets</td>
                      <td class="fw-bold text-end text-primary" id="currentasset">—</td>
                    </tr>
                  </tfoot>
                </table>

                <table class="table table-sm mb-3">
                  <thead>
                    <tr><td colspan="2" class="fw-bold" style="background:#f8fafc;border-left:3px solid #10b981;padding-left:10px">Non-Current Assets</td></tr>
                  </thead>
                  <tbody>
                    <tr><td>Property &amp; Equipment</td><td class="text-end" id="invest">—</td></tr>
                  </tbody>
                  <tfoot>
                    <tr style="background:#ecfdf5">
                      <td class="fw-bold text-end">Total Non-Current Assets</td>
                      <td class="fw-bold text-end text-success" id="noncurrentasset">—</td>
                    </tr>
                    <tr style="background:#1e2d40">
                      <td class="fw-bold text-white">Total Assets</td>
                      <td class="fw-bold text-end text-white" id="totalasset">—</td>
                    </tr>
                  </tfoot>
                </table>
              </td>

              {{-- Liabilities Column --}}
              <td class="p-3 align-top">
                <table class="table table-sm mb-3">
                  <thead>
                    <tr><td colspan="2" class="fw-bold" style="background:#f8fafc;border-left:3px solid #ef4444;padding-left:10px">Current Liabilities</td></tr>
                  </thead>
                  <tbody>
                    <tr><td>Accounts Payable (Purchase Due)</td><td class="text-end" id="purchase">—</td></tr>
                    <tr><td>Wage Expense (Salary)</td><td class="text-end" id="employee">—</td></tr>
                    <tr><td>Other Expenses</td><td class="text-end" id="Expenses">—</td></tr>
                  </tbody>
                  <tfoot>
                    <tr style="background:#fef2f2">
                      <td class="fw-bold text-end">Total Current Liabilities</td>
                      <td class="fw-bold text-end text-danger" id="currentliabilities">—</td>
                    </tr>
                  </tfoot>
                </table>

                <table class="table table-sm mb-3">
                  <thead>
                    <tr><td colspan="2" class="fw-bold" style="background:#f8fafc;border-left:3px solid #7c3aed;padding-left:10px">Non-Current Liabilities</td></tr>
                  </thead>
                  <tbody>
                    <tr><td>Equity Capital</td><td class="text-end" id="capital">—</td></tr>
                  </tbody>
                  <tfoot>
                    <tr style="background:#f5f3ff">
                      <td class="fw-bold text-end">Total Non-Current Liabilities</td>
                      <td class="fw-bold text-end text-purple" id="noncurrentliability">—</td>
                    </tr>
                    <tr style="background:#1e2d40">
                      <td class="fw-bold text-white">Total Liabilities</td>
                      <td class="fw-bold text-end text-white" id="totalliabilities">—</td>
                    </tr>
                  </tfoot>
                </table>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </div>

</div>
@endsection

@push('script')
<script>
$(function () {
  $.getJSON('{{ url("balancedata") }}', function (res) {
    if (!res) return;
    var fmt = function (v) { return '৳ ' + (Math.round((v + Number.EPSILON) * 100) / 100).toLocaleString(); };
    $("#inventory").text(fmt(res.inventory));
    $("#handcash").text(fmt(res.handcash));
    $("#bkashcash").text(fmt(res.bkashcash));
    $("#bankcash").text(fmt(res.bankcash));
    $("#invest").text(fmt(res.invest));
    $("#goodwell").text(fmt(res.goodwell));
    $("#currentasset").text(fmt(res.currentasset));
    $("#noncurrentasset").text(fmt(res.invest));
    $("#totalasset").text(fmt(res.totalasset));
    $("#capital").text(fmt(res.capital));
    $("#noncurrentliability").text(fmt(res.capital));
    $("#purchase").text(fmt(res.purchase));
    $("#employee").text(fmt(res.employee));
    $("#Expenses").text(fmt(res.Expenses));
    $("#currentliabilities").text(fmt(res.currentliabilities));
    $("#totalliabilities").text(fmt(res.totalliabilities));
  });
});
</script>
@endpush
