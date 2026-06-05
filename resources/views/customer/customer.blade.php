@extends('layouts.app')
@section('content')
<div class="sl-mainpanel">

  {{-- Page Header --}}
  <div class="rmc-page-header">
    <div>
      <h4 class="rmc-page-title"><i class="fa fa-user-circle-o"></i> Customer</h4>
      <div class="rmc-breadcrumb">
        <a href="{{ route('home') }}">Home</a>
        <span class="sep">/</span>
        <span class="active">Customer Information</span>
      </div>
    </div>
  </div>

  {{-- Form Card --}}
  <div class="card mb-4">
    <div class="card-header">
      <h6><i class="fa fa-plus-circle"></i> Add Customer Information</h6>
    </div>
    <div class="card-body">
      <form action="{{ url('customeradd') }}" method="post">
        @csrf
        <div class="form-layout">
          <div class="row mg-b-25">
            <div class="col-lg-3">
              <div class="form-group">
                <label class="form-control-label">Name: <span class="tx-danger">*</span></label>
                <input class="form-control @error('name') is-invalid @enderror" required type="text" name="name" value="" id="" placeholder="name">
                @error('name')
                <div class="alert alert-danger" role="alert">
                  <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                  <strong class="d-block d-sm-inline-block-force">{{ $message }}</strong>
                </div>
                @enderror
              </div>
            </div>
            <div class="col-lg-3">
              <div class="form-group">
                <label class="form-control-label">Phone number: <span class="tx-danger">*</span></label>
                <input class="form-control @error('phone') is-invalid @enderror" id="" type="number" name="phone" value="" required placeholder="phone number">
                @error('phone')
                <div class="alert alert-danger" role="alert">
                  <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                  <strong class="d-block d-sm-inline-block-force">{{ $message }}</strong>
                </div>
                @enderror
              </div>
            </div>
            <div class="col-lg-3">
              <div class="form-group">
                <label class="form-control-label">Address: <span class="tx-danger">*</span></label>
                <input class="form-control @error('address') is-invalid @enderror" id="" type="text" required name="address" value="" placeholder="address">
                @error('address')
                <div class="alert alert-danger" role="alert">
                  <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                  <strong class="d-block d-sm-inline-block-force">{{ $message }}</strong>
                </div>
                @enderror
              </div>
            </div>
            <div class="col-lg-3">
              <div class="form-group">
                <label class="form-control-label">Details: <span class="tx-danger">*</span></label>
                <textarea name="details" id="details" class="form-control" rows="4"></textarea>
                @error('shop')
                <div class="alert alert-danger" role="alert">
                  <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                  <strong class="d-block d-sm-inline-block-force">{{ $message }}</strong>
                </div>
                @enderror
              </div>
            </div>
          </div><!-- row -->
        </div><!-- form-layout -->
        <div class="form-layout-footer">
          <button class="btn btn-info mg-r-5" type="submit">Save</button>
        </div>
      </form>
    </div>
  </div>

  {{-- Table Card --}}
  <div class="card">
    <div class="card-header">
      <h6><i class="fa fa-list"></i> Customer List</h6>
    </div>
    <div class="card-body">
      <div class="table-responsive">
        <table id="datatable1" class="table display responsive nowrap">
          <thead>
            <tr>
              <th>Name</th>
              <th>Address</th>
              <th>Phone</th>
              <th>Details</th>
              <th>Date</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>
            @foreach ($cus as $sl)
              <tr>
                <td>{{ $sl->name }}</td>
                <td>{{ $sl->address }}</td>
                <td>{{ $sl->phone }}</td>
                <td>{{ $sl->details }}</td>
                <td>{{ $sl->date }}</td>
                <td>
                  <button class="btn btn-sm btn-info" onclick="dataedit({{ json_encode($sl) }})" style="cursor: pointer;" data-bs-toggle="modal" data-bs-target="#modaldemo3"><i class="fa fa-pencil"></i> Edit</button>
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </div>
  </div>

  {{-- Edit Modal --}}
  <div id="modaldemo3" class="modal fade">
    <div class="modal-dialog modal-lg" role="document">
      <div class="modal-content tx-size-sm">
        <div class="modal-header pd-x-20">
          <h6 class="tx-14 mg-b-0 tx-uppercase tx-inverse tx-bold">Edit Customer Information</h6>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body pd-20">
          <form action="{{ url('/editcustomer') }}" method="post">
            @csrf
            <div class="form-layout">
              <div class="row mg-b-25">
                <div class="col-lg-3">
                  <div class="form-group">
                    <label class="form-control-label">Name: <span class="tx-danger">*</span></label>
                    <input class="form-control @error('name') is-invalid @enderror" required type="text" name="name" value="" id="name" placeholder="name">
                    @error('name')
                    <div class="alert alert-danger" role="alert">
                      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                      <strong class="d-block d-sm-inline-block-force">{{ $message }}</strong>
                    </div>
                    @enderror
                  </div>
                </div>
                <div class="col-lg-3">
                  <div class="form-group">
                    <label class="form-control-label">Phone number: <span class="tx-danger">*</span></label>
                    <input class="form-control @error('phone') is-invalid @enderror" id="phone" type="number" name="phone" value="" required placeholder="phone number">
                    @error('phone')
                    <div class="alert alert-danger" role="alert">
                      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                      <strong class="d-block d-sm-inline-block-force">{{ $message }}</strong>
                    </div>
                    @enderror
                  </div>
                </div>
                <div class="col-lg-3">
                  <div class="form-group">
                    <label class="form-control-label">Address: <span class="tx-danger">*</span></label>
                    <input class="form-control @error('address') is-invalid @enderror" id="address" type="text" required name="address" value="" placeholder="address">
                    <input class="form-control" type="hidden" name="id" id="cid">
                    @error('address')
                    <div class="alert alert-danger" role="alert">
                      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                      <strong class="d-block d-sm-inline-block-force">{{ $message }}</strong>
                    </div>
                    @enderror
                  </div>
                </div>
                <div class="col-lg-3">
                  <div class="form-group">
                    <label class="form-control-label">Details: <span class="tx-danger">*</span></label>
                    <input class="form-control @error('name') is-invalid @enderror" required type="text" name="details" value="" id="desc" placeholder="">
                    @error('name')
                    <div class="alert alert-danger" role="alert">
                      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                      <strong class="d-block d-sm-inline-block-force">{{ $message }}</strong>
                    </div>
                    @enderror
                  </div>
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
function dataedit(data) {
  document.getElementById('desc').value = data.details;
  document.getElementById('cid').value = data.id;
  document.getElementById('name').value = data.name;
  document.getElementById('phone').value = data.phone;
  document.getElementById('address').value = data.address;
}
</script>
@endpush
