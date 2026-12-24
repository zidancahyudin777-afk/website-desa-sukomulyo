@extends('layouts.admin')

@section('title', 'Tambah Gambar Hero Beranda')

@section('content')
    <div class="container">
        <div class="mb-4">
            <span class="editorial-eyebrow">Manajemen Konten Publik</span>
            <h1 class="editorial-title mb-0">Tambah Gambar Hero Beranda</h1>
        </div>

        <form action="{{ route('admin.hero.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @include('admin.hero._form')
        </form>
    </div>
@endsection
