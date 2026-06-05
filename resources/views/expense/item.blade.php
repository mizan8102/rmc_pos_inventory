@extends('layouts.app')
@section('content')
<div class="sl-mainpanel">

  {{-- Page Header --}}
  <div class="rmc-page-header">
    <div>
      <h4 class="rmc-page-title"><i class="fa fa-money"></i> Expense Items</h4>
      <div class="rmc-breadcrumb">
        <a href="{{ route('home') }}">Home</a>
        <span class="sep">/</span>
        <span class="active">Expense Item</span>
      </div>
    </div>
  </div>

  {{-- Form Card --}}
  <div class="card mb-4">
    <div class="card-header">
      <h6><i class="fa fa-plus-circle"></i> Add Expense Item</h6>
    </div>
    <div class="card-body">
      <form action="{{ url('/addItem') }}" method="post">
        @csrf
        <div class="row">
          <label class="form-control-label col-12 col-sm-2">Item name: <span class="tx-danger">*</span></label>
          <div class="col-12 col-sm-4 mg-t-10 mg-sm-t-0">
            <input type="text" class="form-control" name="item_name" required placeholder="Enter item name">
          </div>
        </div><!-- row -->
        <div class="form-layout-footer mg-t-30">
          <button class="btn btn-info mg-r-5" type="submit">Save</button>
        </div><!-- form-layout-footer -->
      </form>
    </div>
  </div>

  {{-- Table Card --}}
  <div class="card">
    <div class="card-header">
      <h6><i class="fa fa-list"></i> Expense Item List</h6>
    </div>
    <div class="card-body">
      <div class="table-responsive">
        <table id="datatable1" class="table display responsive nowrap">
          <thead>
            <tr>
              <th>SL.No</th>
              <th>Expense Item</th>
            </tr>
          </thead>
          <tbody>
            @php $i = 1; @endphp
            @foreach ($item as $sl)
              <tr>
                <td>{{ $i++ }}</td>
                <td>{{ $sl->item }}</td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </div>
  </div>

</div>
@endsection
