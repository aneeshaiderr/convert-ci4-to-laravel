<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Hotel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h1>Edit Hotel</h1>
        <form id="hotel-form">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label for="hotel_name" class="form-label">Hotel Name</label>
                <input type="text" name="hotel_name" id="hotel_name" class="form-control" value="{{ $hotel->hotel_name }}" required>
            </div>

            <div class="mb-3">
                <label for="address" class="form-label">Address</label>
                <textarea name="address" id="address" class="form-control" rows="3" required>{{ $hotel->address }}</textarea>
            </div>

            <div class="mb-3">
                <label for="contact_no" class="form-label">Contact Number</label>
                <input type="text" name="contact_no" id="contact_no" class="form-control" value="{{ $hotel->contact_no }}" required>
            </div>

            <button type="submit" class="btn btn-primary">Update Hotel</button>
            <a href="{{ route('hotels.index') }}" class="btn btn-secondary">Cancel</a>
        </form>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $('#hotel-form').on('submit', function(e) {
            e.preventDefault();
            $.ajax({
                url: '{{ route('hotels.update', $hotel) }}',
                type: 'POST',
                data: $(this).serialize(),
                success: function(response) {
                    alert(response.message);
                    window.location.href = '{{ route('hotels.index') }}';
                },
                error: function(xhr) {
                    alert('Error: ' + (xhr.responseJSON?.message || 'Unable to update hotel'));
                }
            });
        });
    </script>
</body>
</html>