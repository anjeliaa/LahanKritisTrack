@extends('errors.layout')
@section('tone', 'tone-amber')
@section('code', '401')
@section('caption', 'Belum masuk')
@section('label', 'Perlu autentikasi')
@section('icon')<circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/>@endsection
@section('heading', 'Silakan masuk terlebih dahulu')
@section('message', 'Halaman ini hanya dapat dibuka setelah Anda login. Masuk dengan akun Admin atau Petugas untuk melanjutkan.')
@section('actions')
    <a class="btn btn-primary" href="{{ url('/login') }}"><svg viewBox="0 0 24 24"><path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/><path d="m10 17 5-5-5-5"/><path d="M15 12H3"/></svg>Masuk</a>
@endsection
