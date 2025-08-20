<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Room;
use Illuminate\Http\Request;

class RoomController extends Controller
{
   public function index(){

    $rooms = Room::orderByRaw("FIELD(status, 'Available') DESC")->paginate(10);

    return view('room.index' ,compact('rooms'));
   }

    // Show the form to create a new room
    public function create()
    {
        return view('room.create');
    }

    // Store a newly created room
    public function store(Request $request)
    {
        // Validate and store the room here
        // Assuming you have a Room model, you'd save the data to the database.
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        Room::create([
            'name' => $request->name,
            'description' => $request->description,
            'capacity' => $request->capacity,
            'location' => $request->location,
            'status' =>$request->status

        ]);

       

        return redirect()->route('room.index')->with('success', 'Room created successfully!');
    }

    // Display the specified room
    public function show($id)
    {
        // Fetch room details based on ID (you would normally use a model here)
        $rooms = Room::findOrFail($id);

        $data = [
            'title' => 'Show | Room Management',

            'rooms' => $rooms,

            
        ];

        return view('room.show',$data);
    }

    // Show the form to edit an existing room
    public function edit($id)
    {
        // Fetch room details based on ID (you would normally use a model here)

        $rooms = Room::findOrFail($id);

        return view('room.edit',compact('rooms'));
    }

    // Update the specified room
    public function update(Request $request, $id)
    {
        // Validate and update the room here
        // You would normally use a Room model to update the data.



        $rooms = Room::findOrFail($id);
       

        $rooms->name = $request->name;
        $rooms->description = $request->description;
        $rooms->capacity = $request->capacity;
        $rooms->location = $request->location;
        $rooms->status = $request->status;

        $rooms->save();


        return redirect()->route('room.index')->with('success', 'Room updated successfully!');
    }

    // Remove the specified room
    public function destroy($id)
    {
        // Delete the room based on the ID
        // You would normally use a Room model to delete the data.

        $rooms = Room::findOrFail($id);

        $rooms->delete();

        // return response()->json(['success' => 'Milestone deleted successfully'], 200);

        return redirect()->route('room.index')->with('success', 'Room deleted successfully!');
    }

    
}
