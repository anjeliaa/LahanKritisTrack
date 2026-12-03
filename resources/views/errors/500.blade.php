@extends('errors.layout')
@section('tone', 'tone-red')
@section('code', '500')
@section('caption', 'Kesalahan server')
@section('label', 'Gangguan pada sistem')
@section('icon')<path d="M10.3 3.9 1.8 18a2 2 0 0 0 1.7 3h17a2 2 0 0 0 1.7-3L13.7 3.9a2 2 0 0 0-3.4 0z"/><path d="M12 9v4"/><path d="M12 17h.01"/>@endsection
@section('heading', 'Ada yang tidak beres di sisi kami')
@section('message', 'Server mengalami kendala saat memproses permintaan Anda. Ini bukan kesalahan Anda, dan kami sudah mencatat masalahnya.')
@section('tips')
    <li>Coba muat ulang halaman dalam beberapa saat.</li>
    <li>Jika masalah berulang, hubungi Admin dan sertakan waktu serta halaman di bawah.</li>
@endsection
@section('actions')
    <button type="button" class="btn btn-primary" onclick="location.reload()"><svg viewBox="0 0 24 24"><path d="M21 12a9 9 0 1 1-3-6.7L21 8"/><path d="M21 3v5h-5"/></svg>Coba Lagi</button>
    <a class="btn btn-ghost" href="{{ url('/') }}">Ke Beranda</a>
@endsection
