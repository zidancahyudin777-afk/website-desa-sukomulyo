@extends('layouts.admin')

@section('title', 'Edit Gambar Hero Beranda')

@section('content')
    <div class="container">
        <div class="mb-4">
            <span class="editorial-eyebrow">Manajemen Konten Publik</span>
            <h1 class="editorial-title mb-0">Edit Gambar Hero Beranda</h1>
        </div>

        <form action="{{ route('admin.hero.update', $hero) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PATCH')
            @include('admin.hero._form')
        </form>
    </div>
@endsection
