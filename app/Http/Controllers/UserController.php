<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    public function index()
    {
        $users = User::orderByRaw("FIELD(status, 'Active' ,'Pending' ) DESC")->paginate(10);
        

        return view('user.index', compact('users'));
    }


    // Show the form to create a new room
    public function create()
    {
        return view('user.create');
    }

    // Store a newly created room
    public function store(Request $request)
    {
        // Validate and store the room here
        // Assuming you have a Room model, you'd save the data to the database.
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'address' => $request->address,
            'password' => Hash::make($request->password),
             'roles' => $request->roles
        ]);

       

        return redirect()->route('user.index')->with('success', 'Room created successfully!');
    }

    // Display the specified room
    public function show($id)
    {
        // Fetch room details based on ID (you would normally use a model here)
        $rooms = User::findOrFail($id);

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

        $users = User::findOrFail($id);
        $user = Auth::user();

        return view('user.edit',compact('users'));
    }

    // Update the specified room
    public function update(Request $request, $id)
    {
        // Validate and update the room here
        // You would normally use a Room model to update the data.



        $users = User::findOrFail($id);
       

        $users->name = $request->name;
        $users->email = $request->email;
        $users->phone = $request->phone;
        $users->address = $request->address;
        $users->status = $request->status;
        $users->roles = $request->roles;

        $users->save();


        return redirect()->route('user.index')->with('success', 'Room updated successfully!');
    }

    public function approve($id)
    {
        $user = User::findOrFail($id);
        $user->status = 'Active';
        $user->save();
    
        return redirect()->back()->with('success', 'User approved successfully.');
    }

    public function notapprove($id)
    {
        $user = User::findOrFail($id);
        $user->status = 'Pending';
        $user->save();
    
        return redirect()->back()->with('success', 'User not approved.');
    }

}
