@extends('layouts.app')
@section('content')
<div class="sl-mainpanel">

  {{-- Page Header --}}
  <div class="rmc-page-header">
    <div>
      <h4 class="rmc-page-title"><i class="fa fa-handshake-o"></i> Reference</h4>
      <div class="rmc-breadcrumb">
        <a href="{{ route('home') }}">Home</a>
        <span class="sep">/</span>
        <span class="active">Reference / Engineer Information</span>
      </div>
    </div>
  </div>

  {{-- Form Card --}}
  <div class="card mb-4">
    <div class="card-header">
      <h6><i class="fa fa-plus-circle"></i> Add Reference / Constructor / Engineer</h6>
    </div>
    <div class="card-body">
      <form action="{{ url('newreffadd') }}" method="post">
        @csrf
        <div class="form-layout">
          <div class="row mg-b-25">
            <div class="col-lg-4">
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
            <div class="col-lg-4">
              <div class="form-group">
                <label class="form-control-label">Phone number: <span class="tx-danger">*</span></label>
                <input class="form-control @error('phone') is-invalid @enderror" id="" type="number" name="phone" required placeholder="phone number">
                @error('phone')
                <div class="alert alert-danger" role="alert">
                  <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                  <strong class="d-block d-sm-inline-block-force">{{ $message }}</strong>
                </div>
                @enderror
              </div>
            </div>
            <div class="col-lg-4">
              <div class="form-group">
                <label class="form-control-label">Profession:</label>
                <select class="form-control" name="profession" required id="">
                  <option label="choose one..">choose one...</option>
                  <option value="contructor">Contructor</option>
                  <option value="engineer">Engineer</option>
                  <option value="others">Others</option>
                </select>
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
      <h6><i class="fa fa-list"></i> Reference List</h6>
    </div>
    <div class="card-body">
      <div class="table-responsive">
        <table id="datatable1" class="table display responsive nowrap">
          <thead>
            <tr>
              <th>Name</th>
              <th>Profession</th>
              <th>Phone</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>
            @foreach ($reff as $sl)
              <tr>
                <td>{{ $sl->name }}</td>
                <td>{{ $sl->profesion }}</td>
                <td>{{ $sl->phone }}</td>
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
          <h6 class="tx-14 mg-b-0 tx-uppercase tx-inverse tx-bold">Edit Reference Information</h6>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body pd-20">
          <form action="{{ url('/editref') }}" method="post">
            @csrf
            <div class="form-layout">
              <div class="row mg-b-25">
                <div class="col-lg-4">
                  <div class="form-group">
                    <input class="form-control" type="hidden" name="id" id="cid">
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
                <div class="col-lg-4">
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
                <div class="col-lg-4">
                  <div class="form-group">
                    <label class="form-control-label">Profession: <span class="tx-danger">*</span></label>
                    <select name="profession" id="profession" required class="form-control">
                      <option label="choose one..">choose one...</option>
                      <option value="contructor">Contructor</option>
                      <option value="engineer">Engineer</option>
                      <option value="others">Others</option>
                    </select>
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
  document.getElementById('name').value = data.name;
  document.getElementById('phone').value = data.phone;
  document.getElementById('cid').value = data.id;
  $("#profession option[value='"+data.profesion+"']").attr("selected", "selected");
}
</script>
@endpush
