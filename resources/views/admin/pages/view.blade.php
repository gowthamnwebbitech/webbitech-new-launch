@extends('layouts.dashboard')

@section('content')

<!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
      <div class="container-full">
        <!-- Content Header (Page header) -->
        <div class="content-header">
            <div class="d-flex align-items-center">
                <div class="me-auto">
                    <h3 class="page-title">Pages</h3>
                    <div class="d-inline-block align-items-center">
                        <nav>
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="{{ route('home') }}"><i class="mdi mdi-home-outline"></i></a></li>
                                <li class="breadcrumb-item" aria-current="page">Pages</li>
                                <li class="breadcrumb-item active" aria-current="page">View</li>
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
                    <form action="{{ route('admin.pages.bulk.store') }}" method="post" enctype="multipart/form-data">
                    @csrf
                    <div class="row" style="margin-bottom: 10px;">
                        
                        <div class="col-md-3" id="input_file_col" style="display: none;">
                            <div class="form-group">
                                <div class="input-group mb-3">
                                    <input type="file" class="form-control @error('bulk_upoad_file') is-invalid @enderror" id="bulk_upoad_file" name="bulk_upoad_file" placeholder="Email Address" value="{{ old('email') }}" required>
                                    <!-- <span class="input-group-text"><i class="ti-user"></i></span> -->
                                </div>
                                <a href="<?php echo url('');?>/public/admin_assets/images/page_bulk_uploads.xlsx" download>Download Sample File</a>
                                @error('bulk_upoad_file')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-3" id="button_col" style="display: none;">
                            <input type="submit" name="submit" class="btn btn-primary" value="Submit">
                        </div>
                        <div class="col-md-3" id="bul_upload_col">
                            <span class="btn btn-primary-light btn-sm" id="bulk_upload" onclick="BulkCheck()">
                                Bulk Upload
                            </span>
                        </div>
                    </div>
                    </form>
                    <div class="row mb-3 align-items-center">
                        <div class="col-md-6">
                            <a href="{{ route('admin.pages.download') }}" class="btn btn-success btn-sm">
                                Download
                            </a>
                        </div>
                        <div class="col-md-6 text-md-end d-flex justify-content-end gap-2">
                            <a href="{{ route('admin.download-sitemap') }}" class="btn btn-sm btn-outline-primary ">
                                Download Sitemap
                            </a>
                            <a href="{{ route('admin.pages.create') }}" class="btn btn-outline-primary btn-sm">
                                Add Page
                            </a>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-2">
                        </div>
                        <div class="col-md-8"></div>
                        <div class="col-md-2">
                            <input type="text" name="text_value_search" id="text_value_search" class="form-control" onkeyup="text_value_search()" style="margin-bottom: 10px;">
                        </div>
                    </div>
                    
                    <div class="table-responsive" style="overflow-x: hidden !important;">
                      <table id="example_render" class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>S.No</th>
                                <th>Page ID</th>
                                <th>Location</th>
                                <th>Category</th>
                                <th>Name</th>
                                <th>Url Slug</th>
                                <th>Image</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if($dynamic_pages)
                            @foreach($dynamic_pages as $key => $value)
                            <tr>
                                <td>{{ $key + 1 }}</td>
                                <td>{{ $value->page_id }}</td>
                                <td>{{ $value->page_category->name ?? '' }}</td>
                                <td>{{ $value->category->name ?? '' }}</td>
                                <td>{{ $value->name }}</td>
                                <td>{{ $value->url_slug }}</td>
                                <td><img src="{{ url('/') }}/public/banner_image/{{ $value->thum_image }}" alt="" style="width: 50px;"></td>
                                <td>{{ $value->status }}</td>
                                <td>
                                    <p style="display: flex;">
                                        <a href="{{ route('admin.pages.edit', $value->id) }}" class="btn btn-primary" style="padding: 4px 12px;margin: 0px 4px;"><i class="ion ion-edit text-white"></i></a>
                                        @if(Auth::user()->user_type == "super_admin")
                                        <a href="{{ route('admin.pages.delete', $value->id) }}" class="btn btn-danger" style="padding: 4px 12px;margin: 0px 4px;"><i class="ti-trash text-white"></i></a>
                                        @endif
                                    </p>
                                </td>
                            </tr>
                            @endforeach
                            @endif
                        </tbody>
                      </table>
                      <style type="text/css">
                          .pagination li a
                          {
                            padding: 6px;
                          }
                      </style>
                      <div class="row gy-4 align-items-center" id="seach_hide" style="margin-top: 30px;">
                            <div class="col-12">
                                {!! $dynamic_pages->withQueryString()->links('pagination::bootstrap-5') !!}
                                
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
    <script type="text/javascript">
        function BulkCheck() {
            $("#input_file_col").show();
            $("#button_col").show();
            $("#bul_upload_col").hide();
        }
        
        function text_value_search()
        {
            var text_value_search = $("#text_value_search").val();
    
            if (text_value_search) {
                $.ajax({
                    url: "{{ route('admin.pages.search') }}",
                    type: "POST",
                    data: {
                        text_value_search: text_value_search,
                        _token: '{{csrf_token()}}'
                    },
                    success: function (response) {
                        
                        if (response.status) 
                        {
                            $("#example_render").html(response.project);
                            $("#seach_hide").hide();
                        }
                    }
                });
            }
    
        }
    
    </script>
@endsection