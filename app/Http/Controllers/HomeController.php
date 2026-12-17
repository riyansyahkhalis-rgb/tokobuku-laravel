<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        // Mengambil semua data buku beserta data kategorinya
        $books = Book::with('category')->latest()->get();
        return view('pages.home', compact('books'));
    }
}