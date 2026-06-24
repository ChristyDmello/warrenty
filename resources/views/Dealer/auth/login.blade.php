@extends('Dealer.layouts.auth')

@section('title', 'Dealer Login')
@section('hero_title', 'Dealer access for warranty registration and tracking.')
@section('hero_text', 'Sign in with your registered dealer credentials to submit new warranty records, follow approvals, and manage customer details in one place.')
@section('heading', 'Sign in as Dealer')
@section('copy', 'Use the same dealer email or username created during registration. If your account is still under review, you will see a pending approval message.')

@section('content')
    @if ($errors->has('login'))
        <div class="error-box">{{ $errors->first('login') }}</div>
    @endif

    <form method="POST" action="{{ route('dealer.login.submit') }}">
        @csrf

        <div class="field">
            <label for="login">Email or Username</label>
            <input type="text" id="login" name="login" value="{{ old('login') }}" placeholder="dealer@example.com" required>
            @error('login')
                <div class="field-error">{{ $message }}</div>
            @enderror
        </div>

        <div class="field">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" placeholder="Enter your password" required>
            @error('password')
                <div class="field-error">{{ $message }}</div>
            @enderror
        </div>

        <label class="remember" for="remember">
            <input type="checkbox" id="remember" name="remember" value="1" {{ old('remember', '1') ? 'checked' : '' }}>
            Keep me signed in
        </label>

        <button type="submit" class="submit-btn">Login to Dealer Portal</button>
    </form>

    <p class="switch-text">Need dealer access? <a href="{{ route('dealer.register') }}">Create a registration request</a></p>
@endsection
