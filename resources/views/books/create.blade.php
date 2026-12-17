@extends('layouts.app')

@section('title', 'Tambah Buku')

@section('content')
<div class="row justify-content-center mt-4">
    <div class="col-md-8">
        <div class="card-custom p-4">
            <h3 class="fw-bold mb-4" style="color: #ffd700;">Tambah Buku Baru</h3>
            
            <form action="{{ route('books.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                
                <div class="mb-3">
                    <label class="form-label text-white">Judul Buku</label>
                    <input type="text" name="title" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label text-white">Penulis</label>
                    <input type="text" name="author" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label text-white">Kategori</label>
                    <select name="category_id" class="form-select" required>
                        <option value="" style="color: black;">-- Pilih Kategori --</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" style="color: black;">{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label text-white">Harga (Rp)</label>
                    <input type="number" name="price" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label text-white">Foto Cover Buku (Opsional)</label>
                    <input type="file" name="image" class="form-control" accept="image/*">
                </div>
                <div class="mb-4">
                    <label class="form-label text-white">Deskripsi (Opsional)</label>
                    <textarea name="description" class="form-control" rows="3"></textarea>
                </div>

                <button type="submit" class="btn btn-success w-100 fw-bold py-2" style="border-radius: 10px;">Simpan Buku</button>
            </form>
        </div>
    </div>
</div>
@endsection