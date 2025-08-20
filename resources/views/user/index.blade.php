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

    .Deactive {
        background: #87CEEB;
        color: blue;
        box-shadow: 0 2px 6px rgba(135, 206, 235, 0.4);
        transition: 0.3s ease-in-out;
        padding: .3rem;
        border-radius: 8px;
    }



    .Approve {
        background: rgb(231, 144, 62);
        color: white;
        box-shadow: 0 2px 6px rgba(219, 32, 57, 0.4);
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
                    <h4 class="mb-sm-0">User Management</h4>
                    <a href="{{route('user.create')}}" class="btn btn-primary">Create User</a>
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
                        <th>Email Id</th>
                        <th>Mobile No</th>
                        <th>Address</th>
                        <th>Roles</th>
                        <th>Status</th>
                        <th style="text-align: center;">Actions</th>
                    </tr>
                </thead>
                <tbody id="complaintTable">

                    @forelse ($users as $user)
                    <tr>
                        <td>{{$user->name}}</td>
                        <td>{{$user->email}}</td>
                        <td>{{$user->phone}}</td>
                        <td>{{$user->address}}</td>
                        <td>{{$user->roles}}</td>
                        <td class="status">

                            <div>


                                @if ($user->status == 'Active')
                                <span class="Active">Active</span>

                                @elseif ($user->status == 'Deactive')
                                <span class="Deactive">Deactive</span>

                                @else
                                <span class="Pending">{{ ucfirst($user->status) }}</span>
                                @endif
                            </div>




                        </td>



                        <td style="display: flex; justify-content:center; align-items:center; gap:20px;">

                            @if ($user->status === 'Pending')
                            <div>
                                <form action="{{ route('users.approve', $user->id) }}" method="POST" style="display:inline;">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-success btn-rounded shadow-sm" title="Approve">
                                        <i class="fas fa-check"></i>   Approve
                                    </button>
                                </form>
                            </div>

                            @else
                            <div>
                                <form action="{{ route('users.notapprove', $user->id) }}" method="POST" style="display:inline;">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-danger btn-rounded shadow-sm" title="Approve">
                                    <i class="fas fa-close"></i>  Approve
                                    </button>
                                </form>
                            </div>

                            @endif

                            <a href="{{ route('user.edit', $user->id) }}"><button type="button" class="btn btn-light btn-rounded waves-effect" title="Edit"><i class="fas fa-pen-square"></i></button></a>

                        </td>


                        @empty
                    <tr>
                        <td colspan="5" class="text-center">No rooms available.</td>
                    </tr>
                    @endforelse


                </tbody>
            </table>

        </div>
        <div class="d-flex justify-content-center mt-4">
            {{ $users->links() }}
        </div>
    </div>
</div>



@endsection