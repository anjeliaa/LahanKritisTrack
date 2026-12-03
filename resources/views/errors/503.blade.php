@extends('errors.layout')
@section('tone', 'tone-blue')
@section('code', '503')
@section('caption', 'Sedang dipelihara')
@section('label', 'Pemeliharaan sistem')
@section('icon')<path d="M14.7 6.3a4 4 0 0 0-5.4 5.4L3 18l3 3 6.3-6.3a4 4 0 0 0 5.4-5.4l-2.6 2.6-2.4-.6-.6-2.4z"/>@endsection
@section('heading', 'Kami sedang merapikan lahan')
@section('message', 'LahanKritisTrack sedang menjalani pemeliharaan atau pembaruan singkat. Layanan akan segera kembali normal.')
@section('tips')
    <li>Halaman ini memuat ulang sendiri setiap 30 detik.</li>
    <li>Tidak ada data Anda yang hilang selama pemeliharaan.</li>
@endsection
@section('autoretry', '1')
@section('actions')
    <button type="button" class="btn btn-primary" onclick="location.reload()"><svg viewBox="0 0 24 24"><path d="M21 12a9 9 0 1 1-3-6.7L21 8"/><path d="M21 3v5h-5"/></svg>Muat Ulang</button>
@endsection
