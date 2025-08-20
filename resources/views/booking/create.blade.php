<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Room Booking | Create</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-4Q6Gf2aSP4eDXB8Miphtr37CMZZQ5oXLH2yaXMJ2w8e2ZtHTl7GptT4jmndRuHDT" crossorigin="anonymous">

    <!-- date -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/timepicker/1.3.5/jquery.timepicker.min.css" />

    <!-- calender -->

    <link href='https://cdn.jsdelivr.net/npm/fullcalendar@6.1.10/index.global.min.css' rel='stylesheet' />


    <style>
        .booked-day {
            background-color: #ffe6e6 !important;
            border: 1px solid #f44336 !important;
            border-radius: 6px;
            position: relative;
            color: #333 !important;
        }
    </style>
</head>

<body>

    <div class="container mt-5">
        <div class="card shadow-lg border-0 rounded-4 mb-5 ">
            <div class="card-body p-5 bg-light">
                <h3 class="mb-4 text-primary fw-bold">Create Room Booking</h3>

                @if ($errors->has('booking_error'))
                <div class="alert alert-danger">
                    {{ $errors->first('booking_error') }}
                </div>
                @endif

                <form method="POST" action="{{ route('booking.store') }}">
                    @csrf

                    <div class="row mb-4">
                        <div class="col-md-6">
                            <label for="room_id" class="form-label text-dark">Room</label>
                            <select name="room_id" id="room_id" class="form-select border-primary rounded-3">
                                <option selected disabled>Select Room</option>
                                @foreach($rooms as $room)
                                @if($room->status === 'Available')
                                <option value="{{ $room->id }}">{{ $room->name }}</option>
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
                            <input type="date" id="datePicker" name="date" class="form-control border-primary rounded-3" placeholder="Date">
                            @error('date')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row mb-4">
                        <div class="col-md-6">
                            <label for="checkin" class="form-label text-dark">Check-in Time</label>
                            <input type="text" id="checkin" name="checkin" class="form-control border-success rounded-3" placeholder="Check-in Time">
                            @error('checkin')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="checkout" class="form-label text-dark">Check-out Time</label>
                            <input type="text" id="checkout" name="checkout" class="form-control border-danger rounded-3" placeholder="Check-out Time">
                            @error('checkout')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <button type="submit" class="btn btn-success btn-md">
                        <i class="bi bi-send-check me-1"></i> Submit
                    </button>

                </form>

                <!-- calender -->


            </div>

            <div class="mb-4">
                <h3 class="ms-5 text-primary fw-bold">Calender</h3>
                <div class="mt-4 p-4">
                    <div id="calendar"></div>
                </div>
            </div>
        </div>
    </div>




    <!--  Booking Details popup -->

    <div class="modal fade" id="bookingModal" tabindex="-1" aria-labelledby="bookingModalLabel" aria-hidden="true">

  <div class="modal-dialog">

    <div class="modal-content">

      <div class="modal-header">

        <h5 class="modal-title" id="bookingModalLabel">Meeting Room Booking Details</h5>

        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>

      </div>

      <div class="modal-body">

      <p><strong>Room Name:</strong> <span id="modalRoomName"></span></p>

        <p><strong>Booking Date:</strong> <span id="modalBookingDate"></span></p>

        <p><strong>Check-in Time:</strong> <span id="modalCheckIn"></span></p>

        <p><strong>Check-out Time:</strong> <span id="modalCheckOut"></span></p>

      </div>

    </div>

  </div>

</div>


    <!-- calender js -->
    <script src='https://cdn.jsdelivr.net/npm/fullcalendar@6.1.10/index.global.min.js'></script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js" integrity="sha384-j1CDi7MgGQ12Z7Qab0qlWQ/Qqz24Gc6BM0thvEMVjHnfYGF0rmFCozFSxQBxwHKO" crossorigin="anonymous"></script>

    <!-- Flatpickr JS -->

    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/timepicker/1.3.5/jquery.timepicker.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>


    <!-- time -->

    <script>

    flatpickr("#checkin", {
        enableTime: true,
        noCalendar: true,
        dateFormat: "h:i K", 
        time_24hr: false
    });

    flatpickr("#checkout", {
        enableTime: true,
        noCalendar: true,
        dateFormat: "h:i K",
        time_24hr: false
    });

  </script>

<!-- calender -->

<script>
    document.addEventListener('DOMContentLoaded', function () {
        var calendarEl = document.getElementById('calendar');

        var calendar = new FullCalendar.Calendar(calendarEl, {
            initialView: 'timeGridWeek',
            height: 600,
            headerToolbar: {
                left: 'prev,next today',
                center: 'title',
                right: 'dayGridMonth,timeGridDay'
            },
            slotMinTime: "06:00:00",
            slotMaxTime: "22:00:00",
            events: {!!$calendarEvents!!},
            eventDisplay: '',

            eventTimeFormat: {
                hour: 'numeric',
                minute: '2-digit',
                hour12: true
            },
            eventClick: function(info) {
                const event = info.event;

                // Extract event details

                const start = new Date(event.start);
                const end = new Date(event.end);
                const bookingDate = start.toLocaleDateString('en-GB', {
                    month: 'short',
                    day: '2-digit',
                    year: 'numeric'
                });

                const checkIn = start.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
                const checkOut = end.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });

                // Fill modal
                document.getElementById('modalBookingDate').textContent = bookingDate;
                document.getElementById('modalCheckIn').textContent = checkIn;
                document.getElementById('modalCheckOut').textContent = checkOut;
                document.getElementById('modalRoomName').textContent = event.title || 'N/A';

                // Show modal
                var bookingModal = new bootstrap.Modal(document.getElementById('bookingModal'));
                bookingModal.show();
            }
        });

        calendar.render();
    });
</script>


</body>

</html>