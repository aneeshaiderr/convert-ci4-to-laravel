@extends('layouts.auth')

@section('title', 'Signup')

@section('content')
<div class="card shadow">
    <div class="card-body p-4">
        <h2 class="text-center mb-4 fw-bold text-primary">Signup</h2>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('register') }}">
            @csrf
            <div class="mb-3">
                <input type="text" name="username" class="form-control" placeholder="Username" value="{{ old('username') }}" required autofocus>
            </div>
            <div class="row gx-2">
                <div class="col-md-6 mb-3">
                    <input type="text" name="first_name" class="form-control" placeholder="First Name" value="{{ old('first_name') }}" required>
                </div>
                <div class="col-md-6 mb-3">
                    <input type="text" name="last_name" class="form-control" placeholder="Last Name" value="{{ old('last_name') }}" required>
                </div>
            </div>
            <div class="mb-3">
                <input type="email" name="email" class="form-control" placeholder="Email" value="{{ old('email') }}" required>
            </div>
            <div class="mb-3">
                <input type="text" name="contact_no" class="form-control" placeholder="Contact Number" value="{{ old('contact_no') }}">
            </div>
            <div class="mb-3">
                <label for="role" class="form-label">Role</label>
                <select name="role" id="role" class="form-control" required>
                    <option value="">-- Select Role --</option>
                    <option value="user" {{ old('role') === 'user' ? 'selected' : '' }}>User (Guest)</option>
                    <option value="staff" {{ old('role') === 'staff' ? 'selected' : '' }}>Staff</option>
                    <option value="super-admin" {{ old('role') === 'super-admin' ? 'selected' : '' }}>Admin</option>
                </select>
            </div>
            <div class="mb-3">
                <input type="password" name="password" class="form-control" placeholder="Password" required>
            </div>
            <div class="mb-3">
                <input type="password" name="password_confirmation" class="form-control" placeholder="Confirm Password" required>
            </div>
            <div class="mt-4">
                <button type="submit" class="btn btn-primary w-100">Submit</button>
            </div>
        </form>
    </div>
    <div class="card-footer text-center bg-light">
        <p class="mb-0">Already have an account? <a href="{{ route('login') }}" class="fw-bold text-primary text-decoration-none">Login here</a></p>
    </div>
</div>
@endsection
