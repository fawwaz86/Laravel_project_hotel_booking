@extends('master')

@section('title', 'Booking List Page')

@section('content')
<div class="container mt-5">

    <!-- Bookings List Card -->
    <div class="card bg-light bg-opacity-75">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h4 class="mb-0">Bookings List</h4>

            <!-- Only non-admin users can add booking -->
            @if(Auth::user()->role !== 'admin')
                <a href="{{ route('bookings.create') }}" class="btn btn-primary">Add Booking Room</a>
            @endif
        </div>

        <div class="card-body table-responsive">

            @php
                // Admin sees all bookings, normal users see only theirs
                $bookings = Auth::user()->role === 'admin'
                    ? \App\Models\Booking::latest()->get()
                    : Auth::user()->bookings;
            @endphp

            <table class="table table-bordered table-striped text-center">
                <thead class="table-dark">
                    <tr>
                        <th>#</th>
                        <th>Guest Name</th>
                        <th>Room Type</th>
                        <th>Check-in Date</th>
                        <th>Check-out Date</th>
                        <th>Booking Status</th>
                        @if(Auth::user()->role === 'admin')
                            <th>User</th>
                        @endif
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($bookings as $index => $booking)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $booking->guest_name }}</td>
                            <td>{{ $booking->room_type }}</td>
                            <td>{{ $booking->check_in_date }}</td>
                            <td>{{ $booking->check_out_date }}</td>
                            <td>{{ ucfirst($booking->booking_status) }}</td>

                            @if(Auth::user()->role === 'admin')
                                <td>{{ $booking->user->name }}</td>
                            @endif

                            <td>
                                <div class="d-flex justify-content-center gap-2">
                                    <a href="{{ route('bookings.show', $booking->id) }}" class="btn btn-info btn-sm">View</a>

                                    <!-- Allow edit if admin or owner -->
                                    @if(Auth::user()->role === 'admin' || $booking->user_id === Auth::id())
                                        <a href="{{ route('bookings.edit', $booking->id) }}" class="btn btn-warning btn-sm">Edit</a>
                                    @endif

                                    <!-- Delete (customer / owner ONLY, not admin) -->
                                    @if(Auth::user()->role !== 'admin' && $booking->user_id === Auth::id())
                                        <form action="{{ route('bookings.destroy', $booking->id) }}" method="POST"
                                            onsubmit="return confirm('Are you sure you want to delete this booking?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm">
                                                Delete
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ Auth::user()->role === 'admin' ? 8 : 7 }}" class="text-center">No bookings found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
