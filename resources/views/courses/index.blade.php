@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h4 class="mb-0">Courses</h4>
            </div>
            <div class="card-body">
                <table class="table table-striped" id="coursesTable">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Duration</th>
                            <th>Fees</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                    @foreach($courses as $c)
                        <tr id="course-{{ $c->id }}">
                            <td class="course-data">{{ $c->name }}</td>
                            <td class="course-data">{{ $c->duration }}</td>
                            <td class="course-data">{{ $c->fees }}</td>
                            <td class="course-data">
                                <span class="badge bg-{{ $c->is_active ? 'success' : 'danger' }}">
                                    {{ $c->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </td>
                            <td>
                                <button class="btn btn-sm btn-primary edit-course" 
                                    data-id="{{ $c->id }}"
                                    data-name="{{ $c->name }}"
                                    data-duration="{{ $c->duration }}"
                                    data-fees="{{ $c->fees }}"
                                    data-status="{{ $c->is_active }}">
                                    Edit
                                </button>
                                <button type="button" class="btn btn-sm btn-danger delete-course" 
                                    data-id="{{ $c->id }}">Delete</button>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card" id="courseForm">
            <div class="card-header">
                <h4 class="mb-0" id="formTitle">Add Course</h4>
            </div>
            <div class="card-body">
                <form id="saveCourseForm" method="POST" action="{{ route('courses.store') }}">
                    @csrf
                    <input type="hidden" name="_method" value="POST">
                    <input type="hidden" name="course_id" id="course_id">
                    
                    <div class="mb-3">
                        <label class="form-label">Course Name</label>
                        <input name="name" id="name" class="form-control" minlength="3" required>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Duration</label>
                        <input name="duration" id="duration" class="form-control" minlength="3" required>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Fees</label>
                        <input name="fees" id="fees" type="number" step="0.01" min="0" class="form-control" required>
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="mb-3">
                        <label class="form-check">
                            <input type="checkbox" name="is_active" id="is_active" value="1" checked class="form-check-input">
                            Active
                        </label>
                    </div>
                    <button type="submit" class="btn btn-primary">Save</button>
                    <button type="button" class="btn btn-secondary" id="cancelEdit" style="display:none">Cancel</button>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script>
$(function(){
    // Add CSRF token to all AJAX requests
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    // Function to reset form errors
    function resetFormErrors() {
        $('.is-invalid').removeClass('is-invalid');
        $('.invalid-feedback').empty();
    }

    // Function to display form errors
    function displayErrors(errors) {
        Object.keys(errors).forEach(field => {
            $(`#${field}`).addClass('is-invalid')
                         .siblings('.invalid-feedback')
                         .text(errors[field][0]);
        });
    }

    // Delete course
    $('.delete-course').click(function(){
        if(!confirm('Are you sure you want to delete this course?')) return;
        
        let id = $(this).data('id');
        $.ajax({
            url: '/courses/' + id,
            method: 'DELETE',
            success: function(response){
                if(response.success){
                    alert(response.message);
                    $('#course-' + id).remove();
                }
            },
            error: function(xhr){
                alert('Error: ' + xhr.responseJSON.message);
            }
        });
    });

    // Edit course
    $('.edit-course').click(function(){
        resetFormErrors();
        let id = $(this).data('id');
        $('#course_id').val(id);
        $('#name').val($(this).data('name'));
        $('#duration').val($(this).data('duration'));
        $('#fees').val($(this).data('fees'));
        $('#is_active').prop('checked', $(this).data('status') == 1);
        
        $('#formTitle').text('Edit Course');
        $('#saveCourseForm').attr('action', '/courses/' + id);
        $('input[name="_method"]').val('PUT');
        $('#cancelEdit').show();
    });

    // Cancel edit
    $('#cancelEdit').click(function(){
        resetFormErrors();
        $('#saveCourseForm')[0].reset();
        $('#course_id').val('');
        $('#formTitle').text('Add Course');
        $('#saveCourseForm').attr('action', '{{ route('courses.store') }}');
        $('input[name="_method"]').val('POST');
        $(this).hide();
    });

    // Form submission
    $('#saveCourseForm').submit(function(e){
        e.preventDefault();
        resetFormErrors();
        
        let form = $(this);
        $.ajax({
            url: form.attr('action'),
            method: $('input[name="_method"]').val(),
            data: form.serialize(),
            success: function(response){
                if(response.success){
                    alert(response.message);
                    window.location.reload();
                }
            },
            error: function(xhr){
                if(xhr.status === 422) {
                    displayErrors(xhr.responseJSON.errors);
                } else {
                    alert('Error: ' + xhr.responseJSON.message);
                }
            }
        });
    });
});
</script>
@endsection
