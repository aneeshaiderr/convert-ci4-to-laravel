@extends('layouts.app')

@section('content')
<div class="container-fluid py-4 px-3">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800">Discounts</h1>
        <a href="{{ route('discounts.create') }}" class="btn btn-primary shadow-sm">
            <i class="fas fa-plus fa-sm text-white-50 me-1"></i> Add Discount
        </a>
    </div>

    <div class="card shadow mb-4">
        <div class="card-body">
            <div class="table-responsive">
                <table id="discounts-table" class="table table-bordered table-striped" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Type</th>
                            <th>Name</th>
                            <th>Value</th>
                            <th>Start Date</th>
                            <th>End Date</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        const table = $('#discounts-table').DataTable({
            processing: true,
            serverSide: true,
            ajax: '{{ route("discounts.data") }}',
            columns: [
                { data: 'id', name: 'id' },
                { data: 'discount_type', name: 'discount_type' },
                { data: 'discount_name', name: 'discount_name' },
                { data: 'value', name: 'value' },
                { data: 'start_date', name: 'start_date' },
                { data: 'end_date', name: 'end_date' },
                { data: 'status', name: 'status' },
                { data: 'action', name: 'action', orderable: false, searchable: false }
            ]
        });

        $('#discounts-table').on('click', '.delete-discount', function() {
            if (!confirm('Are you sure?')) return;
            const id = $(this).data('id');
            $.ajax({
                url: '{{ url('discounts') }}/' + id,
                type: 'DELETE',
                data: { _token: '{{ csrf_token() }}' },
                success: function(response) {
                    alert(response.message);
                    table.ajax.reload();
                }
            });
        });
    });
</script>
@endsection