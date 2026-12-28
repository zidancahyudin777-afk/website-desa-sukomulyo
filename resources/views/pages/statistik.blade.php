@extends('layouts.app')

@section('title', 'Statistik Desa')
@section('meta_description', 'Statistik kependudukan dan data wilayah Pemerintah Desa Sukomulyo, Kecamatan Sepaku, Kabupaten Penajam Paser Utara.')

@section('content')

    <x-page-header
        title="Statistik Desa Sukomulyo"
        lead="Informasi statistik kependudukan dan data wilayah administratif Desa Sukomulyo, Kecamatan Sepaku, Kabupaten Penajam Paser Utara."
        :breadcrumbs="[['label' => 'Profil Desa', 'url' => route('profil.index')], ['label' => 'Statistik Desa']]"
    />

    {{-- TODO: isi konten statistik kependudukan dan demografi resmi Desa Sukomulyo --}}
    <section class="home-section" aria-labelledby="statistik-placeholder-title">
        <div class="container">
            <div class="layanan-notice-strip reveal">
                <svg class="layanan-notice-icon" xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" viewBox="0 0 16 16" aria-hidden="true">
                    <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14m0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16"/>
                    <path d="m8.93 6.588-2.29.287-.082.38.45.083c.294.07.352.176.288.469l-.738 3.468c-.194.897.105 1.319.808 1.319.545 0 1.178-.252 1.465-.598l.088-.416c-.2.176-.492.246-.686.246-.275 0-.375-.193-.304-.533zM9 4.5a1 1 0 1 1-2 0 1 1 0 0 1 2 0"/>
                </svg>
                <div>
                    <h2 id="statistik-placeholder-title" class="h5 font-editorial text-navy mb-1">Data sedang disiapkan</h2>
                    <p class="small text-muted-gov mb-0">
                        Data statistik kependudukan dan demografi resmi Desa Sukomulyo sedang dalam tahap verifikasi perangkat desa.
                    </p>
                </div>
            </div>

            <div class="mt-4 d-flex flex-wrap gap-3">
                <a href="{{ route('profil.index') }}" class="btn btn-gov-primary">Lihat Profil Desa</a>
                <a href="{{ route('struktur-organisasi') }}" class="btn btn-gov-outline">Lihat Struktur Organisasi</a>
            </div>
        </div>
    </section>

@endsection
