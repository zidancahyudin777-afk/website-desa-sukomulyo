@extends('layouts.admin')

@section('title', 'Edit Dokumentasi Galeri')

@section('content')
    <div class="container">
        <div class="mb-4">
            <span class="editorial-eyebrow">Manajemen Konten Publik</span>
            <h1 class="editorial-title mb-0">Edit Dokumentasi Galeri</h1>
        </div>

        <form action="{{ route('admin.galeri.update', $galeri) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PATCH')
            @include('admin.galeri._form')
        </form>
    </div>
@endsection
