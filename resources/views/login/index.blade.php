@extends('layouts.main')

@section('container')
<main class="form-signin w-100 m-auto" style="max-width: 400px; padding: 15px;">

        @if (session()->has('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
         @endif


         @if (session()->has('loginError'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('loginError') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
         @endif


        <h1 class="h3 mb-3 fw-normal text-center fw-bold">Please login</h1>
        <form action="/login" method="post">
            @csrf
        <div class="text-center mb-4">
        </div>
        <div class="form-floating mb-3">
            <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" id="email" placeholder="name@example.com" autofocus required value="{{ old ('email') }}">
            <label for="email">Email address</label>
        @error('email')
            <div class="invalid-feedback">
                {{ $message }}
            </div>
        @enderror
        <div class="form-floating mb-3">
            <input type="password" name="password" class="form-control" id="password" placeholder="Password" required>
            <label for="password">Password</label>
        </div>

        <button class="btn w-100 py-2 mt-3 text-white" style="background-color: #800000;"  type="submit">Login</button>
    </form>
    <small class="d-block text-center mt-3">Not registered?
        <a href="/register" class="text-decoration-none" style="color: maroon;">Register Now!</a>
    </small>

{{-- Tambahkan CSS khusus --}}
<style>
    /* Opsional: border input ikut merah saat fokus */
    .form-control:focus {
        border-color: #800000;
        box-shadow: 0 0 0 0.2rem rgba(128, 0, 0, 0.25);
    }
</style>

</main>
@endsection
