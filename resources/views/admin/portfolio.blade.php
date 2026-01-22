@extends('layouts.dashboard')

@section('content')

<!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
      <div class="container-full">
        <!-- Content Header (Page header) -->
        <div class="content-header">
            <div class="d-flex align-items-center">
                <div class="me-auto">
                    <h3 class="page-title">PortFolio</h3>
                    <div class="d-inline-block align-items-center">
                        <nav>
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="{{ route('admin.index') }}"><i class="mdi mdi-home-outline"></i></a></li>
                                <li class="breadcrumb-item" aria-current="page">PortFolio</li>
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
                    <form action="" method="post" enctype="multipart/form-data">
                    @csrf
                    <div class="row" style="margin-bottom: 10px;">
                        <div class="col-md-3">
                            <select class="form-control select2 @error('category_id') is-invalid @enderror" id="category_id1" style="width: 100%;" onchange="CategoryChange()">
                                <option value="">Select Category</option>
                                <option value="Web Design" @if($category_id == "Web Design") selected @endif>Web Design</option>
                                <option value="Logo Design" @if($category_id == "Logo Design") selected @endif>Logo Design</option>
                                <option value="Mobile App Design" @if($category_id == "Mobile App Design") selected @endif>Mobile App Design</option>
                                <option value="Brochure Design" @if($category_id == "Brochure Design") selected @endif>Brochure Design</option>
                                <option value="Package Design" @if($category_id == "Package Design") selected @endif>Package Design</option>
                            </select>
                        </div>
                        <div class="col-md-6"></div>
                        <div class="col-md-3">
                            <span class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modal-default" style="float: right;">
                                Add PortFolio
                            </span>
                        </div>
                    </div>
                    </form>
                    <div class="table-responsive">
                      <table id="example1" class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>S No</th>
                                <th>Category</th>
                                <th>Client Name</th>
                                <th>Portfolio Image</th>
                                <th>Link</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if($client_details)
                            @foreach($client_details as $key => $value)
                            <tr>
                                <td>{{ $key + 1}}</td>
                                <td>{{ $value->category_id }}</td>
                                <td>{{ $value->client_name }}</td>
                                <td>
                                    <img src="{{ url('/') }}/public/banner_image/{{ $value->image }}" alt="" style="width: 100px;">
                                </td>
                                <td>{{ $value->link }}</td>
                                <td>{{ $value->status }}</td>
                                <td>
                                    <a onclick="ViewTaskModel('{{ $value->id }}')" class="btn btn-primary" style="padding: 4px 12px;margin: 0px 4px;"><i class="ion ion-edit text-white"></i></a>
                                    <a href="{{ route('admin.portfolio.delete', $value->id) }}" class="btn btn-danger" style="padding: 4px 12px;margin: 0px 4px;"><i class="ti-trash text-white"></i></a>
                                </td>
                            </tr>
                            @endforeach
                            @endif
                        </tbody>
                      </table>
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
  <style type="text/css">
      .theme-primary .select2-container--default.select2-container--open
      {
        z-index: 99999 !important;
      }
  </style>
  <!-- /.content-wrapper -->
  <div class="modal fade" id="modal-default">
      <div class="modal-dialog" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <h4 class="modal-title">PortFolio</h4>
            <span class="btn-close" data-bs-dismiss="modal" aria-label="Close"></span>
          </div>
          <div class="modal-body">
            
            <form class="form" action="{{ route('admin.portfolio.store') }}" method="post" enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="conference_id" id="conference_id">

            <div class="col-md-12">
                <div class="form-group">
                    <label class="form-label">Select Category</label>
                    <div class="input-group mb-3">
                        <select class="form-control @error('category_id') is-invalid @enderror" name="category_id" id="category_id" style="width: 100%;">
                            <option value="">Select Category</option>
                            <option value="Web Design">Web Design</option>
                            <option value="Logo Design">Logo Design</option>
                            <option value="Mobile App Design">Mobile App Design</option>
                            <option value="Brochure Design">Brochure Design</option>
                            <option value="Package Design">Package Design</option>
                        </select>
                    </div>
                    @error('category_id')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>
            </div>
            <div class="col-md-12">
                <div class="form-group">
                    <label class="form-label">Image</label>
                    <div class="input-group mb-3">
                        <input type="file" class="form-control @error('product_image') is-invalid @enderror" id="product_image" name="product_image" placeholder="product_image" value="{{ old('product_image') }}">
                        <!-- <span class="input-group-text"><i class="ti-user"></i></span> -->
                    </div>
                    <input type="hidden" name="old_image" id="old_image">
                    <img src="" alt="" id="image_url" style="width: 100px;">
                    @error('product_image')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>
            </div>

            <div class="col-md-12">
                <div class="form-group">
                    <label class="form-label">Name</label>
                    <div class="input-group mb-3">
                        <input type="text" class="form-control @error('client_name') is-invalid @enderror" id="client_name" name="client_name" placeholder="Name" value="{{ old('client_name') }}">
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
                    <label class="form-label">Link</label>
                    <div class="input-group mb-3">
                        <input type="text" class="form-control @error('link') is-invalid @enderror" id="link" name="link" placeholder="Link" value="{{ old('link') }}">
                    </div>
                    @error('link')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>
            </div>
            
            <div class="col-md-12">
                <div class="form-group">
                    <label class="form-label">Order By</label>
                    <div class="input-group mb-3">
                        <input type="text" class="form-control @error('order_by') is-invalid @enderror" id="order_by" name="order_by" placeholder="order_by" value="{{ old('order_by') }}">
                    </div>
                    @error('order_by')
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
  <?php
    $current_route = Route::currentRouteName();
    ?>
  <script src="<?php echo url('');?>/public/admin_assets/js/vendors.min.js"></script>
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
  <script type="text/javascript">
    function ViewTaskModel(ref) {
        var ele = ref;
        // alert(ele);
        $.ajax({
            url: '{{ route('admin.portfolio.edit') }}',
            method: "POST",
            data: {
                _token: '{{ csrf_token() }}', 
                id: ele
            },
            success: function (response) {
                console.log(response);
                $("#conference_id").val(response.conference_id);
                $("#client_name").val(response.client_name);
                $("#link").val(response.link);
                $("#order_by").val(response.order_by);
                if (response.image) 
                {
                    $('#old_image').val(response.old_image);
                    $('#image_url').attr('src', response.image);
                }
                $("#fld_status option[value='"+response.fld_status+"']").attr("selected","selected");
                $("#category_id option[value='"+response.category_id+"']").attr("selected","selected");
                $('#modal-default').modal('show');
            }
        });
    }
    
    function CategoryChange()
    {
        var expert_search_url   = "{{ route($current_route) }}";
        var category_id1          = $("#category_id1").val();
        
        var str_search_request   = "&category_id="+category_id1;
        
        if(str_search_request){
            window.location.href = expert_search_url + '?' + str_search_request;
        }
    }
  </script>
@endsection