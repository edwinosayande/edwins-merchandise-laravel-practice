{{-- FILE LOCATION: resources/views/auth/register.blade.php --}}

@extends('layouts.app')
@section('title', 'Create Account')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="text-center mb-4">
                <h2>Create Your Account</h2>
                <p class="text-muted">Join Edwin's Merchandise and start shopping</p>
            </div>

            <div class="p-5 rounded-4" style="background:#fff; border:1px solid var(--em-border);">
                <form action="{{ route('register') }}" method="POST">
                    @csrf
                    <div class="row g-3">

                        <div class="col-12">
                            <label class="form-label">Full Name *</label>
                            <input type="text" name="name"
                                   class="form-control @error('name') is-invalid @enderror"
                                   value="{{ old('name') }}" placeholder="Your full name" required>
                            @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-12">
                            <label class="form-label">Email Address *</label>
                            <input type="email" name="email"
                                   class="form-control @error('email') is-invalid @enderror"
                                   value="{{ old('email') }}" placeholder="you@example.com" required>
                            @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-12">
                            <label class="form-label">Phone Number</label>
                            <input type="text" name="phone"
                                   class="form-control @error('phone') is-invalid @enderror"
                                   value="{{ old('phone') }}" placeholder="08012345678">
                            @error('phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        {{-- Password field with eye toggle --}}
                        <div class="col-md-6">
                            <label class="form-label">Password *</label>
                            <div class="input-group">
                                <input type="password" name="password" id="registerPassword"
                                       class="form-control @error('password') is-invalid @enderror"
                                       placeholder="Min. 8 characters" required>
                                <button class="btn btn-outline-secondary" type="button"
                                        onclick="togglePassword('registerPassword', 'registerEyeIcon')"
                                        title="Show/Hide Password">
                                    <i class="bi bi-eye" id="registerEyeIcon"></i>
                                </button>
                            </div>
                            @error('password') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                        </div>

                        {{-- Confirm Password field with eye toggle --}}
                        <div class="col-md-6">
                            <label class="form-label">Confirm Password *</label>
                            <div class="input-group">
                                <input type="password" name="password_confirmation" id="confirmPassword"
                                       class="form-control"
                                       placeholder="Repeat password" required>
                                <button class="btn btn-outline-secondary" type="button"
                                        onclick="togglePassword('confirmPassword', 'confirmEyeIcon')"
                                        title="Show/Hide Password">
                                    <i class="bi bi-eye" id="confirmEyeIcon"></i>
                                </button>
                            </div>
                        </div>

                        <div class="col-12 mt-2">
                            <button type="submit" class="btn btn-gold w-100 btn-lg">
                                Create Account <i class="bi bi-arrow-right ms-2"></i>
                            </button>
                        </div>

                    </div>
                </form>

                <hr class="my-4">
                <p class="text-center text-muted small mb-0">
                    Already have an account?
                    <a href="{{ route('login') }}" style="color:var(--em-gold)">Login here</a>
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
            input.type = 'text';                // Show the password
            icon.classList.remove('bi-eye');
            icon.classList.add('bi-eye-slash'); // Change to slashed eye
        } else {
            input.type = 'password';            // Hide the password
            icon.classList.remove('bi-eye-slash');
            icon.classList.add('bi-eye');       // Change back to normal eye
        }
    }
</script>

@endsection