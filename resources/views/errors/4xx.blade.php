@php
    $kode = $exception->getStatusCode();
    $judul = [
        400 => ['Permintaan tidak valid', 'Server tidak dapat memahami permintaan Anda. Coba ulangi dari halaman sebelumnya.'],
        405 => ['Metode tidak diizinkan', 'Cara akses ke halaman ini tidak diperbolehkan. Buka halaman melalui menu atau tautan yang tersedia.'],
        408 => ['Waktu permintaan habis', 'Koneksi terlalu lama merespons. Periksa jaringan Anda lalu coba lagi.'],
        413 => ['Berkas terlalu besar', 'Ukuran berkas yang diunggah melebihi batas. Kecilkan ukurannya lalu unggah ulang.'],
        422 => ['Data tidak dapat diproses', 'Data yang dikirim belum sesuai. Periksa isian Anda lalu coba lagi.'],
    ][$kode] ?? ['Permintaan tidak dapat dipenuhi', 'Terjadi masalah pada permintaan Anda. Silakan kembali dan coba lagi.'];
@endphp
@extends('errors.layout')
@section('tone', 'tone-amber')
@section('code', $kode)
@section('caption', 'Kesalahan permintaan')
@section('label', 'Permintaan bermasalah')
@section('icon')<path d="M14 3H7a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V8z"/><path d="M14 3v5h5"/><path d="m9.5 12.5 5 5"/><path d="m14.5 12.5-5 5"/>@endsection
@section('heading', $judul[0])
@section('message', $judul[1])
