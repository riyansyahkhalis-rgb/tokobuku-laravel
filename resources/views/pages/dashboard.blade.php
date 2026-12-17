@extends('layouts.app')

@section('title', 'Dashboard Penjual')

@section('content')
    <div class="row justify-content-center mt-4">
        <div class="col-md-8">
            <div class="card-custom shadow p-4">
                <h3 class="fw-bold mb-4" style="color: #ffd700;">Dashboard Penjual</h3>
                
                <h5 class="text-white">Halo, <strong style="color: #66fcf1;">{{ auth()->user()->name }}</strong>!</h5>
                <p style="color: #b0b0b0;">Kelola buku yang mau kamu jual di sini.</p>
                
                <a href="{{ route('books.create') }}" class="btn btn-success mt-2 mb-4 fw-bold" style="border-radius: 10px;">+ Tambah Buku Baru</a>
                
                <hr style="border-color: rgba(255,255,255,0.1);">
                
                <h5 class="text-white mb-3">Daftar Buku Kamu:</h5>
                <ul class="list-group">
                    @foreach(\App\Models\Book::where('user_id', auth()->id())->get() as $book)
                        <li class="list-group-item d-flex justify-content-between align-items-center mb-2" style="background: rgba(255, 255, 255, 0.05); border: 1px solid rgba(255, 255, 255, 0.1); color: #fff; border-radius: 10px;">
                            <span>{{ $book->title }} - <strong style="color: #ffd700;">Rp {{ number_format($book->price, 0, ',', '.') }}</strong></span>
                            <div>
                                <a href="{{ route('books.edit', $book->id) }}" class="btn btn-warning btn-sm me-2 fw-bold">Edit</a>
                                
                                <form action="{{ route('books.destroy', $book->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm fw-bold" onclick="return confirm('Yakin mau hapus buku ini?')">Hapus</button>
                                </form>
                            </div>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
@endsection