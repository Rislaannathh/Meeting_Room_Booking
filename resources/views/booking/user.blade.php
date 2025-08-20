<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Details | Update</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-4Q6Gf2aSP4eDXB8Miphtr37CMZZQ5oXLH2yaXMJ2w8e2ZtHTl7GptT4jmndRuHDT" crossorigin="anonymous">
</head>

<body>

    <div class="container mt-4">
        <div class="card shadow-lg border-0 rounded-4">
            <div class="card-body p-5 bg-light">
                <h3 class="mb-4 text-primary fw-bold">Update User Details</h3>

                <form method="POST" action="{{ route('booking.user', ['booking' => $bookings->id]) }}">

                    @csrf
                    @method('PUT')

                    <div class="row mb-4">
                        <div class="col-md-4">
                            <label for="name" class="form-label text-dark">Name</label>
                            <input type="text" id="name" name="name" class="form-control border-success rounded-3" value="{{$users->name}}">
                           
                        </div>

                        <div class="col-md-4">
                            <label for="email" class="form-label text-dark">Email</label>
                            <input type="email" id="email" name="email" class="form-control border-primary rounded-3" value="{{$users->email}}">
                            
                        </div>

                        <div class="col-md-4">
                            <label for="phone" class="form-label text-dark">Mobile No</label>
                            <input type="text" id="phone" name="phone" class="form-control border-success rounded-3" value="{{$users->phone}}">
                           
                        </div>

                    </div>
                    <div class="row mb-4">

                   
                        <div class="col-md-12">
                            <label for="address" class="form-label text-dark">Address</label>
                            <textarea id="address" name="address" class="form-control border-danger rounded-3" cols="5" rows="5">{{$users->address}}</textarea>
                            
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