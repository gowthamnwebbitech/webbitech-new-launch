@extends('layouts.dashboard')

@section('content')

<!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
      <div class="container-full">
        <!-- Content Header (Page header) -->
        <div class="content-header">
            <div class="d-flex align-items-center">
                <div class="me-auto">
                    <h3 class="page-title">Career</h3>
                    <div class="d-inline-block align-items-center">
                        <nav>
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="{{ route('admin.index') }}"><i class="mdi mdi-home-outline"></i></a></li>
                                <li class="breadcrumb-item" aria-current="page">Career</li>
                                <!-- <li class="breadcrumb-item active" aria-current="page">View</li> -->
                            </ol>
                        </nav>
                    </div>
                </div>
                
            </div>
        </div>

        <!-- Main content -->
        <section class="content">
          <div class="row">

            <div class="col-12">

             <div class="box">
                @include('layouts.flash-message')
                <!-- /.box-header -->
                <div class="box-body">
                    <div class="row mb-3">
                        <div class="col-md-9">
                            <!-- Tabs -->
                            <ul class="nav nav-tabs" id="careerTabs" role="tablist">
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link btn-primary active" id="careers-tab" data-bs-toggle="tab" data-bs-target="#careers" type="button" role="tab">
                                        Careers
                                    </button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link btn-info" id="enquiries-tab" data-bs-toggle="tab" data-bs-target="#enquiries" type="button" role="tab">
                                        Career Enquiries
                                    </button>
                                </li>
                            </ul>
                        </div>
                        <div class="col-md-3 text-end">
                            <!-- Add Career Button -->
                            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modal-default">
                                Add Career
                            </button>
                        </div>
                    </div>
                    <div class="tab-content" id="careerTabsContent">
                        <div class="tab-pane fade show active" id="careers" role="tabpanel">
                            <div class="table-responsive">
                            <table id="example1" class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th>S No</th>
                                        <th>Job Name</th>
                                        <th>Salary</th>
                                        <th>Experience</th>
                                        <th>Location</th>
                                        <th>Job Type</th>
                                        <th>Time Type</th>
                                        <th>Status</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @if($client_details)
                                    @foreach($client_details as $key => $value)
                                    <tr>
                                        <td>{{ $key + 1}}</td>
                                        <td>{{ $value->name ?? '' }}</td>
                                        <td>{{ $value->salary ?? '' }}</td>
                                        <td>{{ $value->experience ?? '' }}</td>
                                        <td>{{ $value->location ?? '' }}</td>
                                        <td>{{ $value->job_type ?? '' }}</td>
                                        <td>{{ $value->time_type ?? '' }}</td>
                                        <td>{{ $value->status }}</td>
                                        <td>
                                            <a onclick="ViewTaskModel('{{ $value->id }}')" class="btn btn-primary" style="padding: 4px 12px;margin: 0px 4px;"><i class="ion ion-edit text-white"></i></a>
                                            <a href="{{ route('admin.careers.delete', $value->id) }}" class="btn btn-danger" style="padding: 4px 12px;margin: 0px 4px;"><i class="ti-trash text-white"></i></a>
                                        </td>
                                    </tr>
                                    @endforeach
                                    @endif
                                </tbody>
                            </table>
                            </div>
                        </div>
                        <div class="tab-pane fade" id="enquiries" role="tabpanel">
                            <div class="table-responsive">
                                <table id="example2" class="table table-bordered table-striped">
                                    <thead>
                                        <tr>
                                            <th>S No</th>
                                            <th>Job Name</th>
                                            <th>Name</th>
                                            <th>Phone</th>
                                            <th>Email</th>
                                            <th>City</th>
                                            <th>File</th>
                                            <th>Applied At</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @if($career_enquiries)
                                            @foreach($career_enquiries as $key => $value)
                                            <tr>
                                                <td>{{ $key + 1}}</td>
                                                <td>{{ $value->career->name ?? ''}}</td>
                                                <td>{{ $value->name }}</td>
                                                <td>{{ $value->phone }}</td>
                                                <td>{{ $value->email }}</td>
                                                <td>{{ $value->city }}</td>
                                                <td>
                                                    @if($value->file)
                                                        <a href="{{ asset('public/' . $value->file) }}" class="btn btn-sm btn-outline-primary" download>
                                                            <i class="fas fa-file-download"></i> Download
                                                        </a>
                                                    @else
                                                        <span class="text-muted">No File</span>
                                                    @endif
                                                </td>
                                                <td>{{ date('d-m-Y H:m:s',strtotime($value->created_at)) }}</td>
                                                <td>
                                                    {{-- <a onclick="ViewTaskModel('{{ $value->id }}')" class="btn btn-primary" style="padding: 4px 12px;margin: 0px 4px;"><i class="ion ion-edit text-white"></i></a> --}}
                                                    <a href="{{ route('admin.careers.enquiry.delete', $value->id) }}" class="btn btn-danger" style="padding: 4px 12px;margin: 0px 4px;"><i class="ti-trash text-white"></i></a>
                                                </td>
                                            </tr>
                                            @endforeach
                                        @endif
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- /.box-body -->
              </div>
              <!-- /.box -->

            </div>
            <!-- /.col -->
          </div>
          <!-- /.row -->
        </section>
        <!-- /.content -->
      
      </div>
  </div>
  
  <!-- /.content-wrapper -->
  <div class="modal fade" id="modal-default">
      <div class="modal-dialog" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <h4 class="modal-title">Career</h4>
            <span class="btn-close" data-bs-dismiss="modal" aria-label="Close"></span>
          </div>
          <div class="modal-body">
            
            <form class="form" action="{{ route('admin.careers.store') }}" method="post">
            @csrf
            <input type="hidden" name="conference_id" id="conference_id">

            <div class="col-md-12">
                <div class="form-group">
                    <label class="form-label">Name</label>
                    <div class="input-group mb-3">
                        <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" placeholder="Name" value="{{ old('name') }}" required>
                        <!-- <span class="input-group-text"><i class="ti-user"></i></span> -->
                    </div>
                    @error('name')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>
            </div>

            <div class="col-md-12">
                <div class="form-group">
                    <label class="form-label">Salary</label>
                    <div class="input-group mb-3">
                        <input type="text" class="form-control @error('salary') is-invalid @enderror" id="salary" name="salary" placeholder="Salary" value="{{ old('salary') }}" required>
                        <!-- <span class="input-group-text"><i class="ti-user"></i></span> -->
                    </div>
                    @error('salary')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>
            </div>

            <div class="col-md-12">
                <div class="form-group">
                    <label class="form-label">Experience</label>
                    <div class="input-group mb-3">
                        <input type="text" class="form-control @error('experience') is-invalid @enderror" id="experience" name="experience" placeholder="Experience" value="{{ old('experience') }}" required>
                        <!-- <span class="input-group-text"><i class="ti-user"></i></span> -->
                    </div>
                    @error('experience')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>
            </div>

            <div class="col-md-12">
                <div class="form-group">
                    <label class="form-label">Location</label>
                    <div class="input-group mb-3">
                        <input type="text" class="form-control @error('location') is-invalid @enderror" id="location" name="location" placeholder="Location" value="{{ old('location') }}" required>
                        <!-- <span class="input-group-text"><i class="ti-user"></i></span> -->
                    </div>
                    @error('location')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>
            </div>

            <div class="col-md-12">
                <div class="form-group">
                    <label class="form-label">Job Type</label>
                    <div class="input-group mb-3">
                        <select name="job_type" class="form-control" id="job_type">
                            <option value="Onsite">Onsite</option>
                            <option value="Work from home">Work from home</option>
                            <option value="Hybrid">Hybrid</option>
                        </select>
                        <!-- <span class="input-group-text"><i class="ti-user"></i></span> -->
                    </div>
                    @error('job_type')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>
            </div>

            <div class="col-md-12">
                <div class="form-group">
                    <label class="form-label">Time Type</label>
                    <div class="input-group mb-3">
                        <select name="time_type" class="form-control" id="time_type">
                            <option value="Full Time">Full Time</option>
                            <option value="Part Time">Part Time</option>
                        </select>
                    </div>
                    @error('time_type')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>
            </div>

            <div class="col-md-12">
                <div class="form-group">
                    <label class="form-label">Status</label>
                    <div class="input-group mb-3">
                        <select name="fld_status" class="form-control" id="fld_status">
                            <option value="Active">Active</option>
                            <option value="In Active">In Active</option>
                        </select>
                        <!-- <span class="input-group-text"><i class="ti-user"></i></span> -->
                    </div>
                    @error('fld_status')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>
            </div>

            <div class="col-md-12">
                <div class="box-footer text-end">
                    <input type="submit" name="submit" class="btn btn-primary" value="Submit">
                </div> 
            </div>
            </form>

          </div>
          
        </div>
        <!-- /.modal-content -->
      </div>
      <!-- /.modal-dialog -->
  </div>
  <script src="<?php echo url('');?>/public/admin_assets/js/vendors.min.js"></script>
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
  <script type="text/javascript">
    function ViewTaskModel(ref) {
        var ele = ref;
        // alert(ele);
        $.ajax({
            url: '{{ route('admin.careers.edit') }}',
            method: "POST",
            data: {
                _token: '{{ csrf_token() }}', 
                id: ele
            },
            success: function (response) {
                console.log(response);
                $("#conference_id").val(response.conference_id);
                $("#name").val(response.name);
                $("#salary").val(response.salary);
                $("#experience").val(response.experience);
                $("#location").val(response.location);
                $("#job_type").val(response.job_type);
                $("#job_type option[value='"+response.job_type+"']").attr("selected","selected");
                $("#time_type option[value='"+response.time_type+"']").attr("selected","selected");
                $("#fld_status option[value='"+response.fld_status+"']").attr("selected","selected");
                $('#modal-default').modal('show');
            }
        });
    }
  </script>
@endsection