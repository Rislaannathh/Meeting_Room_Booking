@extends('layouts.admindashboard')

@section('content')


<div class="page-content">
    <div class="container-fluid">

        <!-- start page title -->
        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0">Create Room Details</h4>



                </div>
            </div>
        </div>
        <!-- end page title -->



        <div class="row">
            <div class="col-xl-12">
                <div class="card">
                    <div class="card-body">



                        <form class="custom-validation" method="post" action="{{route('room.store')}}">

                            @csrf
                            @method('POST')


                            <div class="row">

                                <div class="col-md-3">

                                    <div class="mb-3">
                                        <label>Room Name</label>
                                        <div>
                                            <input type="text" class="form-control" name="name" placeholder="Enter Room Name">
                                            @error('name')
                                            <div class="text-danger">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                </div>




                                <div class="col-md-3">

                                    <div class="mb-3">
                                        <label>Capacity</label>
                                        <div>
                                            <input type="text" class="form-control" name="capacity" placeholder="Enter Capacity">
                                            @error('capacity')
                                            <div class="text-danger">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                </div>



                                <div class="col-md-3">

                                    <div class="mb-3">
                                        <label>Location</label>
                                        <div>
                                            <input type="text" class="form-control" name="location" placeholder="Enter location">
                                            @error('location')
                                            <div class="text-danger">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                </div>

                                <div class="col-md-3">

                                    <div class="mb-3">
                                        <label>Status</label>
                                        <div>
                                       <select name="status" class="form-select">
                                        <option value="" selected>Status</option>
                                        <option value="Available">Available</option>
                                        <option value="Not Available">Not Available</option>

                                       </select>

                                            @error('status')
                                            <div class="text-danger">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                </div>

                            </div>

                            <div class="row">

                                <div class="mb-3">
                                    <label>Description</label>
                                    <div>
                                        <textarea class="form-control" name="description" cols="5" rows="5" placeholder="Enter Description"></textarea>
                                        @error('description')
                                        <div class="text-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>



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