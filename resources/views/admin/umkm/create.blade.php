@extends('layouts.admin')

@section('title', 'Tambah Katalog UMKM')

@section('content')
    <div class="container">
        <div class="mb-4">
            <span class="editorial-eyebrow">Manajemen Potensi Desa</span>
            <h1 class="editorial-title mb-0">Tambah Katalog UMKM</h1>
        </div>

        <form action="{{ route('admin.umkm.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @include('admin.umkm._form')
        </form>
    </div>
@endsection
