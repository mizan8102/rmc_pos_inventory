@extends('layouts.app')
@section('content')
<div class="sl-mainpanel">

  {{-- Page Header --}}
  <div class="rmc-page-header">
    <div>
      <h4 class="rmc-page-title"><i class="fa fa-university"></i> Bank</h4>
      <div class="rmc-breadcrumb">
        <a href="{{ route('home') }}">Home</a>
        <span class="sep">/</span>
        <span class="active">Bank Information</span>
      </div>
    </div>
  </div>

  {{-- Form Card --}}
  <div class="card mb-4">
    <div class="card-header">
      <h6><i class="fa fa-plus-circle"></i> Add Bank Information</h6>
    </div>
    <div class="card-body">
      <form action="{{ url('newbankadd') }}" method="post">
        @csrf
        <div class="form-layout">
          <div class="row mg-b-25">
            <div class="col-lg-3">
              <div class="form-group">
                <label class="form-control-label">Bank Name: <span class="tx-danger">*</span></label>
                <input class="form-control @error('name') is-invalid @enderror" required type="text" name="bank_name" value="" id="" placeholder="name">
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
                <label class="form-control-label">Account Name: <span class="tx-danger">*</span></label>
                <input class="form-control @error('phone') is-invalid @enderror" id="" type="text" name="ac_name" value="" required placeholder="account name">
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
                <label class="form-control-label">Account Number: <span class="tx-danger">*</span></label>
                <input class="form-control @error('address') is-invalid @enderror" id="" type="text" required name="acc_number" value="" placeholder="account number">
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
                <label class="form-control-label">Branch: <span class="tx-danger">*</span></label>
                <input class="form-control @error('shop') is-invalid @enderror" id="" type="text" required name="branch" value="" placeholder="branch">
                @error('shop')
                <div class="alert alert-danger" role="alert">
                  <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                  <strong class="d-block d-sm-inline-block-force">{{ $message }}</strong>
                </div>
                @enderror
              </div>
            </div>
          </div><!-- row -->
          <div class="form-layout-footer">
            <button class="btn btn-info mg-r-5" type="submit">Save</button>
          </div><!-- form-layout-footer -->
        </div><!-- form-layout -->
      </form>
    </div>
  </div>

  {{-- Table Card --}}
  <div class="card">
    <div class="card-header">
      <h6><i class="fa fa-university"></i> Manage Bank</h6>
    </div>
    <div class="card-body">
      <div class="table-responsive">
        <table id="datatable1" class="table display responsive nowrap">
          <thead>
            <tr>
              <th>#</th>
              <th>Bank Name</th>
              <th>Account Name</th>
              <th>Account Number</th>
              <th>Branch</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>
            @php $i = 1; @endphp
            @foreach ($bank as $sl)
              <tr>
                <td>{{ $i++ }}</td>
                <td>{{ $sl->bank_name }}</td>
                <td>{{ $sl->ac_name }}</td>
                <td>{{ $sl->ac_number }}</td>
                <td>{{ $sl->branch }}</td>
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
          <h6 class="tx-14 mg-b-0 tx-uppercase tx-inverse tx-bold">Edit Bank Information</h6>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body pd-20">
          <form action="{{ url('/editbank') }}" method="post">
            @csrf
            <div class="form-layout">
              <div class="row mg-b-25">
                <div class="col-lg-6">
                  <div class="form-group">
                    <label class="form-control-label">Bank Name: <span class="tx-danger">*</span></label>
                    <input class="form-control @error('name') is-invalid @enderror" required type="text" name="bank_name" value="" id="name" placeholder="name">
                    <input type="hidden" name="bid" value="" id="bid">
                    @error('name')
                    <div class="alert alert-danger" role="alert">
                      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                      <strong class="d-block d-sm-inline-block-force">{{ $message }}</strong>
                    </div>
                    @enderror
                  </div>
                </div>
                <div class="col-lg-6">
                  <div class="form-group">
                    <label class="form-control-label">Account Name: <span class="tx-danger">*</span></label>
                    <input class="form-control @error('phone') is-invalid @enderror" id="phone" type="" name="ac_name" value="" required placeholder="phone number">
                    @error('phone')
                    <div class="alert alert-danger" role="alert">
                      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                      <strong class="d-block d-sm-inline-block-force">{{ $message }}</strong>
                    </div>
                    @enderror
                  </div>
                </div>
              </div><!-- row -->
              <div class="row mg-b-25">
                <div class="col-lg-6">
                  <div class="form-group">
                    <label class="form-control-label">Account Number: <span class="tx-danger">*</span></label>
                    <input class="form-control" type="text" name="ac_number" id="details" value="" placeholder="account number">
                  </div>
                </div>
                <div class="col-lg-6">
                  <div class="form-group">
                    <label class="form-control-label">Branch: <span class="tx-danger">*</span></label>
                    <input class="form-control" type="text" name="branch" id="branch" value="" placeholder="branch">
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
  document.getElementById('name').value = data.bank_name;
  document.getElementById('phone').value = data.ac_name;
  document.getElementById('details').value = data.ac_number;
  document.getElementById('branch').value = data.branch;
  document.getElementById('bid').value = data.id;
}
</script>
@endpush
