@extends('layouts.admindashboard')

@section('content')


<div class="page-content">
    <div class="container-fluid">

        <!-- start page title -->
        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0">Create User Details</h4>



                </div>
            </div>
        </div>
        <!-- end page title -->



        <div class="row">
            <div class="col-xl-12">
                <div class="card">
                    <div class="card-body">



                        <form class="custom-validation" method="post" action="{{route('user.store')}}">

                            @csrf
                            @method('POST')


                            <div class="row">

                                <div class="col-md-4">

                                    <div class="mb-3">
                                        <label>User Name</label>
                                        <div>
                                            <input type="text" class="form-control" name="name" placeholder="Enter User Name">
                                            @error('name')
                                            <div class="text-danger">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                </div>




                                <div class="col-md-4">

                                    <div class="mb-3">
                                        <label>Email Id</label>
                                        <div>
                                            <input type="email" class="form-control" name="email" placeholder="Enter Email Id">
                                            @error('email')
                                            <div class="text-danger">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                </div>


                                <div class="col-md-4">

                                    <div class="mb-3">
                                        <label>Roles</label>
                                        <div>
                                        <select name="roles" class="form-select">
                                        <option value="" disabled selected>Select Roles</option>
                                        <option value="User">User</option>
                                        <option value="Admin">Admin</option>

                                       </select> 
                                            @error('roles')
                                            <div class="text-danger">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                </div>



                            </div>

                            <div class="row">
                                <div class="col-md-4">

                                    <div class="mb-3">
                                        <label>Mobile No</label>
                                        <div>
                                            <input type="text" class="form-control" name="phone" placeholder="Enter Mobile Number">
                                            @error('phone')
                                            <div class="text-danger">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                </div>

                                <div class="col-md-4">

                                    <div class="mb-3">
                                        <label>Status</label>
                                        <div>
                                        <select name="status" class="form-select">
                                        <option value="" disabled>Status</option>
                                        <option value="Active" selected>Active</option>
                                        <option value="Deactive">Deactive</option>

                                       </select>                                            
                                       @error('status')
                                            <div class="text-danger">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                </div>


                                <div class="col-md-4">

                                    <div class="mb-3">
                                        <label>Password</label>
                                        <div>
                                            <input type="password" class="form-control" name="password" placeholder="Enter Password">
                                            @error('password')
                                            <div class="text-danger">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                </div>
                            </div>

                            <div class="row">



                                <div class="mb-3">
                                    <label>Address</label>
                                    <div>
                                        <textarea class="form-control" name="address" cols="5" rows="5" placeholder="Enter Address"></textarea>
                                        @error('address')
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