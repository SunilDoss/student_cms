@extends('layouts.app')

@section('content')
<div class="card">
    <div class="card-header">
        <h4 class="float-start mb-0">Students List</h4>
        <a href="{{ route('students.create') }}" class="btn btn-primary float-end">Add Student</a>
    </div>
    <div class="card-body">
        <div class="row mb-3">
            <div class="col-md-3">
                <select id="filterCourse" class="form-select">
                    <option value="">All Courses</option>
                    @foreach($courses as $c)
                        <option value="{{ $c->id }}">{{ $c->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <select id="filterStatus" class="form-select">
                    <option value="">All Status</option>
                    <option value="pending">Pending</option>
                    <option value="approved">Approved</option>
                    <option value="rejected">Rejected</option>
                </select>
            </div>
            <div class="col-md-2">
                <input type="date" id="from" class="form-control" placeholder="From">
            </div>
            <div class="col-md-2">
                <input type="date" id="to" class="form-control" placeholder="To">
            </div>
            <div class="col-md-3">
                <input id="filterVillage" class="form-control" placeholder="Village">
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-striped table-bordered" id="studentsTable" style="width:100%">
                <thead>
                    <tr>
                        <th width="15%">Name</th>
                        <th width="12%">Mobile</th>
                        <th width="15%">Course</th>
                        <th width="15%">Villages</th>
                        <th width="15%">Addresses</th>
                        <th width="8%">Reg Date</th>
                        <th width="8%">Status</th>
                        <th width="12%">Actions</th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>
</div>

@include('students.reject_modal')
@endsection

@section('scripts')
<script>
$(function(){
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    let table = $('#studentsTable').DataTable({
        processing: true,
        serverSide: true,
        responsive: true,
        pageLength: 10,
        order: [[5, 'desc']], // Order by registration date desc
        scrollX: true,        // Enable horizontal scroll
        searching: true,      // Enable search
        ajax: {
            url: '{{ route("students.filter") }}',
            data: function(d) {
                d.course_id = $('#filterCourse').val();
                d.status = $('#filterStatus').val();
                d.from = $('#from').val();
                d.to = $('#to').val();
                d.village = $('#filterVillage').val();
                d.search = d.search.value; // Add search term to request
            }
        },
        columns: [
            {data: 'name', name: 'name', width: '15%'},
            {data: 'mobile', name: 'mobile', width: '12%'},
            {data: 'course_name', name: 'course.name', width: '15%'},
            {data: 'villages_list', name: 'addresses.village', width: '15%'},
            {data: 'addresses_list', name: 'addresses.address', width: '15%'},
            {data: 'registration_date', name: 'registration_date', width: '8%'},
            {data: 'status', name: 'status', width: '8%', orderable: false},
            {data: 'actions', width: '12%', orderable: false, searchable: false}
        ],
        columnDefs: [
            {
                targets: [3, 4],
                render: function(data, type, row) {
                    if (type === 'display' && data && data.length > 30) {
                        return `<span title="${data}" data-bs-toggle="tooltip">${data.substr(0, 30)}...</span>`;
                    }
                    return data;
                }
            }
        ],
        drawCallback: function() {
            // Reinitialize tooltips after table redraw
            $('[data-bs-toggle="tooltip"]').tooltip();
        }
    });

    // Refresh on filter change
    $('#filterCourse, #filterStatus, #from, #to, #filterVillage').on('change', function(){
        table.ajax.reload();
    });

    // Handle Approve
    $(document).on('click', '.approveBtn', function(e) {
        e.preventDefault();
        if(!confirm('Are you sure you want to approve this student?')) return;

        let studentId = $(this).data('id');
        $.ajax({
            url: `/admin/students/${studentId}/approve`,
            type: 'POST',
            success: function(response) {
                if(response.success) {
                    alert(response.message);
                    table.ajax.reload();
                }
            },
            error: function(xhr) {
                alert('Error: ' + (xhr.responseJSON?.message || 'Something went wrong'));
            }
        });
    });

    // Handle Reject
    $(document).on('click', '.rejectBtn', function(e) {
        e.preventDefault();
        let studentId = $(this).data('id');
        $('#rejectStudentId').val(studentId);
        $('#rejectRemark').val('');
        $('#rejectModal').modal('show');
    });

    // Submit Rejection
    $('#confirmReject').click(function() {
        let studentId = $('#rejectStudentId').val();
        let remark = $('#rejectRemark').val();

        if(!remark) {
            alert('Please provide rejection remarks');
            return;
        }

        $.ajax({
            url: `/admin/students/${studentId}/reject`,
            type: 'POST',
            data: { remark: remark },
            success: function(response) {
                if(response.success) {
                    $('#rejectModal').modal('hide');
                    alert(response.message);
                    table.ajax.reload();
                }
            },
            error: function(xhr) {
                alert('Error: ' + (xhr.responseJSON?.message || 'Something went wrong'));
            }
        });
    });
});
</script>
@endsection
