@extends('layouts.main')

@section('container')
<main class="form-registration w-100 m-auto" style="max-width: 400px; padding: 4px;">

    <h1 class="h3 mb-2 fw-normal text-center fw-bold">Registration Form</h1>
    <form action="/register" method="post">
        @csrf

        <div class="form-group">

            <div class="form-floating">
                <input type="text" name="name" class="form-control rounded-0 rounded-top @error('name') is-invalid @enderror" id="name" placeholder="Name" required value="{{ old('name') }}">
                <label for="name">Name</label>
                @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-floating">
                <input type="text" name="username" class="form-control rounded-0 @error('username') is-invalid @enderror" id="username" placeholder="Username" required value="{{ old('username') }}">
                <label for="username">Username</label>
                @error('username')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-floating">
                <input type="email" name="email" class="form-control rounded-0 @error('email') is-invalid @enderror" id="email" placeholder="Email address" required value="{{ old('email') }}">
                <label for="email">Email address</label>
                @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-floating">
                <input type="password" name="password" class="form-control rounded-0 rounded-bottom @error('password') is-invalid @enderror" id="password" placeholder="Password" required>
                <label for="password">Password</label>
                @error('password')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <button class="btn w-100 py-2 mt-3 text-white" style="background-color: #800000;" type="submit">Register</button>
    </form>

    <small class="d-block text-center mt-3">
        Already registered? <a href="/login" class="text-decoration-none" style="color: maroon;">Login</a>
    </small>
</main>

{{-- Tambahkan CSS khusus --}}
<style>
    /* Opsional: border input ikut merah saat fokus */
    .form-control:focus {
        border-color: #800000;
        box-shadow: 0 0 0 0.2rem rgba(128, 0, 0, 0.25);
    }
</style>
@endsection
