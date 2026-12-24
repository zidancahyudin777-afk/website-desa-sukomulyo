@extends('layouts.admin')

@section('title', 'Tambah Karya Warga')

@section('content')
    <div class="container">
        <div class="mb-4">
            <span class="editorial-eyebrow">Manajemen Potensi Desa</span>
            <h1 class="editorial-title mb-0">Tambah Karya &amp; Inovasi Warga</h1>
        </div>

        <form action="{{ route('admin.karya.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @include('admin.karya-warga._form')
        </form>
    </div>
@endsection
