@extends('layouts.admin')

@section('title', 'Tambah Berita & Pengumuman')

@section('content')
    <div class="container">
        <div class="mb-4">
            <span class="editorial-eyebrow">Manajemen Konten Publik</span>
            <h1 class="editorial-title mb-0">Tambah Berita &amp; Pengumuman</h1>
        </div>

        <form action="{{ route('admin.berita.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @include('admin.berita._form')
        </form>
    </div>
@endsection
