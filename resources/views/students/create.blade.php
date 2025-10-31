@extends('layouts.app')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h4 class="mb-0">Register Student</h4>
        <a href="{{ route('students.index') }}" class="btn btn-secondary">Back to List</a>
    </div>
    <div class="card-body">
        <!-- Error Alert -->
        <div id="errorAlert" class="alert alert-danger" style="display: none;">
            <h6 class="alert-heading">Please fix the following errors:</h6>
            <ul class="mb-0"></ul>
        </div>

        <form id="studentForm" method="POST" action="{{ route('students.store') }}">
            @csrf
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Name <span class="text-danger">*</span></label>
                    <input type="text" name="name" class="form-control" required 
                           data-bs-toggle="tooltip" title="Enter student's full name">
                    <div class="invalid-feedback"></div>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control"
                           data-bs-toggle="tooltip" title="Must be unique if provided">
                    <div class="invalid-feedback"></div>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Mobile <span class="text-danger">*</span></label>
                    <input type="text" name="mobile" class="form-control" required
                           data-bs-toggle="tooltip" title="Must be unique, minimum 10 digits">
                    <div class="invalid-feedback"></div>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Course <span class="text-danger">*</span></label>
                    <select name="course_id" class="form-select" required>
                        <option value="">-- Select Course --</option>
                        @foreach($courses as $c)
                            <option value="{{ $c->id }}" data-duration="{{ $c->duration }}" 
                                    data-fees="{{ $c->fees }}">{{ $c->name }}</option>
                        @endforeach
                    </select>
                    <div class="invalid-feedback"></div>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Registration Date <span class="text-danger">*</span></label>
                    <input type="date" name="registration_date" class="form-control" required
                           max="{{ date('Y-m-d') }}">
                    <div class="invalid-feedback"></div>
                </div>
            </div>

            <div class="card mb-3">
                <div class="card-header">
                    Addresses
                    <button type="button" class="btn btn-sm btn-secondary float-end" id="addAddress">
                        Add More
                    </button>
                </div>
                <div class="card-body" id="addressContainer">
                    <div class="row address-row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Village <span class="text-danger">*</span></label>
                            <input type="text" name="village[]" class="form-control" required>
                            <div class="invalid-feedback"></div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Address <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <input type="text" name="address[]" class="form-control" required>
                                <button type="button" class="btn btn-danger remove-address">×</button>
                            </div>
                            <div class="invalid-feedback"></div>
                        </div>
                    </div>
                </div>
            </div>

            <button type="submit" class="btn btn-primary">Register Student</button>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
$(function(){
    // Initialize tooltips
    $('[data-bs-toggle="tooltip"]').tooltip();

    // Reset validation errors
    function resetValidationErrors() {
        $('#errorAlert').hide().find('ul').empty();
        $('.is-invalid').removeClass('is-invalid');
        $('.invalid-feedback').empty();
    }

    // Display validation errors
    function displayValidationErrors(errors) {
        let errorList = $('#errorAlert ul');
        errorList.empty();
        
        // Convert errors object if needed
        if (Array.isArray(errors)) {
            let temp = {};
            errors.forEach(error => {
                temp[error.field] = error.message;
            });
            errors = temp;
        }

        Object.keys(errors).forEach(field => {
            let message = errors[field];
            if (Array.isArray(message)) message = message[0];

            // Add to summary
            errorList.append(`<li>${message}</li>`);

            // Handle array fields
            if (field.includes('.')) {
                let [name, index] = field.split('.');
                $(`[name="${name}[]"]`).eq(index)
                    .addClass('is-invalid')
                    .siblings('.invalid-feedback')
                    .text(message);
            } else {
                // Regular fields
                $(`[name="${field}"]`)
                    .addClass('is-invalid')
                    .siblings('.invalid-feedback')
                    .text(message);
            }
        });

        $('#errorAlert').show();
        
        // Scroll to top of form where errors are displayed
        $('html, body').animate({
            scrollTop: $('#errorAlert').offset().top - 100
        }, 200);
    }

    // Add more addresses
    $('#addAddress').click(function() {
        let newRow = $('.address-row').first().clone();
        newRow.find('input').val('').removeClass('is-invalid');
        newRow.find('.invalid-feedback').empty();
        $('#addressContainer').append(newRow);
    });

    // Remove address row
    $(document).on('click', '.remove-address', function() {
        if($('.address-row').length > 1) {
            $(this).closest('.address-row').remove();
        }
    });

    // Form submission
    $('#studentForm').on('submit', function(e) {
        e.preventDefault();
        resetValidationErrors();
        
        $.ajax({
            url: $(this).attr('action'),
            method: 'POST',
            data: $(this).serialize(),
            success: function(response) {
                if(response.success) {
                    alert(response.message);
                    window.location.href = '{{ route("students.index") }}';
                }
            },
            error: function(xhr) {
                if (xhr.status === 422) {
                    let response = xhr.responseJSON;
                    if (response.errors) {
                        displayValidationErrors(response.errors);
                    } else {
                        alert(response.message || 'Validation failed');
                    }
                } else {
                    alert('Error: ' + (xhr.responseJSON?.message || 'Something went wrong'));
                }
            }
        });
    });

    // Course selection handling
    $('select[name="course_id"]').change(function() {
        let option = $(this).find('option:selected');
        if(option.val()) {
            $('#courseDuration').text(option.data('duration'));
            $('#courseFees').text(option.data('fees'));
        }
    });
});
</script>
@endsection
