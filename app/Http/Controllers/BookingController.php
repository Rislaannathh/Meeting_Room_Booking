<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Booking;
use App\Models\Room;
use App\Models\User;
use Carbon\Carbon;

use Illuminate\Support\Facades\Auth;

class BookingController extends Controller
{
    public function index()
    {

        $bookings = Booking::where('user_id', Auth::id())->orderByRaw("FIELD(status, 'Active','Pending') DESC")->get();


        return view('booking.index', compact('bookings'));
    }

    public function dashboardIndex()
    {

        $totalrooms = Room::count();

        $totalusers = User::count();

        $totalbookings = Booking::count();

        return view('dashboard',['totalrooms'=>$totalrooms, 'totalusers'=>$totalusers, 'totalbookings' =>$totalbookings ,]);

    }
    // Show the form to create a new room
    public function create()
    {
        $rooms = Room::all();
        
        $bookings = Booking::with('room')->get();

    // Extract unique booked dates for calendar (for flatpickr)
    $bookedDates = $bookings->pluck('date')->map(function ($date) {
        return \Carbon\Carbon::parse($date)->format('Y-m-d');
    })->unique()->values()->toArray();

    // Prepare events for calendar 
    $events = [];

    foreach ($bookings as $booking) {
        if ($booking->room) {
        $events[] = [
            'title' => ' ' . $booking->room->name,
            'start' => $booking->date . 'T' . $booking->checkin,
            'end'   => $booking->date . 'T' . $booking->checkout,
            'color' => '#dc3545',
        ];
    }
    }

    return view('booking.create', [
        'rooms' => $rooms,
        'bookings' => $bookings,
        'bookedDates' => $bookedDates,
        'calendarEvents' => json_encode($events),
    ]);
    }

    // Store a newly created room
    public function store(Request $request)
    {
        // Validate and store the room here
        // Assuming you have a Room model, you'd save the data to the database.

        if (!in_array(Auth::user()->status, ['Active', 'Deactive'])) {
            return redirect()->route('booking.index')
                ->withErrors(['authorization_error' => 'You are not authorized to create a booking.']);
        }


        $request->validate([
            'date' => 'required|date_format:Y-m-d',
            'checkin' => 'required|date_format:g:i A',
            'checkout' => 'required|date_format:g:i A',
            'room_id' => 'required|exists:rooms,id',
        ]);

        $existingBooking = Booking::where('date', $request->date)
        ->where('room_id', $request->room_id)
        ->where(function ($query) use ($request) {
            $query->whereBetween('checkin', [$request->checkin, $request->checkout])
                  ->orWhereBetween('checkout', [$request->checkin, $request->checkout])
                  ->orWhere(function ($q) use ($request) {
                      $q->where('checkin', '<', $request->checkin)
                        ->where('checkout', '>', $request->checkout);
                  });
        })
        ->first();

    if ($existingBooking) {
        return redirect()->back()
            ->withInput()
            ->withErrors(['booking_error' => 'Room already occupied at this date and time.']);
    }

        Booking::create([
            'date' => $request->date,   
            'checkin' => Carbon::createFromFormat('g:i A', $request->checkin)->format('H:i:s'),
            'checkout' => Carbon::createFromFormat('g:i A', $request->checkout)->format('H:i:s'),
            'status' => $request->status,
            'user_id' => Auth::id(),
            'room_id' => $request->room_id,

        ]);



        return redirect()->route('booking.index')->with('success', 'Room created successfully!');
    }

    // Display the specified room
    public function show($id)
    {
        // Fetch room details based on ID (you would normally use a model here)
        $bookings = Booking::findOrFail($id);
        $rooms = Room::all(); 


        $data = [
            'title' => 'Show | Room Management',

            'bookings' => $bookings,

            'rooms' => $rooms


        ];

        return view('booking.show', $data);
    }

    // Show the form to edit an existing room
    public function edit($id)
    {
        // Fetch room details based on ID (you would normally use a model here)

        $bookings = Booking::findOrFail($id);
        $rooms = Room::all(); 


        return view('booking.edit', compact('bookings','rooms'));
    }

    // Update the specified room
    public function update(Request $request, $id)
    {
        // Validate and update the room here
        // You would normally use a Room model to update the data.



        $bookings = Booking::findOrFail($id);


        $bookings->date = $request->date;
        $bookings->checkin = $request->checkin;
        $bookings->checkout = $request->checkout;
        $bookings->user_id = Auth::id();
        $bookings->room_id = $request->room_id;

        $bookings->save();


        return redirect()->route('booking.index')->with('success', 'Room updated successfully!');
    }

    // Remove the specified room
    public function destroy($id)
    {
        

        $bookings = Booking::findOrFail($id);

        $bookings->delete();


        return redirect()->route('booking.index')->with('success', 'Room deleted successfully!');
    }


    public function cancel($id)
{
    $booking = Booking::findOrFail($id);
    
   

    $booking->status = 'Canceled';
    $booking->save();

    return redirect()->back()->with('success', 'Booking canceled successfully.');
}


// edit user details

public function editUser($id)
{

    $bookings = Booking::findOrFail($id);
 $users = User::find($bookings->user_id);
  

    return view('booking.user', compact('bookings', 'users'));
}

public function updateUser(Request $request, Booking $booking)
{
    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email',
        'phone' => 'nullable|string|max:20',
        'address' => 'nullable|string|max:500',
    ]);

    $user = User::find($booking->user_id);

    if ($user) {
        $user->update([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'address' => $request->address,
        ]);

        return redirect()->route('booking.index')->with('success', 'User details updated successfully.');
    }

    return redirect()->back()->with('error', 'User not found.');
}



public function booking()
    {
        // Delete the room based on the ID
        // You would normally use a Room model to delete the data.

        $bookings = Booking::with(['user', 'room'])->orderByRaw("FIELD(status, 'Active' ,'Pending') DESC")->paginate(10);

        return view('booking.booking', compact('bookings'));    
    }

    public function editBooking($id)
    {
        $bookings = Booking::findOrFail($id);
        $rooms = Room::all(); 
    
        return view('booking.editbooking', compact('bookings', 'rooms'));
    }

    public function updateBooking(Request $request, $id)
    {

    
        $booking = Booking::findOrFail($id);
    
        $booking->date = $request->date;
        $booking->checkin = $request->checkin;
        $booking->checkout = $request->checkout;
        $booking->status = $request->status;

        $booking->save();
    
        return redirect()->route('booking.booking')->with('success', 'Booking updated successfully.');
    }

}
