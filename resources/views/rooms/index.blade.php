<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rooms</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap5.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1>Rooms</h1>
            <a href="{{ route('rooms.create') }}" class="btn btn-success">Add Room</a>
        </div>

        <table id="rooms-table" class="table table-striped">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Room Number</th>
                    <th>Floor</th>
                    <th>Beds</th>
                    <th>Max Guests</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
        </table>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap5.min.js"></script>
    <script>
        $(document).ready(function() {
            const table = $('#rooms-table').DataTable({
                processing: true,
                serverSide: true,
                ajax: '{{ route("rooms.data") }}',
                columns: [
                    { data: 'id', name: 'id' },
                    { data: 'room_number', name: 'room_number' },
                    { data: 'floor', name: 'floor' },
                    { data: 'beds', name: 'beds' },
                    { data: 'max_guests', name: 'max_guests' },
                    { data: 'status', name: 'status' },
                    { data: 'action', name: 'action', orderable: false, searchable: false }
                ]
            });

            $('#rooms-table').on('click', '.delete-room', function() {
                if (!confirm('Are you sure?')) return;
                const id = $(this).data('id');
                $.ajax({
                    url: '{{ url('rooms') }}/' + id,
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
</body>
</html>