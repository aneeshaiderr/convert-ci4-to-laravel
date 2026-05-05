<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Hotels Management') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h3>Hotels List</h3>
                        <a href="{{ route('hotels.create') }}" class="btn btn-success">
                            <i class="fas fa-plus"></i> Add New Hotel
                        </a>
                    </div>

                    <div class="table-responsive">
                        <table id="hotels-table" class="table table-striped table-hover">
                            <thead class="table-dark">
                                <tr>
                                    <th>ID</th>
                                    <th>Hotel Name</th>
                                    <th>Address</th>
                                    <th>Contact</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        $(document).ready(function() {
            const table = $('#hotels-table').DataTable({
                processing: true,
                serverSide: true,
                ajax: '{{ route("hotels.data") }}',
                columns: [
                    { data: 'id', name: 'id' },
                    { data: 'hotel_name', name: 'hotel_name' },
                    { data: 'address', name: 'address' },
                    { data: 'contact_no', name: 'contact_no' },
                    { data: 'action', name: 'action', orderable: false, searchable: false }
                ],
                responsive: true,
                pageLength: 10,
                language: {
                    processing: '<div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div>'
                }
            });

            $('#hotels-table').on('click', '.delete-btn', function() {
                if (!confirm('Are you sure you want to delete this hotel?')) return;
                const id = $(this).data('id');
                $.ajax({
                    url: '{{ url('hotels') }}/' + id,
                    type: 'DELETE',
                    data: { _token: '{{ csrf_token() }}' },
                    success: function(response) {
                        table.ajax.reload();
                        showSuccess('Hotel deleted successfully!');
                    },
                    error: function() {
                        showError('Error deleting hotel. Please try again.');
                    }
                });
            });
        });
    </script>
</x-app-layout>