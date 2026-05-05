<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Reservation</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h1>Create Reservation</h1>
        <form id="reservation-form">
            @csrf
            <div class="mb-3">
                <label for="hotel_code" class="form-label">Hotel Code</label>
                <input type="text" name="hotel_code" id="hotel_code" class="form-control" required>
            </div>

            @if(auth()->user()->role === 'user')
                <input type="hidden" name="user_info_id" value="{{ auth()->user()->userInfo->id }}">
            @else
                <div class="mb-3">
                    <label for="user_info_id" class="form-label">User Email</label>
                    <select name="user_info_id" id="user_info_id" class="form-control" required>
                        <option value="">Select User Email</option>
                        @foreach($emails as $email)
                            <option value="{{ $email->id }}">{{ $email->email }}</option>
                        @endforeach
                    </select>
                </div>
            @endif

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
                <label for="room_id" class="form-label">Room</label>
                <select name="room_id" id="room_id" class="form-control" required>
                    <option value="">Select Room</option>
                    @foreach($rooms as $room)
                        <option value="{{ $room->id }}">Room #{{ $room->room_number }}</option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label for="discount_id" class="form-label">Discount</label>
                <select name="discount_id" id="discount_id" class="form-control">
                    <option value="">No Discount</option>
                    @foreach($discounts as $discount)
                        <option value="{{ $discount->id }}">{{ $discount->discount_name }} ({{ $discount->discount_type }} - {{ $discount->value }})</option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label for="check_in" class="form-label">Check In</label>
                <input type="date" name="check_in" id="check_in" class="form-control" required>
            </div>

            <div class="mb-3">
                <label for="check_out" class="form-label">Check Out</label>
                <input type="date" name="check_out" id="check_out" class="form-control" required>
            </div>

            <div class="mb-3">
                <label for="status" class="form-label">Status</label>
                <select name="status" id="status" class="form-control" required>
                    <option value="active">Active</option>
                    <option value="completed">Completed</option>
                    <option value="cancelled">Cancelled</option>
                </select>
            </div>

            <button type="submit" class="btn btn-primary">Save Reservation</button>
            <a href="{{ route('reservations.index') }}" class="btn btn-secondary">Cancel</a>
        </form>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        $('#reservation-form').on('submit', function(e) {
            e.preventDefault();
            $.ajax({
                url: '{{ route('reservations.store') }}',
                type: 'POST',
                data: $(this).serialize(),
                success: function(response) {
                    alert(response.message);
                    window.location.href = '{{ route('reservations.index') }}';
                },
                error: function(xhr) {
                    const errors = xhr.responseJSON?.errors;
                    if (errors) {
                        alert(Object.values(errors).flat().join('\n'));
                        return;
                    }
                    alert('Unable to create reservation.');
                }
            });
        });
    </script>
</body>
</html>