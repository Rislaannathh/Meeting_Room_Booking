<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Meeting Room Booking System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/brands.min.css" integrity="sha512-58P9Hy7II0YeXLv+iFiLCv1rtLW47xmiRpC1oFafeKNShp8V5bKV/ciVtYqbk2YfxXQMt58DjNfkXFOn62xE+g==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <style>
        body {
            background-color: #f8f9fa;
        }

        .page-content {
            padding: 30px 0;
        }

        .card {
            border: none;
            border-radius: 10px;
        }

        .table {
            background-color: #ffffff;
        }

        .table th,
        .table td {
            vertical-align: middle;
            text-align: center;
        }

        .btn-outline-primary {
            border-radius: 20px;
            padding-left: 1.5rem;
            padding-right: 1.5rem;
            padding-top: 0.5rem;
            padding-bottom: 0.5rem;
        }

        .fw-bold {
            font-weight: 600;
        }




        .status {

            font-size: 13px;

        }

        .status:hover {
            transform: scale(1.05);
            filter: brightness(1.1);
        }

        .Active {
            background: #d4edda;
            color: #155724;
            box-shadow: 0 1px 3px rgba(40, 167, 69, 0.4);
            transition: 0.3s ease-in-out;
            padding: .3rem;
            border-radius: 8px;

        }

        .notapproved {
            background: #87CEEB;
            color: blue;
            box-shadow: 0 2px 6px rgba(135, 206, 235, 0.4);
            transition: 0.3s ease-in-out;
            padding: .3rem;
            border-radius: 8px;

        }

        .Canceled {
            background: rgb(233, 51, 82);
            color: white;
            box-shadow: 0 2px 6px rgba(238, 70, 84, 0.4);
            transition: 0.3s ease-in-out;
            padding: .3rem;
            border-radius: 8px;
        }

        .Pending {
            background: #fff3cd;
            color: #856404;
            box-shadow: 0 1px 3px rgba(255, 193, 7, 0.4);
            transition: 0.3s ease-in-out;
            padding: .3rem;
            border-radius: 8px;
        }
    </style>
</head>

<body>

    <div class="page-content">
        <div class="container">

            @php
            $userStatus = Auth::user()->status;
            @endphp

            @if (in_array($userStatus, ['Approve', 'Active', 'Deactive']))

            <!-- Page Title -->
            <div class="row mb-4">
                <div class="col-12 d-flex justify-content-between align-items-center">
                    <h3 class="text-dark fw-bold">MEETING ROOM BOOKING SYSTEM</h3>
                    <div class="d-flex" style="align-items: center; justify-content:space-between; gap:15px">
                        <a href="{{ route('booking.user.edit', ['booking' => $bookings->first()->id]) }}" class="btn btn-outline-primary">User</a>

                        <a href="{{ route('booking.create') }}" class="btn btn-outline-primary">
                            New Booking
                        </a>
                        <form action="{{route('logout')}}" method="post">
                            @csrf
                            <button class="btn btn-outline-secondary"> Logout</button>
                        </form>
                    </div>


                </div>
            </div>

            <!-- Bookings Table -->
            <div class="card shadow-sm">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Date</th>
                                    <th>Check-in Time</th>
                                    <th>Check-out Time</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>



                                @forelse($bookings as $booking)
                                <tr>
                                    <td>{{ \Carbon\Carbon::parse($booking->date)->format('d M Y') }}</td>
                                    <td>{{ \Carbon\Carbon::parse($booking->checkin)->format('h:i A') }}</td>
                                    <td>{{ \Carbon\Carbon::parse($booking->checkout)->format('h:i A') }}</td>
                                    <td>

                                        @if ($booking->status == 'Active')
                                        <span class="Active">Active</span>

                                        @elseif ($booking->status == 'Not Approved')
                                        <span class="notapproved">Not Approved</span>

                                        @elseif ($booking->status == 'Canceled')
                                        <span class="Canceled">Canceled</span>

                                        @else
                                        <span class="Pending">{{ ucfirst($booking->status) }}</span>
                                        @endif

                                    </td>
                                    <td>
                                        <a href="{{ route('booking.show', $booking->id) }}"><button type="button" class="btn  btn-rounded waves-effect" title="View"><i class="fas fa-eye"></i></button></a>

                                        <a href="{{ route('booking.edit', $booking->id) }}"><button type="button" class="btn btn-rounded waves-effect" title="Edit"><i class="fas fa-pen-square"></i></button></a>

                                        <a href="{{ route('booking.cancel', $booking->id) }}" onclick="return confirm('Are you sure you want to cancel this booking?')">
                                            <button type="button" class="btn btn-rounded waves-effect" title="Cancel">
                                                <i class="fa-solid fa-xmark"></i>
                                            </button>
                                        </a>

                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="3" class="text-center text-muted">No bookings available.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            @else
            <div class="alert alert-warning text-center">
                Your account status is <strong>{{ $userStatus }}</strong>. You are not view booking details or create a booking.
            </div>
            @endif

        </div>


    </div>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        function deleteData(id) {
            Swal.fire({
                title: 'Are you sure?',
                text: "You won't be able to revert this!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Yes, delete it!',
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('delete-form-' + id).submit();
                }
            });
        }
    </script>

    

</body>

</html>