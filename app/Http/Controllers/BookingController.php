<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Http\Request;

class BookingController extends Controller
{

    // Web Methods
    // List bookings for web
    public function showBooking()
    {
        $user = auth()->user();

        if ($user->role === 'admin') {
            $bookings = Booking::latest()->get();
        } else {
            $bookings = $user->bookings()->latest()->get();
        }

        return view('booking', compact('bookings'));
    }

    // Show Add Booking form
    public function create()
    {
        return view('add_booking');
    }

    // Store booking 
    public function store(Request $request)
    {
        $data = $request->validate([
            'guest_name' => 'required|string|max:255',
            'guest_email' => 'required|email|max:255',
            'guest_phone' => 'nullable|string|max:20',
            'room_type' => 'required|string',
            'check_in_date' => 'required|date',
            'check_out_date' => 'required|date|after_or_equal:check_in_date',
            'guests_count' => 'required|integer|min:1',
            'special_request' => 'nullable|string',
        ]);

        $data['user_id'] = auth()->id();
        $data['booking_status'] = 'pending';

        Booking::create($data);

        return redirect()->route('bookings')->with('success', 'Booking added successfully!');
    }

    // Show booking detail
    public function show($id)
    {
        $booking = Booking::findOrFail($id);
        return view('view_booking', compact('booking'));
    }

    // Show edit form
    public function edit($id)
    {
        $booking = Booking::findOrFail($id);
        $user = auth()->user();

        if ($user->role !== 'admin' && $booking->user_id !== $user->id) {
            abort(403, 'Unauthorized action.');
        }

        return view('edit_booking', compact('booking'));
    }

    // Update booking 
    public function update(Request $request, $id)
    {
        $booking = Booking::findOrFail($id);
        $user = auth()->user();

        if ($user->role === 'admin') {
            $data = $request->validate([
                'booking_status' => 'required|in:pending,confirmed,cancelled',
            ]);
        } else {
            if ($booking->user_id !== $user->id) {
                abort(403, 'Unauthorized action.');
            }

            $data = $request->validate([
                'guest_name' => 'required|string|max:255',
                'guest_email' => 'required|email|max:255',
                'guest_phone' => 'nullable|string|max:20',
                'room_type' => 'required|string',
                'check_in_date' => 'required|date',
                'check_out_date' => 'required|date|after_or_equal:check_in_date',
                'guests_count' => 'required|integer|min:1',
                'special_request' => 'nullable|string',
            ]);
        }

        $booking->update($data);

        return redirect()->route('bookings')->with('success', 'Booking updated successfully!');
    }

    // Delete booking 
    public function destroy($id)
    {
        $booking = Booking::findOrFail($id);
        $booking->delete();

        return redirect()->route('bookings')->with('success', 'Booking deleted successfully!');
    }

    // API Methods
    // List bookings for API
    public function indexApi()
    {
        $user = auth()->user();

        if ($user->role === 'admin') {
            $bookings = Booking::all();
        } else {
            $bookings = $user->bookings()->get();
        }

        return response()->json($bookings);
    }

    // Store booking API
    public function storeApi(Request $request)
    {
        $data = $request->validate([
            'guest_name' => 'required|string|max:255',
            'guest_email' => 'required|email|max:255',
            'guest_phone' => 'nullable|string|max:20',
            'room_type' => 'required|string',
            'check_in_date' => 'required|date',
            'check_out_date' => 'required|date|after_or_equal:check_in_date',
            'guests_count' => 'required|integer|min:1',
            'special_request' => 'nullable|string',
        ]);

        $data['user_id'] = auth()->id();
        $data['booking_status'] = 'pending';

        $booking = Booking::create($data);

        return response()->json([
            'message' => 'Booking created successfully',
            'booking' => $booking
        ]);
    }

    // Show a booking API
    public function showApi($id)
    {
        $booking = Booking::findOrFail($id);
        $user = auth()->user();

        if ($user->role !== 'admin' && $booking->user_id !== $user->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        return response()->json($booking);
    }

    // Update booking API
    public function updateApi(Request $request, $id)
    {
        $booking = Booking::findOrFail($id);
        $user = auth()->user();

        if ($user->role === 'admin') {
            $data = $request->validate([
                'booking_status' => 'required|in:pending,confirmed,cancelled',
            ]);
        } else {
            if ($booking->user_id !== $user->id) {
                return response()->json(['message' => 'Unauthorized'], 403);
            }

            $data = $request->validate([
                'guest_name' => 'required|string|max:255',
                'guest_email' => 'required|email|max:255',
                'guest_phone' => 'nullable|string|max:20',
                'room_type' => 'required|string',
                'check_in_date' => 'required|date',
                'check_out_date' => 'required|date|after_or_equal:check_in_date',
                'guests_count' => 'required|integer|min:1',
                'special_request' => 'nullable|string',
            ]);
        }

        $booking->update($data);

        return response()->json([
            'message' => 'Booking updated successfully',
            'booking' => $booking
        ]);
    }

    // Delete booking API
    public function destroyApi($id)
    {
        $booking = Booking::findOrFail($id);
        $user = auth()->user();

        if ($user->role !== 'admin' && $booking->user_id !== $user->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $booking->delete();

        return response()->json(['message' => 'Booking deleted successfully']);
    }
}
