@extends('layouts.admindashboard')

@section('content')


<div class="page-content">
    <div class="container-fluid">

        <!-- start page title -->
        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0">Update Room Booking Details</h4>



                </div>
            </div>
        </div>
        <!-- end page title -->



        <div class="row">
            <div class="col-xl-12">
                <div class="card">
                    <div class="card-body">




                        <form class="custom-validation" method="POST" action="{{ route('room.booking.update', $bookings->id) }}">

                            @csrf
                            @method('PUT')


                            <div class="row">






                                <div class="col-md-6">

                                    <div class="mb-3">
                                        <label>Booking Date</label>
                                        <div>
                                            <input type="date" id="date" name="date" class="form-control" value="{{$bookings->date}}">

                                        </div>
                                    </div>

                                </div>

                                <div class="col-md-6">

                                    <div class="mb-3">
                                        <label>Status</label>
                                        <div>
                                            <select name="status" class="form-select">
                                                <option value="">Select Status</option>
                                                <option value="Active" {{ $bookings->status == 'Active' ? 'selected' : '' }}>Active</option>
                                                <option value="Not Approved" {{ $bookings->status == 'Not Approved' ? 'selected' : '' }}>Not Approved</option>

                                            </select>

                                        </div>
                                    </div>

                                </div>

                            </div>

                            <div class="row">



                                <div class="col-md-6">

                                    <div class="mb-3">
                                        <label>Checkin Time</label>
                                        <div>
                                            <input type="time" id="checkin" name="checkin" class="form-control" value="{{$bookings->checkin}}">

                                        </div>
                                    </div>

                                </div>

                                <div class="col-md-6">

                                    <div class="mb-3">
                                        <label>Checkout Time</label>
                                        <div>
                                            <input type="time" id="checkout" name="checkout" class="form-control" value="{{$bookings->checkout}}">

                                        </div>
                                    </div>

                                </div>





                            </div>

                            <div class="row">




                                <div class="mb-0">
                                    <div>
                                        <button type="submit" class="btn btn-primary waves-effect waves-light me-1">
                                            Submit
                                        </button>

                                    </div>
                                </div>

                            </div>
                        </form>

                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

@endsection