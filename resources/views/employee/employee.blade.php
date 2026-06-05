@extends('layouts.app')
@section('content')

<style>
.switch {
  position: relative;
  display: inline-block;
  width: 60px;
  height: 34px;
}
.switch input { opacity: 0; width: 0; height: 0; }
.slider {
  position: absolute;
  cursor: pointer;
  top: 0; left: 0; right: 0; bottom: 0;
  background-color: #ccc;
  -webkit-transition: .4s;
  transition: .4s;
}
.slider:before {
  position: absolute;
  content: "";
  height: 26px;
  width: 26px;
  left: 4px;
  bottom: 4px;
  background-color: white;
  -webkit-transition: .4s;
  transition: .4s;
}
input:checked + .slider { background-color: #2196F3; }
input:focus + .slider { box-shadow: 0 0 1px #2196F3; }
input:checked + .slider:before {
  -webkit-transform: translateX(26px);
  -ms-transform: translateX(26px);
  transform: translateX(26px);
}
.slider.round { border-radius: 34px; }
.slider.round:before { border-radius: 50%; }
.table, .table tr, .table td { background-color: rgb(251, 253, 255) !important; }
@media screen { #printSection { display: none; } }
@media print {
  body * { visibility: hidden; }
  #printSection, #printSection * { visibility: visible; }
  #printSection { position: absolute; left: 0; top: 0; }
}
</style>

<div class="sl-mainpanel">

  {{-- Page Header --}}
  <div class="rmc-page-header">
    <div>
      <h4 class="rmc-page-title"><i class="fa fa-users"></i> Employee</h4>
      <div class="rmc-breadcrumb">
        <a href="{{ route('home') }}">Home</a>
        <span class="sep">/</span>
        <span class="active">Employee Information</span>
      </div>
    </div>
  </div>

  {{-- Tab Card --}}
  <div class="card mb-4">
    <div class="card-header">
      <h6><i class="fa fa-user-circle-o"></i> Employee Information</h6>
    </div>
    <div class="card-body">
      <div class="row">
        <section class="col-12">
          <ul class="nav nav-tabs flex-nowrap" role="tablist">
            <li role="presentation" class="nav-item">
              <a href="#step1" class="nav-link active" data-bs-toggle="tab" aria-controls="step1" role="tab" title="Step 1">Employee Information</a>
            </li>
            <li role="presentation" class="nav-item">
              <a href="#step2" class="nav-link disabled" data-bs-toggle="tab" aria-controls="step2" role="tab" title="Step 2">Employee List</a>
            </li>
          </ul>

          <div class="tab-content py-2">
            <div class="tab-pane active" role="tabpanel" id="step1">

              @if ($errors->any())
              <div class="alert alert-danger">
                <ul>
                  @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                  @endforeach
                </ul>
              </div>
              @endif

              <form action="{{ url('/add_employee') }}" method="post" enctype="multipart/form-data">
                @csrf
                <div class="form-layout pd-15" style="background: rgb(250, 252, 255); border-style: solid;">
                  <div class="row mg-b-25">
                    <div class="col-lg-4">
                      <div class="form-group">
                        <label class="form-control-label">Employee id: <span class="tx-danger">*</span></label>
                        <input class="form-control" value="{{ $invoicee }}" type="text" required readonly name="eid" placeholder=" ">
                      </div>
                    </div>
                    <div class="col-lg-4">
                      <div class="form-group">
                        <label class="form-control-label">Employee Name: <span class="tx-danger">*</span></label>
                        <input class="form-control" type="text" required name="name" placeholder="Employee name">
                      </div>
                    </div>
                    <div class="col-lg-4">
                      <div class="form-group">
                        <label class="form-control-label">Mobile Number <span class="tx-danger">*</span></label>
                        <input class="form-control" type="number" required name="phone" placeholder="Mobile number">
                      </div>
                    </div>
                    <div class="col-lg-4">
                      <div class="form-group">
                        <label class="form-control-label">Nid number: <span class="tx-danger">*</span></label>
                        <input class="form-control" type="text" required name="nid" placeholder="Enter nid number">
                      </div>
                    </div>
                    <div class="col-lg-4">
                      <div class="form-group">
                        <label class="form-control-label">Email: <span class="tx-danger">*</span></label>
                        <input class="form-control" type="email" required name="email" placeholder="Enter email">
                      </div>
                    </div>
                    <div class="col-lg-4">
                      <div class="form-group mg-b-10-force">
                        <label class="form-control-label">Designation: <span class="tx-danger">*</span></label>
                        <select class="form-control select2" required name="position" data-placeholder="Choose designation" style="height: 40px">
                          <option label="Choose designation"></option>
                          <option value="Sales Officer">Sales Officer</option>
                          <option value="Senior Sales Officer">Senior Sales Officer</option>
                          <option value="PD Executive">PD Executive</option>
                          <option value="Others">Others</option>
                        </select>
                      </div>
                    </div>
                    <div class="col-lg-4">
                      <div class="form-group">
                        <label class="form-control-label">Present Address: <span class="tx-danger">*</span></label>
                        <input class="form-control" required type="text" name="address" placeholder="Enter address">
                      </div>
                    </div>
                    <div class="col-lg-4">
                      <div class="form-group">
                        <label class="form-control-label">Permanent Address: <span class="tx-danger">*</span></label>
                        <input class="form-control" required type="text" name="permanent" placeholder="Enter address">
                      </div>
                    </div>
                    <div class="col-lg-4">
                      <div class="form-group">
                        <label class="form-control-label">Basic Salary: <span class="tx-danger">*</span></label>
                        <input class="form-control" required type="text" name="salary" placeholder="Enter basic salary">
                      </div>
                    </div>
                    <div class="col-lg-4">
                      <div class="form-group">
                        <label class="form-control-label">Zone: <span class="tx-danger">*</span></label>
                        <input class="form-control" required type="text" name="zone" placeholder="Enter zone">
                      </div>
                    </div>
                    <div class="col-lg-4">
                      <div class="form-group">
                        <label class="form-control-label">Employee image: <span class="tx-danger">*</span></label>
                        <input type="file" accept="image/*" required class="form-control" name="image" onchange="showMyImage(this)" />
                        <br/>
                        <img id="thumbnil" style="width:40%; margin-top:10px;" src="" alt="image"/>
                      </div>
                    </div>
                    <div class="col-lg-4">
                      <div class="form-group">
                        <label class="form-control-label">Description: <span class="tx-danger">*</span></label>
                        <textarea name="description" id="" class="form-control" rows="5"></textarea>
                      </div>
                    </div>
                  </div><!-- row -->
                  <div class="form-layout-footer">
                    <button class="btn btn-primary mg-r-5" type="submit">Submit</button>
                  </div><!-- form-layout-footer -->
                </div><!-- form-layout -->
              </form>

            </div>
            <div class="tab-pane" role="tabpanel" id="step2">
              <div class="table-responsive">
                <table class="table table-bordered" id="">
                  <thead>
                    <tr>
                      <th>ID</th>
                      <th>Name</th>
                      <th>Mobile</th>
                      <th>Address</th>
                      <th>Zone</th>
                      <th>Position</th>
                      <th>Status</th>
                      <th>Salary</th>
                      <th>Action</th>
                    </tr>
                  </thead>
                  <tbody>
                    @foreach ($employee as $row)
                      <tr>
                        <td>{{ $row->eid }}</td>
                        <td>{{ $row->name }}</td>
                        <td>{{ $row->phone }}</td>
                        <td>{{ $row->address }}</td>
                        <td>{{ $row->zone }}</td>
                        <td>{{ $row->designation }}</td>
                        <td>
                          @if($row->status==1)
                          <label class="switch">
                            <input type="checkbox" checked id="{{ $row->id }}" class="myCheckBoxID">
                            <span class="slider round"></span>
                          </label>
                          @else
                          <label class="switch">
                            <input type="checkbox" id="{{ $row->id }}" class="myCheckBoxID">
                            <span class="slider round"></span>
                          </label>
                          @endif
                        </td>
                        <td>৳{{ $row->salary }}</td>
                        <td>
                          <button class="btn btn-sm btn-info" onclick="dataedit({{ json_encode($row) }})" style="cursor: pointer;" data-bs-toggle="modal" data-bs-target="#modaldemo3"><i class="fa fa-pencil"></i> Edit</button>
                          <button class="btn btn-sm btn-primary" onclick="datashow({{ json_encode($row) }})" data-bs-toggle="modal" data-bs-target="#modaldemo4"><i class="fa fa-eye"></i> View</button>
                        </td>
                      </tr>
                    @endforeach
                  </tbody>
                </table>
              </div>
              <br>
              <ul class="float-right">
                <li class="list-inline-item">
                  <button type="button" class="btn btn-outline-primary prev-step">Previous</button>
                </li>
              </ul>
            </div>
          </div>
        </section>
      </div>
    </div>
  </div>

</div><!-- sl-mainpanel -->

{{-- Edit Employee Modal --}}
<div id="modaldemo3" class="modal fade">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content tx-size-sm">
      <div class="modal-header pd-x-20">
        <h6 class="tx-14 mg-b-0 tx-uppercase tx-inverse tx-bold">Edit Employee Information</h6>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body pd-20">
        <form action="{{ url('/editEmployee') }}" method="post">
          @csrf
          <div class="form-layout">
            <div class="row mg-b-25">
              <div class="col-lg-4">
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
            </div><!-- row -->
            <div class="row mg-b-25">
              <div class="col-lg-4">
                <div class="form-group mg-b-10-force">
                  <label class="form-control-label">Designation: <span class="tx-danger">*</span></label>
                  <select class="form-control select2" id="position" name="position" data-placeholder="Choose designation">
                    <option label="Choose designation"></option>
                    <option value="Sales Officer">Sales Officer</option>
                    <option value="Senior Sales Officer">Senior Sales Officer</option>
                    <option value="PD Executive">PD Executive</option>
                    <option value="Others">Others</option>
                  </select>
                </div>
              </div>
              <div class="col-lg-4">
                <div class="form-group">
                  <label class="form-control-label">Basic Salary: <span class="tx-danger">*</span></label>
                  <input class="form-control" id="salary" type="number" name="salary" value="" required placeholder="">
                </div>
              </div>
              <div class="col-lg-4">
                <div class="form-group">
                  <label class="form-control-label">Zone: <span class="tx-danger">*</span></label>
                  <input class="form-control" id="zone" type="text" required name="zone" value="" placeholder="">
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

{{-- View Employee Modal --}}
<div id="modaldemo4" class="modal fade">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content tx-size-sm">
      <div class="modal-header pd-x-20">
        <h6 class="tx-14 mg-b-0 tx-uppercase tx-inverse tx-bold">Employee Information</h6>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body pd-20">
        <div id="printThis">
          <table class="table table-bordered" id="tab">
            <tbody>
              <tr>
                <td colspan="4" class="text-center">
                  <img src="{{ asset('assets/img/logo3.png') }}" style="width: 50px;height: 50px;" alt="" srcset="">
                  <p style="font-size: 18px; font-weight: bold; font-family: 'Times New Roman', Times, serif;">
                    RMC Chemical Co.Ltd<br>
                    Employee Information
                    <div id="title" style="font-size: 18px; font-weight: bold; font-family: 'Times New Roman', Times, serif;"></div>
                  </p>
                </td>
                <td colspan="2">
                  <img src="" class="text-right" style="width: 120px; height: 120px;" id="imgemp" alt="employee">
                </td>
              </tr>
              <tr><td colspan="6"></td></tr>
              <tr>
                <td style="font-weight: bold;color: black;">Employee ID:</td>
                <td id="emp_eid" colspan="2"></td>
                <td style="font-weight: bold;color: black;">Status:</td>
                <td colspan="2" id="emp_status"></td>
              </tr>
              <tr>
                <td style="font-weight: bold;color: black;">Employee name:</td>
                <td id="emp_mnname" colspan="2"></td>
                <td style="font-weight: bold;color: black;">Phone Number:</td>
                <td id="emp_phone" colspan="2"></td>
              </tr>
              <tr>
                <td style="font-weight: bold;color: black;">Email:</td>
                <td id="emp_email" colspan="2"></td>
                <td style="font-weight: bold;color: black;">Designation:</td>
                <td id="emp_designation" colspan="2"></td>
              </tr>
              <tr>
                <td style="font-weight: bold;color: black;">Basic Salary:</td>
                <td id="emp_salary" colspan="2"></td>
                <td style="font-weight: bold;color: black;">Joining Date:</td>
                <td id="emp_date" colspan="2"></td>
              </tr>
              <tr>
                <td style="font-weight: bold;color: black;">Works Zone:</td>
                <td id="emp_zone" colspan="2"></td>
                <td style="font-weight: bold;color: black;">National ID:</td>
                <td id="emp_national" colspan="2"></td>
              </tr>
              <tr>
                <td style="font-weight: bold;color: black;">Permanent Address:</td>
                <td id="emp_paddress" colspan="2"></td>
                <td style="font-weight: bold;color: black;">Present Address:</td>
                <td id="emp_present" colspan="2"></td>
              </tr>
              <tr>
                <td style="font-weight: bold;color: black;">Description:</td>
                <td id="description_emp" colspan="4"></td>
              </tr>
            </tbody>
          </table>
        </div><!-- printThis -->
      </div><!-- modal-body -->
      <div class="modal-footer">
        <button id="btnPrint" type="button" class="btn btn-default">Print</button>
        <button type="button" class="btn btn-secondary pd-x-20" data-bs-dismiss="modal">Close</button>
      </div>
    </div>
  </div><!-- modal-dialog -->
</div><!-- modal -->

@endsection

@push('script')
<script>
$(".myCheckBoxID").change(function() {
  var edit_id = $(this).attr('id');
  if (this.checked) { updateData(edit_id, 1); } else { updateData(edit_id, 0); }
});

function updateData(edit_id = '', m = '') {
  $.ajax({
    url: "{{ url("/updateEmployeestatus") }}",
    type: 'post',
    data: { "_token": "{{ csrf_token() }}", editid: edit_id, m: m },
    success: function(response) { alert(response); }
  });
}

function datashow(data) {
  document.getElementById("imgemp").src = data.image;
  document.getElementById("emp_mnname").innerHTML = data.name;
  document.getElementById("emp_phone").innerHTML = data.phone;
  document.getElementById("emp_email").innerHTML = data.email;
  document.getElementById("emp_designation").innerHTML = data.designation;
  document.getElementById("emp_salary").innerHTML = data.salary;
  document.getElementById("emp_date").innerHTML = data.joining;
  document.getElementById("emp_zone").innerHTML = data.zone;
  document.getElementById("emp_national").innerHTML = data.nid;
  document.getElementById("emp_paddress").innerHTML = data.permanent;
  document.getElementById("emp_present").innerHTML = data.address;
  document.getElementById("description_emp").innerHTML = data.description;
  $("#emp_eid").html(data.eid);
  if (data.status == 1) {
    $("#emp_status").html('  <span class="badge badge-info" >Active</span>')
  } else {
    $("#emp_status").html('  <span class="badge badge-danger" >Deactive</span>')
  }
}

document.getElementById("btnPrint").onclick = function() {
  printElement(document.getElementById("printThis"));
}

function printElement(elem) {
  var domClone = elem.cloneNode(true);
  var $printSection = document.getElementById("printSection");
  if (!$printSection) {
    var $printSection = document.createElement("div");
    $printSection.id = "printSection";
    document.body.appendChild($printSection);
  }
  $printSection.innerHTML = "";
  $printSection.appendChild(domClone);
  window.print();
}

$(document).ready(function() {
  $('.nav-tabs > li a[title]').tooltip();
  $('a[data-bs-toggle="tab"]').on('show.bs.tab', function(e) {
    var $target = $(e.target);
    if ($target.parent().hasClass('disabled')) { return false; }
  });
  var $active = $('.nav-tabs li>.active');
  $active.parent().next().find('.nav-link').removeClass('disabled');
  nextTab($active);
  $(".next-step").click(function(e) {
    var $active = $('.nav-tabs li>.active');
    $active.parent().next().find('.nav-link').removeClass('disabled');
    nextTab($active);
  });
  $(".prev-step").click(function(e) {
    var $active = $('.nav-tabs li>a.active');
    prevTab($active);
  });
});

function nextTab(elem) { $(elem).parent().next().find('a[data-bs-toggle="tab"]').click(); }
function prevTab(elem) { $(elem).parent().prev().find('a[data-bs-toggle="tab"]').click(); }

function showMyImage(fileInput) {
  var files = fileInput.files;
  for (var i = 0; i < files.length; i++) {
    var file = files[i];
    var imageType = /image.*/;
    if (!file.type.match(imageType)) { continue; }
    var img = document.getElementById("thumbnil");
    img.file = file;
    var reader = new FileReader();
    reader.onload = (function(aImg) { return function(e) { aImg.src = e.target.result; }; })(img);
    reader.readAsDataURL(file);
  }
}

function dataedit(data) {
  document.getElementById('name').value = data.name;
  document.getElementById('phone').value = data.phone;
  document.getElementById('address').value = data.address;
  document.getElementById('salary').value = data.salary;
  document.getElementById('zone').value = data.zone;
  document.getElementById('cid').value = data.id;
  $("#position option[value='"+data.designation+"']").attr("selected", "selected");
}
</script>
@endpush
