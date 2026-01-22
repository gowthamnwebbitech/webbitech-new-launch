@extends('layouts.dashboard')

@section('content')
<style>
    input[type="checkbox"] {
        opacity: 1 !important;
        position: static !important;
    }
    .custom-checkbox {
    opacity: 1 !important;
    position: static !important;
}
.dataTables_length{
    margin-left:150px;
}
.dataTables_wrapper .row .col-sm-12 .dataTables_length{
    display:none;
}
.dataTables_wrapper .row .col-sm-12 .dataTables_filter{
    display:none;
}
</style>

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <div class="container-full">
        <!-- Content Header (Page header) -->
        <div class="content-header">
            <div class="d-flex align-items-center">
                <div class="me-auto">
                    <h3 class="page-title">Landing Page Data</h3>
                    <div class="d-inline-block align-items-center">
                        <nav>
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="{{ route('admin.index') }}"><i class="mdi mdi-home-outline"></i></a></li>
                                <li class="breadcrumb-item" aria-current="page">Landing Page Data</li>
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

                        <div class="box-body">
                                    <label for="statusFilter" class="me-2">Filter by Status:</label>
                            <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
                                <form method="GET" action="{{ route('admin.landing.page.view') }}" class="mb-3 d-flex align-items-center">
                                    <select name="status" id="statusFilter" class="form-select me-2" style="width: 200px;">
                                        <option value="">-- All Statuses --</option>
                                        <option value="Phone Not Pick" {{ request('status') == 'Phone Not Pick' ? 'selected' : '' }}>Phone Not Pick</option>
                                        <option value="Interested" {{ request('status') == 'Interested' ? 'selected' : '' }}>Interested</option>
                                        <option value="In Future" {{ request('status') == 'In Future' ? 'selected' : '' }}>In Future</option>
                                        <option value="Not Interested" {{ request('status') == 'Not Interested' ? 'selected' : '' }}>Not Interested</option>
                                        <option value="Closed" {{ request('status') == 'Closed' ? 'selected' : '' }}>Closed</option>
                                    </select>
                                    <input type="submit" class="btn btn-info" value="Filter">
                                    <a href="{{ route('admin.landing.page.view') }}" class="btn btn-secondary ms-2">Reset</a>
                                </form>

                                <input type="button" class="btn btn-success mb-3" id="exportButton" value="Export to Excel">

                            </div>
                                <form action="{{ route('admin.landing.page.delete.multiple') }}" method="POST" id="bulk-delete-form">
                                @csrf
                            
                                <div class="mb-3" id="selected-delete">
                                    <input type="submit" class="btn btn-danger" value="Delete Selected" onclick="return confirm('Delete selected records?')">
                                </div>
                                <div class="table-responsive">
                                      
                                    <table id="example1" class="table table-bordered table-striped">
                                        <thead>
                                            <tr>
                                                <th><input type="checkbox" id="checkAll"></th>
                                                <th>S No</th>
                                                <th style="width:150px">Date & Time</th>
                                                <th>Name</th>
                                                <th>Email</th>
                                                <th>Phone</th>
                                                <th style="width:180px">Message</th>
                                                <th style="width:180px">Website Type</th>
                                                <th>Verified</th>
                                                <th style="width:120px;">Status</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @if ($get_details)
                                                @foreach ($get_details as $key => $value)
                                                    <tr>
                                                        <td>
                                                            <input class="checkbox-item custom-checkbox" type="checkbox" name="ids[]" value="{{ $value->id }}">
                                                        </td>
                                                        <td>{{ $key + 1 }}</td>
                                                        <td>{{ $value->created_at }}</td>
                                                        <td>{{ $value->name }}</td>
                                                        <td>{{ $value->email }}</td>
                                                        <td>{{ $value->phone }}</td>
                                                        <td>{{ $value->description }}</td>
                                                        <td>{{ $value->website_type }}</td>
                                                        <td align="center">
                                                            @if ($value->verified)
                                                                <i class="bi bi-check-circle-fill text-success"></i>
                                                            @else
                                                                <i class="bi bi-x-circle-fill text-danger"></i>
                                                            @endif
                                                        </td>
                                                        <td style="text-align: center;">
                                                            <?php echo ucfirst($value->status);?>
                                                        </td>
                                                        <td>
                                                            <div class="d-flex align-items-center gap-2">
                                                                <a href="javascript:void(0);" 
                                                                   class="btn btn-primary btn-sm open-status-modal" 
                                                                   data-id="{{ $value->id }}"
                                                                   data-phone="{{ $value->phone }}"
                                                                   style="padding: 4px 12px;">
                                                                    <i class="ti-pencil text-white"></i>
                                                                </a>
                                                        
                                                                <a href="{{ route('admin.landing.page.delete', $value->id) }}"
                                                                   class="btn btn-danger btn-sm"
                                                                   onclick="return confirm('Are you sure?')"
                                                                   style="padding: 4px 12px;">
                                                                    <i class="ti-trash text-white"></i>
                                                                </a>
                                                            </div>
                                                        </td>

                                                    </tr>
                                                @endforeach
                                            @endif
                                        </tbody>
                                    </table>
                                </div>
                            </form>
                        </div>
                    </div>

                </div>
            </div>
        </section>
    </div>
</div>

<script src="{{ url('admin_assets/js/vendors.min.js') }}"></script>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>
<script>
    $(document).ready(function () {
        // Check all checkbox functionality
        $('#checkAll').on('click', function () {
            $('.checkbox-item').prop('checked', this.checked);
        });

        // Initialize DataTable
        $('#example1').DataTable({
            "pageLength": 50,
            "lengthMenu": [ [50, 100, 150, -1], [50, 100, 150, "All"] ],
            "ordering": false, // optional: disable ordering if needed
            "columnDefs": [
                { "orderable": false, "targets": [0, 9] } // Disable sorting on checkbox & action columns
            ]
        });
    });
</script>

<script>
    document.getElementById('exportButton').addEventListener('click', function () {
        // Get the table
        var table = document.getElementById('example1');

        // Convert table to workbook
        var wb = XLSX.utils.table_to_book(table, { sheet: "LandingPageData" });

        // Export workbook
        XLSX.writeFile(wb, 'landing-page-data.xlsx');
    });
</script>

<!-- Status Update Modal -->
<div class="modal fade" id="statusModal" tabindex="-1" aria-labelledby="statusModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <form action="{{ route('admin.landing.page.update.status') }}" method="POST" id="statusForm">
            @csrf
            <input type="hidden" name="id" id="recordId">

            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Update Status</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label>Status</label>
                        <select class="form-control" name="status" required>
                            <option value="">-- Select Status --</option>
                            <option value="Phone Not Pick">Phone Not Pick</option>
                            <option value="Interested">Interested</option>
                            <option value="In Future">In Future</option>
                            <option value="Not Interested">Not Interested</option>
                            <option value="Closed">Closed</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary">Update</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
$(document).on('click', '.open-status-modal', function () {
    var id = $(this).data('id');
    $('#recordId').val(id);
    $('#statusModal').modal('show');
});

    $(document).ready(function () {
        $('#checkAll').on('click', function () {
            $('.checkbox-item').prop('checked', this.checked);
        });
    });
</script>

@endsection
