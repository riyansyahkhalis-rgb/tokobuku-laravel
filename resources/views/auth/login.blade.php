@extends('layouts.app')

@section('title', 'Login')

@section('content')
<div class="row justify-content-center mt-5">
    <div class="col-md-5">
        <div class="card-custom p-4">
            <h3 class="text-center fw-bold mb-4" style="color: #ffd700;">Login</h3>
            
            <form method="POST" action="{{ url('/login') }}">
                @csrf
                
                <div class="mb-3">
                    <label class="form-label text-white">Email</label>
                    <input type="email" name="email" class="form-control" required>
                    @error('email') <small class="text-danger">{{ $message }}</small> @enderror
                </div>
                
                <div class="mb-4">
                    <label class="form-label text-white">Password</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
                
                <button type="submit" class="btn btn-primary w-100 fw-bold py-2" style="border-radius: 10px;">Masuk</button>
            </form>
            
            <p class="text-center mt-3 mb-0" style="color: #ccc;">
                Belum punya akun? <a href="{{ route('register') }}" style="color: #66fcf1;">Daftar</a>
            </p>
        </div>
    </div>
</div>
@endsection