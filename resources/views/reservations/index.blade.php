@extends('layouts.app')

@section('content')
<div class="container-fluid py-4 px-2">
    <div class="card shadow mb-4">
        <div class="card-body px-2">
            <div class="d-flex justify-content-between align-items-center mb-4 px-2">
                <h3 class="h4 mb-0 text-gray-800">{{ auth()->user()->role === 'user' ? __('My Reservations') : __('Reservations') }}</h3>
                <a href="{{ route('reservations.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus fa-sm me-1"></i> Create Reservation
                </a>
            </div>

            <div class="table-responsive">
                <table id="reservations-table" class="table table-bordered table-striped table-hover w-100" style="font-size: 0.85rem;">
                    <thead class="text-nowrap">
                        <tr style="white-space: normal;">
                            <th>Hotel Code</th>
                            <th>Hotel Name</th>
                            <th>Room ID</th>
                            <th>Check In</th>
                            <th>Check Out</th>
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
            const table = $('#reservations-table').DataTable({
                processing: true,
                serverSide: true,
                ajax: '{{ route("reservations.data") }}',
                columns: [
                    { data: 'hotel_code', name: 'hotel_code' },
                    { data: 'hotel_name', name: 'hotel_name' },
                    { data: 'room_id', name: 'room_id' },
                    { data: 'check_in', name: 'check_in' },
                    { data: 'check_out', name: 'check_out' },
                    { data: 'status', name: 'status', orderable: false, searchable: false },
                    { data: 'action', name: 'action', orderable: false, searchable: false }
                ]
            });

            $('#reservations-table').on('click', '.delete-reservation', function() {
                if (!confirm('Are you sure you want to delete this reservation?')) {
                    return;
                }

                const id = $(this).data('id');
                $.ajax({
                    url: '{{ url("reservations") }}/' + id,
                    type: 'DELETE',
                    data: {
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        alert(response.message);
                        table.ajax.reload();
                    },
                    error: function(xhr) {
                        alert('Unable to delete reservation.');
                    }
                });
            });
        });
    </script>
@endsection