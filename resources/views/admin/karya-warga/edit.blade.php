@extends('layouts.admin')

@section('title', 'Edit Karya Warga')

@section('content')
    <div class="container">
        <div class="mb-4">
            <span class="editorial-eyebrow">Manajemen Potensi Desa</span>
            <h1 class="editorial-title mb-0">Edit Karya &amp; Inovasi Warga</h1>
        </div>

        <form action="{{ route('admin.karya.update', $karya) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PATCH')
            @include('admin.karya-warga._form')
        </form>
    </div>
@endsection
