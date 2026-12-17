@extends('layouts.app')

@section('title', 'Beranda - KitaBuku')

@section('content')
    <!-- Header Text -->
    <div class="text-center mb-5 mt-3">
        <h1 class="display-4 fw-bold" style="color: #ffffff; text-shadow: 0 0 20px rgba(255, 215, 0, 0.4);">KitaBuku</h1>
        <p class="fs-5" style="color: #b0b0b0;">Toko Buku & Komik Bekas Paling Murah</p>
    </div>

    <!-- Katalog Buku -->
    <h3 class="mb-4" style="color: #ffffff;">Katalog Buku Terbaru</h3>
    
    @if($books->isEmpty())
        <div class="alert text-center" style="background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); color: #ccc;">
            Belum ada buku yang dijual. Silakan login dan tambahkan buku pertamamu!
        </div>
    @else
        <div class="row g-4 mb-5 justify-content-center">
            @foreach($books as $book)
                <div class="col-md-4 col-sm-6">
                    <div class="card-custom d-flex flex-column" style="height: 100%; overflow: hidden; padding: 0;">
                        
                        <!-- Bagian Gambar (Full Width di atas) -->
                        <div style="width: 100%; height: 350px; background: #0a0a0f; display: flex; justify-content: center; align-items: center; padding: 20px;">
                            @if($book->image)
                                <img src="{{ asset('storage/' . $book->image) }}" alt="{{ $book->title }}" style="max-width: 100%; max-height: 100%; object-fit: contain; filter: drop-shadow(0 10px 15px rgba(0,0,0,0.6));">
                            @else
                                <span class="text-muted">Tidak ada gambar</span>
                            @endif
                        </div>

                        <!-- Bagian Konten (Padding di sini) -->
                        <div class="p-4 d-flex flex-column" style="flex-grow: 1;">
                            <h4 class="fw-bold text-white mb-1" style="font-size: 1.25rem;">{{ $book->title }}</h4>
                            <p style="color: #a0a0a0; font-size: 0.9rem; margin-bottom: 15px;">{{ $book->author }}</p>
                            
                            <div class="mb-3">
                                <span style="background: rgba(76, 175, 80, 0.15); color: #4caf50; font-size: 0.8rem; padding: 5px 12px; border-radius: 50px; font-weight: 600;">
                                    {{ $book->category->name }}
                                </span>
                            </div>

                            <p style="color: #bbb; font-size: 0.85rem; line-height: 1.6; margin-bottom: 20px; flex-grow: 1;">
                                {{ Str::limit($book->description, 70) ?? 'Tidak ada deskripsi.' }}
                            </p>

                            <!-- Harga & Tombol -->
                            <div>
                                <p class="fs-4 fw-bold mb-3" style="color: #ffd700;">Rp {{ number_format($book->price, 0, ',', '.') }}</p>
                                
                                @php
                                    $noWA = "6282217237491"; 
                                    $pesan = "Halo Admin KitaBuku, saya mau beli buku " . $book->title . " dengan harga Rp " . number_format($book->price, 0, ',', '.');
                                    $linkWA = "https://wa.me/" . $noWA . "?text=" . urlencode($pesan);
                                @endphp
                                <a href="{{ $linkWA }}" target="_blank" class="btn w-100 fw-bold" style="background: linear-gradient(135deg, #25d366, #1ebe5d); color: white; border-radius: 12px; padding: 12px;">
                                    Beli via WA
                                </a>
                            </div>
                        </div>

                    </div>
                </div>
            @endforeach
        </div>
    @endif
@endsection