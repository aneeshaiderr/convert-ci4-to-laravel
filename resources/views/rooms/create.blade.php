<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Room</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h1>Create Room</h1>
        <form id="room-form">
            @csrf
            <div class="mb-3">
                <label for="room_number" class="form-label">Room Number</label>
                <input type="text" name="room_number" id="room_number" class="form-control" required>
            </div>

            <div class="mb-3">
                <label for="floor" class="form-label">Floor</label>
                <input type="text" name="floor" id="floor" class="form-control" required>
            </div>

            <div class="mb-3">
                <label for="beds" class="form-label">Beds</label>
                <input type="number" name="beds" id="beds" class="form-control" min="1" required>
            </div>

            <div class="mb-3">
                <label for="max_guests" class="form-label">Max Guests</label>
                <input type="number" name="max_guests" id="max_guests" class="form-control" min="1" required>
            </div>

            <div class="mb-3">
                <label for="hotel_id" class="form-label">Hotel</label>
                <select name="hotel_id" id="hotel_id" class="form-control" required>
                    <option value="">Select Hotel</option>
                    @foreach($hotels as $hotel)
                        <option value="{{ $hotel->id }}">{{ $hotel->hotel_name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label for="status" class="form-label">Status</label>
                <select name="status" id="status" class="form-control" required>
                    <option value="available">Available</option>
                    <option value="unavailable">Unavailable</option>
                </select>
            </div>

            <button type="submit" class="btn btn-primary">Save Room</button>
            <a href="{{ route('rooms.index') }}" class="btn btn-secondary">Cancel</a>
        </form>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $('#room-form').on('submit', function(e) {
            e.preventDefault();
            $.ajax({
                url: '{{ route('rooms.store') }}',
                type: 'POST',
                data: $(this).serialize(),
                success: function(response) {
                    alert(response.message);
                    window.location.href = '{{ route('rooms.index') }}';
                },
                error: function(xhr) {
                    alert('Error: ' + (xhr.responseJSON?.message || 'Unable to create room'));
                }
            });
        });
    </script>
</body>
</html>