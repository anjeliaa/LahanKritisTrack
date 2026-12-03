@php
    $kode = $exception->getStatusCode();
    $judul = [
        502 => ['Gerbang bermasalah', 'Server menerima respons yang tidak valid dari layanan lain. Biasanya sementara, coba lagi sebentar lagi.'],
        504 => ['Server terlalu lama merespons', 'Layanan membutuhkan waktu lebih lama dari batas yang diizinkan. Coba lagi sebentar lagi.'],
    ][$kode] ?? ['Ada yang tidak beres di sisi kami', 'Server mengalami kendala saat memproses permintaan Anda. Ini bukan kesalahan Anda, silakan coba lagi nanti.'];
@endphp
@extends('errors.layout')
@section('tone', 'tone-red')
@section('code', $kode)
@section('caption', 'Kesalahan server')
@section('label', 'Gangguan pada sistem')
@section('icon')<rect x="3" y="4" width="18" height="6" rx="2"/><rect x="3" y="14" width="18" height="6" rx="2"/><path d="M7 7h.01M7 17h.01"/><path d="m14 15.5 4 3"/><path d="m18 15.5-4 3"/>@endsection
@section('heading', $judul[0])
@section('message', $judul[1])
@section('actions')
    <button type="button" class="btn btn-primary" onclick="location.reload()"><svg viewBox="0 0 24 24"><path d="M21 12a9 9 0 1 1-3-6.7L21 8"/><path d="M21 3v5h-5"/></svg>Coba Lagi</button>
    <a class="btn btn-ghost" href="{{ url('/') }}">Ke Beranda</a>
@endsection
