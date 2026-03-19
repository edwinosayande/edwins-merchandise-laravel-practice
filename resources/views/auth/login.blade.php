@extends('layouts.app')
@section('title', 'Login')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="text-center mb-4">
                <h2>Welcome Back</h2>
                <p class="text-muted">Login to your Edwin's Merchandise account</p>
            </div>

            <div class="p-5 rounded-4" style="background:#fff; border:1px solid var(--em-border);">
                <form action="{{ route('login') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">Email Address</label>
                        <input type="email" name="email"
                               class="form-control @error('email') is-invalid @enderror"
                               value="{{ old('email') }}" placeholder="you@example.com" required autofocus>
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Password</label>

                        {{-- Password field wrapped in input-group for the eye icon --}}
                        <div class="input-group">
                            <input type="password" name="password" id="loginPassword"
                                   class="form-control @error('password') is-invalid @enderror"
                                   placeholder="Enter your password" required>

                            {{-- Eye toggle button --}}
                            <button class="btn btn-outline-secondary" type="button" id="toggleLoginPassword"
                                    onclick="togglePassword('loginPassword', 'loginEyeIcon')"
                                    title="Show/Hide Password">
                                <i class="bi bi-eye" id="loginEyeIcon"></i>
                            </button>
                        </div>

                        @error('password')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <div class="form-check">
                            <input type="checkbox" class="form-check-input" name="remember" id="remember">
                            <label class="form-check-label small" for="remember">Remember me on this device</label>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-gold w-100 btn-lg">
                        Login <i class="bi bi-arrow-right ms-2"></i>
                    </button>
                </form>

                <hr class="my-4">
                <p class="text-center text-muted small mb-0">
                    Don't have an account?
                    <a href="{{ route('register') }}" style="color:var(--em-gold)">Create one now</a>
                </p>
            </div>
        </div>
    </div>
</div>

{{-- Show/Hide Password JavaScript --}}
<script>
    /**
     * Toggles a password field between visible and hidden.
     * @param {string} inputId  - the ID of the password input field
     * @param {string} iconId   - the ID of the eye icon inside the button
     */
    function togglePassword(inputId, iconId) {
        const input = document.getElementById(inputId);
        const icon  = document.getElementById(iconId);

        if (input.type === 'password') {
            input.type = 'text';              // Show the password
            icon.classList.remove('bi-eye');
            icon.classList.add('bi-eye-slash'); // Change icon to "eye with slash"
        } else {
            input.type = 'password';          // Hide the password again
            icon.classList.remove('bi-eye-slash');
            icon.classList.add('bi-eye');     // Change icon back to normal eye
        }
    }
</script>

@endsection