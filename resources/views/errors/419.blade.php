@extends('errors.layout')
@section('tone', 'tone-amber')
@section('code', '419')
@section('caption', 'Sesi berakhir')
@section('label', 'Sesi kedaluwarsa')
@section('icon')<circle cx="12" cy="13" r="8"/><path d="M12 9v4l2.5 2"/><path d="M9 2h6"/>@endsection
@section('heading', 'Sesi Anda sudah berakhir')
@section('message', 'Halaman terlalu lama dibiarkan terbuka sehingga token keamanannya kedaluwarsa. Data yang belum disimpan mungkin perlu diisi ulang.')
@section('tips')
    <li>Muat ulang halaman, lalu ulangi aksi yang tadi dilakukan.</li>
    <li>Jika masih gagal, silakan masuk kembali.</li>
@endsection
@section('actions')
    <button type="button" class="btn btn-primary" onclick="location.reload()"><svg viewBox="0 0 24 24"><path d="M21 12a9 9 0 1 1-3-6.7L21 8"/><path d="M21 3v5h-5"/></svg>Muat Ulang</button>
    <a class="btn btn-ghost" href="{{ url('/login') }}">Masuk Kembali</a>
@endsection
