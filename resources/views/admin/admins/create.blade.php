@extends('layouts.admin')

@section('title', 'Tambah Administrator')

@section('content')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-6">
                <div class="mb-4">
                    <span class="editorial-eyebrow">Pengaturan Akses</span>
                    <h1 class="editorial-title mb-0">Tambah Administrator</h1>
                </div>

                <form action="{{ route('admin.admins.store') }}" method="POST">
                    @csrf
                    @include('admin.admins._form')
                </form>
            </div>
        </div>
    </div>
@endsection
