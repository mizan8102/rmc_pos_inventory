@extends('layouts.app')
@section('content')
<div class="sl-mainpanel">

  {{-- Page Header --}}
  <div class="rmc-page-header">
    <div>
      <h4 class="rmc-page-title"><i class="fa fa-cube"></i> Product</h4>
      <div class="rmc-breadcrumb">
        <a href="{{ route('home') }}">Home</a>
        <span class="sep">/</span>
        <span class="active">Product Information</span>
      </div>
    </div>
  </div>

  {{-- Form Card --}}
  <div class="card mb-4">
    <div class="card-header">
      <h6><i class="fa fa-plus-circle"></i> Add Product Information</h6>
    </div>
    <div class="card-body">
      @if ($errors->any())
      <div class="alert alert-danger">
        <ul>
          @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
          @endforeach
        </ul>
      </div>
      @endif
      <form action="{{ url('/productadd') }}" method="post">
        @csrf
        <div class="row mg-t-10">
          <div class="col-lg-4">
            <div class="form-group">
              <label class="form-control-label">Product Name: <span class="tx-danger">*</span></label>
              <input type="text" class="form-control" name="pro_name" required placeholder="Enter product name">
            </div>
          </div>
          <div class="col-lg-4">
            <div class="form-group">
              <label class="form-control-label">Category: <span class="tx-danger">*</span></label>
              <select class="form-control" name="cat_id" data-placeholder="Choose category">
                <option label="Choose one"></option>
                @foreach ($cat as $ct)
                  <option value="{{ $ct->id }}">{{ $ct->cat_name }}</option>
                @endforeach
              </select>
            </div>
          </div>
          <div class="col-lg-4">
            <div class="form-group">
              <label class="form-control-label">Weight/liter: <span class="tx-danger">*</span></label>
              <input type="number" value="" name="qty" placeholder="weight/liter" required class="form-control">
            </div>
          </div>
          <div class="col-lg-4">
            <div class="form-group">
              <label class="form-control-label">Scale: <span class="tx-danger">*</span></label>
              <select class="form-control" name="scale" data-placeholder="Choose scale">
                <option value="liter">Liter</option>
                <option value="kg">KG</option>
              </select>
            </div>
          </div>
          <div class="col-lg-4">
            <div class="form-group">
              <label class="form-control-label">Product details: <span class="tx-danger">*</span></label>
              <textarea class="form-control" name="pro_details" id="" cols="" rows="3"></textarea>
            </div>
          </div>
        </div><!-- row -->
        <div class="form-layout-footer mg-t-0">
          <button class="btn btn-info mg-r-5" type="submit">Save</button>
        </div><!-- form-layout-footer -->
      </form>
    </div>
  </div>

  {{-- Table Card --}}
  <div class="card">
    <div class="card-header">
      <h6><i class="fa fa-cubes"></i> Product List</h6>
    </div>
    <div class="card-body">
      <div class="table-responsive">
        <table id="datatable1" class="table display responsive nowrap">
          <thead>
            <tr>
              <th>Product</th>
              <th>Category</th>
              <th>Weight</th>
              <th>Details</th>
            </tr>
          </thead>
          <tbody>
            @foreach ($pro as $sl)
              <tr>
                <td>{{ $sl->pro_name }}</td>
                <td>{{ $sl->cat_name }}</td>
                @if($sl->kg)
                <td>{{ $sl->kg." Kg" }}</td>
                @else
                <td>{{ $sl->liter." Liter" }}</td>
                @endif
                <td>{{ $sl->details }}</td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </div>
  </div>

</div>
@endsection
