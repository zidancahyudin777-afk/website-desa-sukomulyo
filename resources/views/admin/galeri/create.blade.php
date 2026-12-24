@extends('layouts.admin')

@section('title', 'Tambah Dokumentasi Galeri')

@section('content')
    <div class="container">
        <div class="mb-4">
            <span class="editorial-eyebrow">Manajemen Konten Publik</span>
            <h1 class="editorial-title mb-0">Tambah Dokumentasi Galeri</h1>
        </div>

        <form action="{{ route('admin.galeri.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @include('admin.galeri._form')
        </form>
    </div>
@endsection
