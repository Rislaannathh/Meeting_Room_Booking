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

    .available {
        background: #d4edda;
        color: #155724;
        box-shadow: 0 1px 3px rgba(40, 167, 69, 0.4);
        transition: 0.3s ease-in-out;
        padding: .3rem;
        border-radius: 8px;

    }

    .notavailable {
        background: #87CEEB;
        color: blue;
        box-shadow: 0 2px 6px rgba(135, 206, 235, 0.4);
        transition: 0.3s ease-in-out;
        padding: .3rem;
        border-radius: 8px;

    }


    .canceled {
        background: red;
        color: white;
        box-shadow: 0 2px 6px rgba(219, 32, 57, 0.4);
        transition: 0.3s ease-in-out;
        padding: .3rem;
        border-radius: 8px;
    }

    .Pending{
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
                    <h4 class="mb-sm-0">Meeting Room System</h4>
                    <a href="{{route('room.create')}}" class="btn btn-primary">Create Room</a>
                </div>
            </div>
        </div>
        <!-- End Page Title -->

        <div class="table-responsive">


            <!-- Complaints Table -->
            <table class="table table-editable table-nowrap align-middle table-edits table-striped">
                <thead class="table-secondary">
                    <tr>
                        <th>Room Name</th>
                        <th>Description</th>
                        <th>Capacity</th>
                        <th>Location</th>
                        <th>Status</th>
                        <th style="width: 150px;">Action</th>
                    </tr>
                </thead>
                <tbody id="complaintTable">

                    @forelse ($rooms as $room)
                    <tr>
                        <td>{{ $room->name }}</td>
                        <td>{{ $room->description }}</td>
                        <td>{{ $room->capacity }}</td>
                        <td>{{ $room->location }}</td>
                        <td class="status">

                            @if ($room->status == 'Available')
                            <span class="available">Available</span>
                            
                            @elseif ($room->status == 'Not Available')
                            <span class="notavailable">Not Available</span>

                            @elseif ($room->status == 'Canceled')
                            <span class="status canceled">Canceled</span>

                            @else
                            <span class="Pending">{{ ucfirst($room->status) }}</span>
                            @endif

                        </td>
                        <td style="text-align:center;">
                            <a href="{{ route('room.show', $room->id) }}"><button type="button" class="btn btn-light btn-rounded waves-effect" title="View"><i class="fas fa-eye"></i></button></a>

                            <a href="{{ route('room.edit', $room->id) }}"><button type="button" class="btn btn-light btn-rounded waves-effect" title="Edit"><i class="fas fa-pen-square"></i></button></a>

                            <form id="delete-form-{{ $room->id }}" action="{{ route('room.destroy', $room->id) }}" method="POST" style="display: none;">
                                @csrf
                                @method('DELETE')
                            </form>

                            <button type="button" class="btn btn-light btn-rounded waves-effect" onclick="deleteData('{{ $room->id }}')" title="Delete"><i class="fas fa-trash-alt"></i></button>

                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center">No rooms available.</td>
                    </tr>
                    @endforelse


                </tbody>
            </table>

        </div>
        <div class="d-flex justify-content-center mt-4">
    {{ $rooms->links() }}
</div>

    </div>
</div>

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

@endsection