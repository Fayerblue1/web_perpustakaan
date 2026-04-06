@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
    <div class="hero">
        <h1>Selamat datang di website perpustakaan</h1>
        <p>Temukan ribuan macam buku mwnarik yang bisa kamu baca dan pinjam secara online.</p>
        <form action="{{ route('books.index') }}" class="hero-search" method="GET">
            <input type="text" name="search" value="{{ $search }}" placeholder="cari judul atau pengarang...">
            <button type="submit" class="">Cari</button>
        </form>
    </div>

    <div class="page-header-row">
        <div class="page-header">
            <h1>Koleksi buku</h1>
            <p>{{ $books->total() }} buku tersedia di perpustakaan</p>
        </div>
    @auth
        <a href="{{ route('my-books.create') }}" class="btn btn-primary">➕ Tambah Buku</a>
    @endauth
    </div>
    
    <div class="books-grid">
        @foreach ($books as $book)
            <div class="book-card">
                <a href="{{ route('books.show', $book) }}" class="book-link">
                    @if ($book->cover_image)
                        <img src="{{ Storage::url($book->cover_image) }}" alt="{{ $book->title }}" class="book-cover"> 
                    @else
                        <div class="book-cover-placeholder">
                            📖<span>No Cover</span>
                        </div>                           
                    @endif
                    <div class="book-info">
                        <h3 class="book-title">{{ $book->title }}</h3>
                        <p class="book-author">by {{ $book->author }}</p>
                    </div>
                </a>
            </div>
            
        @endforeach
    </div>

    {{-- <div class="pagination">
        @if ($books->onFirstPage())
            <span></span>
        @else
            <a href="{{  }}">← Sebelumnya</a>    
        @endif
    </div> --}}
@endsection