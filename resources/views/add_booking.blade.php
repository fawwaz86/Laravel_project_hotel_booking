@extends('master')

@section('title', 'Booking Form')

@section('content')
    <div class="container mt-5">

        <div class="row justify-content-center">
            <div class="col-md-6">

                <div class="card bg-light bg-opacity-75">
                    <div class="card-header">
                        <h4 class="mb-0 text-center">Add Booking Form</h4>
                    </div>
                    <div class="card-body">
                        @if(session('success'))
                            <div class="alert alert-success">{{ session('success') }}</div>

                            <script>
                            // Hide alert after 3 seconds
                            setTimeout(function() {
                                const alert = document.getElementById('success-alert');
                                if(alert) alert.style.display = 'none';
                            }, 3000); // 3000ms = 3 seconds
                            </script>
                        @endif

                        <form action="{{ route('bookings.store') }}" method="POST">
                            @csrf
                            <!-- Guest Information -->
                            <div class="mb-3">
                                <label for="guest_name" class="form-label">Guest Name</label>
                                <input type="text" class="form-control" id="guest_name" name="guest_name"
                                    value="{{ old('guest_name') }}" required>
                            </div>
                            <div class="mb-3">
                                <label for="guest_email" class="form-label">Email</label>
                                <input type="email" class="form-control" id="guest_email" name="guest_email"
                                    value="{{ old('guest_email') }}" required>
                            </div>
                            <div class="mb-3">
                                <label for="guest_phone" class="form-label">Phone</label>
                                <input type="text" class="form-control" id="guest_phone" name="guest_phone"
                                    value="{{ old('guest_phone') }}">
                            </div>
                            <!-- Room Information -->
                            <div class="mb-3">
                                <label for="room_type" class="form-label">Room Type</label>
                                <select class="form-select" name="room_type" id="room_type" required>
                                    <option value="">Select Room Type</option>
                                    <option value="Single">Single</option>
                                    <option value="Double">Double</option>
                                    <option value="Suite">Suite</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="check_in_date" class="form-label">Check-in Date</label>
                                <input type="date" class="form-control" id="check_in_date" name="check_in_date" required>
                            </div>
                            <div class="mb-3">
                                <label for="check_out_date" class="form-label">Check-out Date</label>
                                <input type="date" class="form-control" id="check_out_date" name="check_out_date" required>
                            </div>
                            <div class="mb-3">
                                <label for="guests_count" class="form-label">Number of Guests</label>
                                <input type="number" class="form-control" id="guests_count" name="guests_count" value="1"
                                    min="1" required>
                            </div>
                            <div class="mb-3">
                                <label for="special_request" class="form-label">Special Request</label>
                                <textarea class="form-control" id="special_request"
                                    name="special_request">{{ old('special_request') }}</textarea>
                            </div>
                            <div class="d-flex justify-content-center gap-5">
                                <!-- Cancel -->
                                <a href="{{ route('bookings') }}" class="btn btn-danger">Cancel</a>
                                <!-- Submit -->
                                <button type="submit" class="btn btn-primary">Add Booking</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection