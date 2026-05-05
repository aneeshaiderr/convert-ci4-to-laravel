@extends('layouts.auth')

@section('title', 'Authentication')

@section('content')
<div class="card shadow">
    <div class="card-body p-4">
        <div class="text-center mb-4">
            <button id="login-tab" class="btn btn-outline-primary me-2 active" onclick="showLogin()">Login</button>
            <button id="signup-tab" class="btn btn-outline-primary" onclick="showSignup()">Signup</button>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Login Form -->
        <form id="login-form" method="POST" action="{{ route('login') }}" style="display: block;">
            @csrf
            <h3 class="text-center mb-4 fw-bold text-primary">Login</h3>
            <div class="mb-3">
                <input type="email" name="email" class="form-control" placeholder="Email" value="{{ old('email') }}" required autofocus>
            </div>
            <div class="mb-3">
                <input type="password" name="password" class="form-control" placeholder="Password" required>
            </div>
            <div class="mb-3 form-check">
                <input type="checkbox" class="form-check-input" id="remember_me" name="remember">
                <label class="form-check-label" for="remember_me">Remember me</label>
            </div>
            <div class="mt-4">
                <button type="submit" class="btn btn-primary w-100 btn-lg shadow-sm">Submit</button>
            </div>
        </form>

        <!-- Signup Form -->
        <form id="signup-form" method="POST" action="{{ route('register') }}" style="display: none;">
            @csrf
            <h3 class="text-center mb-4 fw-bold text-primary">Signup</h3>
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
                <input type="password" name="password" class="form-control" placeholder="Password" required>
            </div>
            <div class="mb-3">
                <input type="password" name="password_confirmation" class="form-control" placeholder="Confirm Password" required>
            </div>
            <div class="mt-4">
                <button type="submit" class="btn btn-success w-100 btn-lg shadow-sm">Submit</button>
            </div>
        </form>
    </div>
</div>

<script>
function showLogin() {
    document.getElementById('login-form').style.display = 'block';
    document.getElementById('signup-form').style.display = 'none';
    document.getElementById('login-tab').classList.add('active');
    document.getElementById('signup-tab').classList.remove('active');
}

function showSignup() {
    document.getElementById('login-form').style.display = 'none';
    document.getElementById('signup-form').style.display = 'block';
    document.getElementById('login-tab').classList.remove('active');
    document.getElementById('signup-tab').classList.add('active');
}
</script>
@endsection