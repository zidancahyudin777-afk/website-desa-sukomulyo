@extends('layouts.admin')

@section('title', 'Edit Destinasi Wisata')

@section('content')
    <div class="container">
        <div class="mb-4">
            <span class="editorial-eyebrow">Manajemen Potensi Desa</span>
            <h1 class="editorial-title mb-0">Edit Destinasi Wisata</h1>
        </div>

        <form action="{{ route('admin.wisata.update', $wisata) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PATCH')
            @include('admin.wisata._form')
        </form>
    </div>
@endsection
