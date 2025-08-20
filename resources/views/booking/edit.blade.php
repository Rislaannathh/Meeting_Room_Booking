<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Room Booking | Update</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-4Q6Gf2aSP4eDXB8Miphtr37CMZZQ5oXLH2yaXMJ2w8e2ZtHTl7GptT4jmndRuHDT" crossorigin="anonymous">
</head>

<body>

    <div class="container mt-4">
        <div class="card shadow-lg border-0 rounded-4">
            <div class="card-body p-5 bg-light">
                <h3 class="mb-4 text-primary fw-bold">Update Room Booking</h3>

                <form method="POST" action="{{ route('booking.update', ['booking' => $bookings->id]) }}">

                    @csrf
                    @method('PUT')

                    <div class="row mb-4">
                        <div class="col-md-6">
                            <label for="room_id" class="form-label text-dark">Room</label>
                            <select name="room_id" id="room_id" class="form-select border-primary rounded-3">
                                @foreach($rooms as $room)

                                @if($room->status === 'Available')

                                <option value="{{ $room->id }}" {{ $bookings->room_id == $room->id ? 'selected' : '' }}>
                                    {{ $room->name }}
                                </option>
                                
                                @else

                                @endif

                                @endforeach
                            </select>
                            @error('room_id')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="date" class="form-label text-dark">Date</label>
                            <input type="date" id="date" name="date" class="form-control border-primary rounded-3" value="{{$bookings->date}}">
                            @error('date')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row mb-4">
                        <div class="col-md-6">
                            <label for="checkin" class="form-label text-dark">Check-in Time</label>
                            <input type="time" id="checkin" name="checkin" class="form-control border-success rounded-3" value="{{$bookings->checkin}}">
                            @error('checkin')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="checkout" class="form-label text-dark">Check-out Time</label>
                            <input type="time" id="checkout" name="checkout" class="form-control border-danger rounded-3" value="{{$bookings->checkout}}">
                            @error('checkout')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary btn-md">
                        <i class="bi bi-send-check me-1"></i> Submit
                    </button>

                </form>
            </div>
        </div>
    </div>



    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js" integrity="sha384-j1CDi7MgGQ12Z7Qab0qlWQ/Qqz24Gc6BM0thvEMVjHnfYGF0rmFCozFSxQBxwHKO" crossorigin="anonymous"></script>
</body>

</html>