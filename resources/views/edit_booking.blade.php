@extends('master')

@section('title', 'Edit Booking Page')

@section('content')
<div class="container mt-5">

    <div class="row justify-content-center">
        <div class="col-md-6">

            <div class="card bg-light bg-opacity-75">
                <div class="card-header">
                    <h4 class="mb-0 text-center">Edit Booking Form</h4>
                </div>
                <div class="card-body">

                    @if(session('success'))
                        <div id="success-alert" class="alert alert-success">{{ session('success') }}</div>
                        <script>
                        setTimeout(function() {
                            const alert = document.getElementById('success-alert');
                            if(alert) alert.style.display = 'none';
                        }, 3000);
                        </script>
                    @endif

                    <form action="{{ route('bookings.update', $booking->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        @if(Auth::user()->role === 'admin')
                            <!-- Admin: Only  -->
                            <div class="mb-3">
                                <label for="booking_status" class="form-label">Booking Status</label>
                                <select name="booking_status" id="booking_status" class="form-select" required>
                                    <option value="pending" {{ $booking->booking_status == 'pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="confirmed" {{ $booking->booking_status == 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                                    <option value="cancelled" {{ $booking->booking_status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                                </select>
                            </div>
                        @else
                            <!-- Customer only -->
                            <div class="mb-3">
                                <label for="guest_name" class="form-label">Guest Name</label>
                                <input type="text" class="form-control" id="guest_name" name="guest_name"
                                    value="{{ old('guest_name', $booking->guest_name) }}" required>
                            </div>
                            <div class="mb-3">
                                <label for="guest_email" class="form-label">Email</label>
                                <input type="email" class="form-control" id="guest_email" name="guest_email"
                                    value="{{ old('guest_email', $booking->guest_email) }}" required>
                            </div>
                            <div class="mb-3">
                                <label for="guest_phone" class="form-label">Phone</label>
                                <input type="text" class="form-control" id="guest_phone" name="guest_phone"
                                    value="{{ old('guest_phone', $booking->guest_phone) }}">
                            </div>

                            <div class="mb-3">
                                <label for="room_type" class="form-label">Room Type</label>
                                <select class="form-select" name="room_type" id="room_type" required>
                                    <option value="">Select Room Type</option>
                                    <option value="Single" {{ $booking->room_type == 'Single' ? 'selected' : '' }}>Single</option>
                                    <option value="Double" {{ $booking->room_type == 'Double' ? 'selected' : '' }}>Double</option>
                                    <option value="Suite" {{ $booking->room_type == 'Suite' ? 'selected' : '' }}>Suite</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="check_in_date" class="form-label">Check-in Date</label>
                                <input type="date" class="form-control" id="check_in_date" name="check_in_date"
                                    value="{{ old('check_in_date', $booking->check_in_date) }}" required>
                            </div>
                            <div class="mb-3">
                                <label for="check_out_date" class="form-label">Check-out Date</label>
                                <input type="date" class="form-control" id="check_out_date" name="check_out_date"
                                    value="{{ old('check_out_date', $booking->check_out_date) }}" required>
                            </div>
                            <div class="mb-3">
                                <label for="guests_count" class="form-label">Number of Guests</label>
                                <input type="number" class="form-control" id="guests_count" name="guests_count"
                                    value="{{ old('guests_count', $booking->guests_count) }}" min="1" required>
                            </div>
                            <div class="mb-3">
                                <label for="special_request" class="form-label">Special Request</label>
                                <textarea class="form-control" id="special_request"
                                    name="special_request">{{ old('special_request', $booking->special_request) }}</textarea>
                            </div>
                        @endif

                        <div class="d-flex justify-content-center gap-5">
                            <a href="{{ route('bookings') }}" class="btn btn-danger flex-fill">Cancel</a>
                            <button type="submit" class="btn btn-primary flex-fill">Update</button>
                        </div>

                    </form>
                </div>
            </div>

        </div>
    </div>

</div>
@endsection
