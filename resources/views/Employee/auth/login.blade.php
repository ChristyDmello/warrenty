@extends('Dealer.layouts.auth')

@section('title', 'Employee Login')
@section('hero_title', 'Permission-based employee access for internal modules.')
@section('hero_text', 'Employees can sign in and only see the modules assigned to them from the database.')
@section('heading', 'Sign in as Employee')
@section('copy', 'Use your employee email or username. Your access to Dealers and Employees modules is controlled by module permissions stored in the database.')

@section('content')
    @if ($errors->has('login'))
        <div class="error-box">{{ $errors->first('login') }}</div>
    @endif

    <form method="POST" action="{{ route('employee.login.submit') }}">
        @csrf
        <div class="field">
            <label for="login">Email or Username</label>
            <input type="text" id="login" name="login" value="{{ old('login') }}" placeholder="employee@example.com" required>
        </div>
        <div class="field">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" placeholder="Enter your password" required>
        </div>
        <label class="remember" for="remember">
            <input type="checkbox" id="remember" name="remember" value="1" {{ old('remember', '1') ? 'checked' : '' }}>
            Keep me signed in
        </label>
        <button type="submit" class="submit-btn">Login to Employee Portal</button>
    </form>
@endsection
