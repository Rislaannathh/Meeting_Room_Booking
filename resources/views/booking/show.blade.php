<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Room Booking | Show</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-4Q6Gf2aSP4eDXB8Miphtr37CMZZQ5oXLH2yaXMJ2w8e2ZtHTl7GptT4jmndRuHDT" crossorigin="anonymous">
</head>

<body>

    <div class="container mt-4">
<h4 class="text-primary mb-4">Room Booking Details</h4>

<div class="row mb-3">

<div class="col-md-6">
        <label class="form-label text-dark">Room Name</label>
        <input type="text" class="form-control bg-light" value="{{ $bookings->room->name }}" readonly>
    </div>

    <div class="col-md-6">
        <label class="form-label text-dark">Booking Date</label>
        <input type="text" class="form-control bg-light" value="{{ $bookings->date }}" readonly>
    </div>

   
</div>
<div class="row">
<div class="col-md-6">
        <label class="form-label text-dark">Check-in Time</label>
        <input type="text" class="form-control bg-light" value="{{ $bookings->checkin }}" readonly>
    </div>

    <div class="col-md-6">
        <label class="form-label text-dark">Check-out Time</label>
        <input type="text" class="form-control bg-light" value="{{ $bookings->checkout }}" readonly>
    </div>
</div>

</div>



    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js" integrity="sha384-j1CDi7MgGQ12Z7Qab0qlWQ/Qqz24Gc6BM0thvEMVjHnfYGF0rmFCozFSxQBxwHKO" crossorigin="anonymous"></script>
</body>

</html>