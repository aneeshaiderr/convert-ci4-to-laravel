@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold text-primary">Edit Discount</h6>
                    <a href="{{ route('discounts.index') }}" class="btn btn-secondary btn-sm">
                        <i class="fas fa-arrow-left fa-sm me-1"></i> Back
                    </a>
                </div>
                <div class="card-body">
                    <form id="discount-form">
                        @csrf
                        @method('PUT')

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="discount_type" class="form-label">Discount Type</label>
                                <input type="text" name="discount_type" id="discount_type" class="form-control" value="{{ $discount->discount_type }}" required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="discount_name" class="form-label">Discount Name</label>
                                <input type="text" name="discount_name" id="discount_name" class="form-control" value="{{ $discount->discount_name }}" required>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="value" class="form-label">Value</label>
                                <input type="number" name="value" id="value" class="form-control" step="0.01" value="{{ $discount->value }}" min="0" required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="status" class="form-label">Status</label>
                                <select name="status" id="status" class="form-control" required>
                                    <option value="active" {{ $discount->status === 'active' ? 'selected' : '' }}>Active</option>
                                    <option value="inactive" {{ $discount->status === 'inactive' ? 'selected' : '' }}>Inactive</option>
                                </select>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="start_date" class="form-label">Start Date</label>
                                <input type="date" name="start_date" id="start_date" class="form-control" value="{{ $discount->start_date ? $discount->start_date->format('Y-m-d') : '' }}">
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="end_date" class="form-label">End Date</label>
                                <input type="date" name="end_date" id="end_date" class="form-control" value="{{ $discount->end_date ? $discount->end_date->format('Y-m-d') : '' }}">
                            </div>
                        </div>

                        <div class="mt-4 text-end">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save fa-sm me-1"></i> Update Discount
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
            url: '{{ route('discounts.update', $discount) }}',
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
                alert('Error: ' + (xhr.responseJSON?.message || 'Unable to update discount'));
            }
        });
    });
</script>
@endsection