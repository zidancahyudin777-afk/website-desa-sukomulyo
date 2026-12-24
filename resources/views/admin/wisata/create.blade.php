@extends('layouts.admin')

@section('title', 'Tambah Destinasi Wisata')

@section('content')
    <div class="container">
        <div class="mb-4">
            <span class="editorial-eyebrow">Manajemen Potensi Desa</span>
            <h1 class="editorial-title mb-0">Tambah Destinasi Wisata</h1>
        </div>

        <form action="{{ route('admin.wisata.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @include('admin.wisata._form')
        </form>
    </div>
@endsection
