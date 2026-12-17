@extends('layouts.app')

@section('title', 'Edit Buku')

@section('content')
<div class="row justify-content-center mt-4">
    <div class="col-md-8">
        <div class="card-custom p-4">
            <h3 class="fw-bold mb-4" style="color: #ffd700;">Edit Buku</h3>
            
            <form action="{{ route('books.update', $book->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                
                <div class="mb-3">
                    <label class="form-label text-white">Judul Buku</label>
                    <input type="text" name="title" class="form-control" value="{{ $book->title }}" required>
                </div>
                <div class="mb-3">
                    <label class="form-label text-white">Penulis</label>
                    <input type="text" name="author" class="form-control" value="{{ $book->author }}" required>
                </div>
                <div class="mb-3">
                    <label class="form-label text-white">Kategori</label>
                    <select name="category_id" class="form-select" required>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ $book->category_id == $category->id ? 'selected' : '' }} style="color: black;">
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label text-white">Harga (Rp)</label>
                    <input type="number" name="price" class="form-control" value="{{ $book->price }}" required>
                </div>
                <div class="mb-3">
                    <label class="form-label text-white">Ganti Foto Cover (Biarkan kosong jika tidak diganti)</label>
                    <input type="file" name="image" class="form-control" accept="image/*">
                    
                    @if($book->image)
                        <small class="text-muted d-block mt-2">Gambar saat ini:</small>
                        <img src="{{ asset('storage/' . $book->image) }}" width="100" class="mt-1 rounded border border-secondary">
                    @endif
                </div>
                <div class="mb-4">
                    <label class="form-label text-white">Deskripsi (Opsional)</label>
                    <textarea name="description" class="form-control" rows="3">{{ $book->description }}</textarea>
                </div>

                <button type="submit" class="btn btn-warning w-100 fw-bold py-2 text-dark" style="border-radius: 10px;">Update Buku</button>
            </form>
        </div>
    </div>
</div>
@endsection