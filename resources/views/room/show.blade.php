

@extends('layouts.admindashboard')

@section('content')


<div class="page-content">
    <div class="container-fluid">

        <!-- start page title -->
        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0">View Room Details</h4>



                </div>
            </div>
        </div>
        <!-- end page title -->



        <div class="row">
            <div class="col-xl-12">
                <div class="card">
                    <div class="card-body">



                        <form>



                            <div class="row">

                                <div class="col-md-4">

                                    <div class="mb-3">
                                        <label>Room Name</label>
                                        <div>
                                            <input type="text" class="form-control" name="name" value="{{$rooms->name}}" readonly>

                                        </div>
                                    </div>

                                </div>




                                <div class="col-md-4">

                                    <div class="mb-3">
                                        <label>Capacity</label>
                                        <div>
                                            <input type="text" class="form-control" name="capacity" value="{{$rooms->capacity}}" readonly>

                                        </div>
                                    </div>

                                </div>



                                <div class="col-md-4">

                                    <div class="mb-3">
                                        <label>Location</label>
                                        <div>
                                            <input type="text" class="form-control" name="location" value="{{$rooms->location}}" readonly>

                                        </div>
                                    </div>

                                </div>

                            </div>

                            <div class="row">

                                <div class="mb-3">
                                    <label>Description</label>
                                    <div>
                                        <textarea class="form-control" name="description" cols="5" rows="5" readonly>{{$rooms->description}}</textarea>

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