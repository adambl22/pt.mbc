@extends('layouts.app')

@section('title', 'Detail Kain')

@section('content')

<div class="container py-5">

    {{-- Tombol kembali --}}
    <div class="mb-4">
        <a href="{{ route('kain.index') }}"
           class="btn btn-outline-secondary">
            &larr; Kembali ke Katalog Kain
        </a>
    </div>

    {{-- Detail Kain --}}
    <div class="project-detail-card">

        {{-- Header --}}
        <div class="project-detail-header">
            <span class="badge
                {{ $kain->stok > 0
                    ? 'bg-success'
                    : 'bg-danger' }}">
                {{ $kain->stok > 0 ? 'Tersedia' : 'Stok Habis' }}
            </span>

            <h2 class="project-title mt-3">
                {{ $kain->nama_kain ?? 'Tanpa Nama' }}
            </h2>

            <p class="project-subtitle">
                {{ $kain->jenis_kain ?? 'Detail informasi kain' }}
            </p>
        </div>

        {{-- Gambar Kain --}}
        @if ($kain->gambar)
            <div class="project-detail-image-wrapper">
                <img
                    src="{{ asset('img/' . $kain->gambar) }}"
                    alt="Gambar {{ $kain->nama_kain }}"
                    class="project-detail-image"
                >
            </div>
        @endif

        {{-- Informasi Kain --}}
        <div class="project-detail-body">

            <div class="row g-4">

                {{-- Deskripsi --}}
                <div class="col-12">

                    <div class="detail-info-box">
                        <h5 class="detail-label">
                            Deskripsi Kain
                        </h5>

                        <p class="detail-value">
                            {{ $kain->deskripsi ?? 'Belum ada deskripsi kain.' }}
                        </p>
                    </div>

                </div>

                {{-- Jenis Kain --}}
                <div class="col-md-6">

                    <div class="detail-info-box">
                        <h5 class="detail-label">
                            Jenis Kain
                        </h5>

                        <p class="detail-value">
                            {{ $kain->jenis_kain ?? 'Belum ditentukan' }}
                        </p>
                    </div>

                </div>

                {{-- Warna --}}
                <div class="col-md-6">

                    <div class="detail-info-box">
                        <h5 class="detail-label">
                            Warna
                        </h5>

                        <p class="detail-value">
                            {{ $kain->warna ?? 'Belum ditentukan' }}
                        </p>
                    </div>

                </div>

                {{-- Stok --}}
                <div class="col-md-6">

                    <div class="detail-info-box">
                        <h5 class="detail-label">
                            Stok Tersedia
                        </h5>

                        <p class="detail-value">
                            {{ $kain->stok ?? 0 }} meter
                        </p>
                    </div>

                </div>

                {{-- Harga per meter --}}
                <div class="col-md-6">

                    <div class="detail-info-box">
                        <h5 class="detail-label">
                            Harga / Meter
                        </h5>

                        <p class="detail-value">
                            Rp {{ number_format($kain->harga_per_meter ?? 0, 0, ',', '.') }}
                        </p>
                    </div>

                </div>

            </div>

            {{-- Tombol bawah --}}
            <div class="mt-4">
                <a href="{{ route('kain.index') }}"
                   class="btn btn-primary">
                    Kembali ke Katalog Kain
                </a>
            </div>

        </div>

    </div>

</div>

{{-- CSS halaman detail --}}
<style>
    .project-detail-card {
        background: #fff;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
    }

    .project-detail-header {
        padding: 30px;
        border-bottom: 1px solid #eee;
    }

    .project-title {
        font-size: 30px;
        font-weight: 700;
        color: #212529;
    }

    .project-subtitle {
        color: #6c757d;
        margin-bottom: 0;
    }

    .project-detail-image-wrapper {
        padding: 25px 30px 0;
    }

    .project-detail-image {
        width: 100%;
        max-height: 450px;
        object-fit: contain;
        background: #f8f9fa;
        border-radius: 12px;
    }

    .project-detail-body {
        padding: 30px;
    }

    .detail-info-box {
        height: 100%;
        padding: 20px;
        background: #f8f9fa;
        border-radius: 10px;
        border: 1px solid #eee;
    }

    .detail-label {
        font-size: 15px;
        font-weight: 600;
        color: #6c757d;
        margin-bottom: 12px;
    }

    .detail-value {
        font-size: 16px;
        line-height: 1.8;
        color: #212529;
        margin-bottom: 0;
        overflow-wrap: anywhere;
        white-space: pre-line;
    }

    @media (max-width: 576px) {
        .project-detail-header,
        .project-detail-body {
            padding: 20px;
        }

        .project-detail-image-wrapper {
            padding: 20px 20px 0;
        }

        .project-title {
            font-size: 24px;
        }
    }
</style>

@endsection