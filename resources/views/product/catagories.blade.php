@extends('layouts.app')
@section('content')
<div class="sl-mainpanel">

  {{-- Page Header --}}
  <div class="rmc-page-header">
    <div>
      <h4 class="rmc-page-title"><i class="fa fa-cubes"></i> Categories</h4>
      <div class="rmc-breadcrumb">
        <a href="{{ route('home') }}">Home</a>
        <span class="sep">/</span>
        <span class="active">Categories Information</span>
      </div>
    </div>
  </div>

  <div class="row">
    <div class="col-xl-6">
      {{-- Form Card --}}
      <div class="card mb-4">
        <div class="card-header">
          <h6><i class="fa fa-plus-circle"></i> Add Category</h6>
        </div>
        <div class="card-body">
          <form action="{{ url('/catagoriesadd') }}" method="post">
            @csrf
            <div class="row">
              <label class="form-control-label col-12">Category name: <span class="tx-danger">*</span></label>
              <div class="col-12 mg-t-10">
                <input type="text" class="form-control" name="cat_name" required placeholder="Enter category name">
              </div>
            </div><!-- row -->
            <div class="form-layout-footer mg-t-30">
              <button class="btn btn-info mg-r-5" type="submit">Save</button>
            </div><!-- form-layout-footer -->
          </form>
        </div>
      </div>
    </div>

    <div class="col-xl-6">
      {{-- Table Card --}}
      <div class="card">
        <div class="card-header">
          <h6><i class="fa fa-list"></i> Category List</h6>
        </div>
        <div class="card-body">
          <div class="table-responsive">
            <table id="datatable1" class="table display responsive nowrap">
              <thead>
                <tr>
                  <th>Category Name</th>
                </tr>
              </thead>
              <tbody>
                @foreach ($cat as $sl)
                  <tr>
                    <td>{{ $sl->cat_name }}</td>
                  </tr>
                @endforeach
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>

</div>
@endsection
