@extends('Dealer.layouts.auth')

@section('title', 'Dealer Register')
@section('hero_title', 'Start your dealer registration with the same visual experience.')
@section('hero_text', 'We will store your dealer details in the existing users table, mark the account as dealer, and keep it inactive until approval.')
@section('heading', 'Register as Dealer')
@section('copy', 'Complete the form below to create a dealer account request. New registrations are saved with inactive status until an admin approves them.')

@section('content')
    <form method="POST" action="{{ route('dealer.register.submit') }}">
        @csrf

        <div class="grid">
            <div class="field">
                <label for="firstname">First Name</label>
                <input type="text" id="firstname" name="firstname" value="{{ old('firstname') }}" required>
                @error('firstname')
                    <div class="field-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="field">
                <label for="lastname">Last Name</label>
                <input type="text" id="lastname" name="lastname" value="{{ old('lastname') }}">
                @error('lastname')
                    <div class="field-error">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="grid">
            <div class="field">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" value="{{ old('username') }}" required>
                @error('username')
                    <div class="field-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="field">
                <label for="mobile">Mobile Number</label>
                <input type="text" id="mobile" name="mobile" value="{{ old('mobile') }}" required>
                @error('mobile')
                    <div class="field-error">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="field">
            <label for="email">Email Address</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" required>
            @error('email')
                <div class="field-error">{{ $message }}</div>
            @enderror
        </div>

        <div class="grid">
            <div class="field">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>
                @error('password')
                    <div class="field-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="field">
                <label for="password_confirmation">Confirm Password</label>
                <input type="password" id="password_confirmation" name="password_confirmation" required>
            </div>
        </div>

        <button type="submit" class="submit-btn">Create Dealer Account</button>
    </form>

    <p class="switch-text">Already registered? <a href="{{ route('dealer.login') }}">Login here</a></p>
    <p class="meta-note">New dealer accounts are created with `group_id = 3` and `is_active = 0`.</p>
@endsection
