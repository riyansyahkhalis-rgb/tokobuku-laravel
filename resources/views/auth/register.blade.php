@extends('layouts.app')

@section('title', 'Register')

@section('content')
<div class="row justify-content-center mt-5">
    <div class="col-md-5">
        <div class="card-custom p-4">
            <h3 class="text-center fw-bold mb-4" style="color: #ffd700;">Daftar Akun</h3>
            
            <form method="POST" action="{{ url('/register') }}">
                @csrf
                
                <div class="mb-3">
                    <label class="form-label text-white">Nama Lengkap</label>
                    <input type="text" name="name" class="form-control" required>
                    @error('name') <small class="text-danger">{{ $message }}</small> @enderror
                </div>
                
                <div class="mb-3">
                    <label class="form-label text-white">Email</label>
                    <input type="email" name="email" class="form-control" required>
                    @error('email') <small class="text-danger">{{ $message }}</small> @enderror
                </div>
                
                <div class="mb-3">
                    <label class="form-label text-white">Password (Min 8 Karakter)</label>
                    <input type="password" name="password" class="form-control" required>
                    @error('password') <small class="text-danger">{{ $message }}</small> @enderror
                </div>
                
                <div class="mb-4">
                    <label class="form-label text-white">Ulangi Password</label>
                    <input type="password" name="password_confirmation" class="form-control" required>
                </div>
                
                <button type="submit" class="btn btn-success w-100 fw-bold py-2" style="border-radius: 10px;">Daftar</button>
            </form>
            
            <p class="text-center mt-3 mb-0" style="color: #ccc;">
                Sudah punya akun? <a href="{{ route('login') }}" style="color: #66fcf1;">Login</a>
            </p>
        </div>
    </div>
</div>
@endsection