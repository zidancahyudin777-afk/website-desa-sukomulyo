@extends('layouts.admin')

@section('title', 'Edit Berita & Pengumuman')

@section('content')
    <div class="container">
        <div class="mb-4">
            <span class="editorial-eyebrow">Manajemen Konten Publik</span>
            <h1 class="editorial-title mb-0">Edit Berita &amp; Pengumuman</h1>
        </div>

        <form action="{{ route('admin.berita.update', $berita) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PATCH')
            @include('admin.berita._form')
        </form>
    </div>
@endsection
