@extends('master')

@section('title', 'Booking Details')

@section('content')
<div class="container mt-5">

    <div class="row justify-content-center">
        <div class="col-md-6">

            <div class="card bg-light bg-opacity-75">
                <div class="card-header">
                    <h4 class="mb-0 text-center">Booking Details</h4>
                </div>
                <div class="card-body">
                    <!-- Booking Information -->
                    <div class="mb-3">
                        <label class="form-label fw-bold">Guest Name:</label>
                        <p class="form-control-plaintext">{{ $booking->guest_name }}</p>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Email:</label>
                        <p class="form-control-plaintext">{{ $booking->guest_email }}</p>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Phone:</label>
                        <p class="form-control-plaintext">{{ $booking->guest_phone ?? '-' }}</p>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Room Type:</label>
                        <p class="form-control-plaintext">{{ $booking->room_type }}</p>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Check-in Date:</label>
                        <p class="form-control-plaintext">{{ $booking->check_in_date }}</p>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Check-out Date:</label>
                        <p class="form-control-plaintext">{{ $booking->check_out_date }}</p>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Number of Guests:</label>
                        <p class="form-control-plaintext">{{ $booking->guests_count }}</p>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Special Request:</label>
                        <p class="form-control-plaintext">{{ $booking->special_request ?? '-' }}</p>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Booking Status:</label>
                        <p class="form-control-plaintext">{{ ucfirst($booking->booking_status) }}</p>
                    </div>
                    
                    <div class="d-flex gap-2">
                        <a href="{{ route('bookings') }}" class="btn btn-danger flex-fill">Back</a>
                        <a href="{{ route('bookings.edit', $booking->id) }}" class="btn btn-warning flex-fill">Edit</a>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection
