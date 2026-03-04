@extends('master')
@section('title', 'Profile Page')

@section('content')

<div class="d-flex justify-content-center align-items-center" style="min-height: 80vh;">
    <div class="card shadow" style="width: 100%; max-width: 700px;">
        <div class="card-header">
            <h3 class="text-center mb-0">My Profile</h3>
        </div>

        <div class="card-body">
            <p><strong>Name:</strong> {{ $user->name }}</p>
            <p><strong>Contact No.:</strong> {{ $user->phone }}</p>
            <p><strong>Email:</strong> {{ $user->email }}</p>
            <p><strong>Role:</strong> {{ ucfirst($user->role) }}</p>
        </div>

        <div class="card-footer d-flex justify-content-center gap-3">
            <form action="{{ route('profile.delete') }}" method="POST"
                onsubmit="return confirm('Are you sure you want to delete your profile?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger">
                    Delete Profile
                </button>
            </form>
            <a href="{{ route('profile.edit') }}" class="btn btn-warning">
                Edit
            </a>
        </div>
    </div>
</div>

@endsection
