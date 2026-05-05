<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Services Management') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h3>Services List</h3>
                        <a href="{{ route('services.create') }}" class="btn btn-primary">
                            <i class="fas fa-plus"></i> Add New Service
                        </a>
                    </div>

                    <div class="table-responsive">
                        <table id="services-table" class="table table-striped table-hover">
                            <thead class="table-dark">
                                <tr>
                                    <th>ID</th>
                                    <th>Service Name</th>
                                    <th>Price</th>
                                    <th>Status</th>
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
            $('#services-table').DataTable({
                processing: true,
                serverSide: true,
                ajax: '{{ route("services.data") }}',
                columns: [
                    { data: 'id', name: 'id' },
                    { data: 'service_name', name: 'service_name' },
                    { data: 'price', name: 'price', render: function(data) { return 'Rs. ' + data; } },
                    { data: 'status', name: 'status', render: function(data) {
                        return data == 1 ? '<span class="badge bg-success">Active</span>' : '<span class="badge bg-danger">Inactive</span>';
                    }},
                    { data: 'action', name: 'action', orderable: false, searchable: false }
                ],
                responsive: true,
                pageLength: 10,
                language: {
                    processing: '<div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div>'
                }
            });

            // Delete functionality
            $('#services-table').on('click', '.delete-btn', function() {
                var id = $(this).data('id');
                if (confirm('Are you sure you want to delete this service?')) {
                    $.ajax({
                        url: '{{ url("services") }}/' + id,
                        type: 'DELETE',
                        data: {
                            _token: '{{ csrf_token() }}'
                        },
                        success: function(response) {
                            $('#services-table').DataTable().ajax.reload();
                            showSuccess('Service deleted successfully!');
                        },
                        error: function() {
                            showError('Error deleting service. Please try again.');
                        }
                    });
                }
            });
        });
    </script>
</x-app-layout>