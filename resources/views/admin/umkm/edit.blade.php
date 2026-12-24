@extends('layouts.admin')

@section('title', 'Edit Katalog UMKM')

@section('content')
    <div class="container">
        <div class="mb-4">
            <span class="editorial-eyebrow">Manajemen Potensi Desa</span>
            <h1 class="editorial-title mb-0">Edit Katalog UMKM</h1>
        </div>

        <form action="{{ route('admin.umkm.update', $umkm) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PATCH')
            @include('admin.umkm._form')
        </form>
    </div>
@endsection
