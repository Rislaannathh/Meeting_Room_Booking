@extends('layouts.admindashboard')

@section('content')

<style>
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



<div class="page-content">
    <div class="container-fluid">

        <!-- Page Title -->
        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0">Room Booking System</h4>
                </div>
            </div>
        </div>
        <!-- End Page Title -->

        <div class="table-responsive">


            <!-- Complaints Table -->
            <table class="table table-editable table-nowrap align-middle table-edits table-striped">
                <thead class="table-secondary">
                    <tr>
                        <th>User Name</th>
                        <th>Room Name</th>
                        <th>Date</th>
                        <th>Check-in Time</th>
                        <th>Check-out Time</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody id="complaintTable">
                    @forelse($bookings as $booking)
                    <tr>
                        <td>{{ $booking->user->name ?? 'Unknown' }}</td>
                        <td>{{ $booking->room->name ?? 'Unknown Room' }}</td>
                        <td>{{ \Carbon\Carbon::parse($booking->date)->format('d M Y') }}</td>
                        <td>{{ \Carbon\Carbon::parse($booking->checkin)->format('h:i A') }}</td>
                        <td>{{ \Carbon\Carbon::parse($booking->checkout)->format('h:i A') }}</td>
                        <td class="status">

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

                            <a href="{{ $booking->status != 'Canceled' ? route('room.booking.edit', ['id' => $booking->id]) : '#' }}">
                                <button type="button" class="btn btn-light btn-rounded waves-effect" title="Edit" {{ $booking->status == 'Canceled' ? 'disabled' : '' }}><i class="fas fa-pen-square"></i>
                                </button>
                            </a>

                            <form id="" action="" method="POST" style="display: none;">
                                @csrf
                                @method('DELETE')
                            </form>

                            <button type="button" class="btn btn-light btn-rounded waves-effect" onclick="" title="Delete"><i class="fas fa-trash-alt"></i></button>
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
        <div class="d-flex justify-content-center mt-4">
            {{ $bookings->links() }}
        </div>
    </div>
</div>


@endsection