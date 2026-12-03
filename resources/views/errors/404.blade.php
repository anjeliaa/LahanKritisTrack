@extends('errors.layout')
@section('tone', 'tone-green')
@section('code', '404')
@section('caption', 'Tidak ditemukan')
@section('label', 'Halaman tidak ditemukan')
@section('icon')<circle cx="12" cy="10" r="3"/><path d="M12 21s-7-5.6-7-11a7 7 0 0 1 14 0c0 5.4-7 11-7 11z" opacity=".55"/><path d="m3 3 18 18"/>@endsection
@section('heading', 'Sepertinya Anda tersesat di lahan kosong')
@section('message', 'Halaman yang Anda cari tidak ada, sudah dipindahkan, atau alamatnya salah ketik. Tenang, peta dan data lahan kritis masih aman di tempatnya.')
@section('tips')
    <li>Periksa kembali alamat (URL) yang Anda ketik.</li>
    <li>Gunakan menu navigasi untuk menuju halaman yang dimaksud.</li>
    <li>Jika tautan ini berasal dari sistem kami, mohon laporkan ke Admin.</li>
@endsection
