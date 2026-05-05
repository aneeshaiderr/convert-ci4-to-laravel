<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reservation Details</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h1>Reservation Details</h1>

        <div class="card mt-4">
            <div class="card-body">
                <dl class="row">
                    <dt class="col-sm-3">Hotel Code</dt>
                    <dd class="col-sm-9">{{ $reservation->hotel_code }}</dd>

                    <dt class="col-sm-3">User Email</dt>
                    <dd class="col-sm-9">{{ $reservation->userInfo->email ?? 'N/A' }}</dd>

                    <dt class="col-sm-3">Hotel</dt>
                    <dd class="col-sm-9">{{ $reservation->hotel->hotel_name ?? 'N/A' }}</dd>

                    <dt class="col-sm-3">Room</dt>
                    <dd class="col-sm-9">Room #{{ $reservation->room_id }}</dd>

                    <dt class="col-sm-3">Discount</dt>
                    <dd class="col-sm-9">{{ $reservation->discount->discount_name ?? 'None' }}</dd>

                    <dt class="col-sm-3">Check In</dt>
                    <dd class="col-sm-9">{{ $reservation->check_in->format('Y-m-d') }}</dd>

                    <dt class="col-sm-3">Check Out</dt>
                    <dd class="col-sm-9">{{ $reservation->check_out->format('Y-m-d') }}</dd>

                    <dt class="col-sm-3">Status</dt>
                    <dd class="col-sm-9">{{ ucfirst($reservation->status) }}</dd>
                </dl>

                <a href="{{ route('reservations.index') }}" class="btn btn-secondary">Back</a>
                <a href="{{ route('reservations.edit', $reservation) }}" class="btn btn-primary">Edit</a>
            </div>
        </div>
    </div>
</body>
</html>