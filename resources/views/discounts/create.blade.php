@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold text-primary">Create Discount</h6>
                    <a href="{{ route('discounts.index') }}" class="btn btn-secondary btn-sm">
                        <i class="fas fa-arrow-left fa-sm me-1"></i> Back
                    </a>
                </div>
                <div class="card-body">
                    <form id="discount-form">
                        @csrf
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="discount_type" class="form-label">Discount Type</label>
                                <input type="text" name="discount_type" id="discount_type" class="form-control" placeholder="e.g., percentage, fixed" required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="discount_name" class="form-label">Discount Name</label>
                                <input type="text" name="discount_name" id="discount_name" class="form-control" required>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="value" class="form-label">Value</label>
                                <input type="number" name="value" id="value" class="form-control" step="0.01" min="0" required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="status" class="form-label">Status</label>
                                <select name="status" id="status" class="form-control" required>
                                    <option value="active">Active</option>
                                    <option value="inactive">Inactive</option>
                                </select>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="start_date" class="form-label">Start Date</label>
                                <input type="date" name="start_date" id="start_date" class="form-control">
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="end_date" class="form-label">End Date</label>
                                <input type="date" name="end_date" id="end_date" class="form-control">
                            </div>
                        </div>

                        <div class="mt-4 text-end">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save fa-sm me-1"></i> Save Discount
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    $('#discount-form').on('submit', function(e) {
        e.preventDefault();
        $.ajax({
            url: '{{ route('discounts.store') }}',
            type: 'POST',
            data: $(this).serialize(),
            success: function(response) {
                alert(response.message);
                window.location.href = '{{ route('discounts.index') }}';
            },
            error: function(xhr) {
                const errors = xhr.responseJSON?.errors;
                if (errors) {
                    alert(Object.values(errors).flat().join('\n'));
                    return;
                }
                alert('Error: ' + (xhr.responseJSON?.message || 'Unable to create discount'));
            }
        });
    });
</script>
@endsection