@extends('layouts.admindashboard')

@section('content')


<div class="page-content">
    <div class="container-fluid">

        <!-- start page title -->
        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0">Update User Details</h4>



                </div>
            </div>
        </div>
        <!-- end page title -->



        <div class="row">
            <div class="col-xl-12">
                <div class="card">
                    <div class="card-body">




                        <form class="custom-validation" method="POST" action="{{ route('user.update', ['user' => $users->id]) }}">

                            @csrf
                            @method('PUT')


                            <div class="row">

                                <div class="col-md-4">

                                    <div class="mb-3">
                                        <label for="name" class="form-label text-dark">User Name</label>
                                        <div>
                                            <input type="text" id="name" name="name" class="form-control" value="{{$users->name}}">

                                        </div>
                                    </div>

                                </div>




                                <div class="col-md-2">

                                    <div class="mb-3">
                                        <label>Roles</label>
                                        <div>
                                            <select name="roles" id="roles" class="form-select">
                                                @php
                                                $roles = ['admin', 'user'];
                                                @endphp

                                                @foreach ($roles as $role)
                                                <option value="{{ $role }}" {{ $users->roles == $role ? 'selected' : '' }}>
                                                    {{ $role }}
                                                </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>

                                </div>


                                <div class="col-md-2">

                                    <div class="mb-3">
                                        <label></label>
                                        <div>
                                            <input type="email" id="email" name="email" class="form-control" value="{{$users->email}}">

                                        </div>
                                    </div>

                                </div>

                                <div class="col-md-2">

                                    <div class="mb-3">

                                        <label>Mobile No</label>

                                        <div>

                                            <input type="text" id="phone" name="phone" class="form-control" value="{{$users->phone}}">

                                        </div>
                                    </div>

                                </div>


                                <div class="col-md-2">

                                    <div class="mb-3">
                                        <label>Status</label>
                                        <div>
                                            <select name="status" class="form-select">
                                                <option value="">Select Status</option>
                                                <option value="Active" {{ $users->status == 'Active' ? 'selected' : '' }}>Active</option>
                                                <option value="Deactive" {{ $users->status == 'Deactive' ? 'selected' : '' }}>Deactive</option>
                                            </select>
                                        </div>
                                    </div>

                                </div>

                            </div>


                            <div class="row">

                                <div class="col-md-12">
                                    <div class="mb-3">

                                        <label for="address" class="form-label text-dark">Address</label>
                                        <textarea id="address" name="address" class="form-control" cols="5" rows="5">{{$users->address}}</textarea>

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