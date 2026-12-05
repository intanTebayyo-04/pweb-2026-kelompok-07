@extends('layouts.app')

@section('title', $pageTitle)
@section('page-title', $pageTitle)

@section('content')
<style>
    .module-placeholder {
        background: #fff;
        border: 1px solid #E5EAF1;
        border-radius: 14px;
        padding: 30px;
        color: #202B3C;
    }
    .module-placeholder h2 {
        color: #183B66;
        font-size: 21px;
        margin: 0 0 10px;
    }
    .module-placeholder p {
        color: #64748B;
        font-size: 13px;
        line-height: 1.7;
        margin: 0;
    }
    .module-placeholder .module-status {
        display: inline-block;
        margin-top: 20px;
        padding: 7px 12px;
        border-radius: 20px;
        background: #EAF2FB;
        color: #3478C8;
        font-size: 11px;
        font-weight: 700;
    }
</style>

<div class="module-placeholder">
    <h2>{{ $pageTitle }}</h2>
    <p>
        Halaman modul ini sudah terhubung dengan navigasi PresensiQ.
        Struktur dan fitur modul akan dikembangkan pada tahap pengerjaan berikutnya.
    </p>
    <span class="module-status">Fondasi halaman tersedia</span>
</div>
@endsection