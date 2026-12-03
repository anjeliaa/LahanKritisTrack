@extends('errors.layout')
@section('tone', 'tone-orange')
@section('code', '429')
@section('caption', 'Terlalu banyak permintaan')
@section('label', 'Dibatasi sementara')
@section('icon')<path d="M12 14l4-4"/><path d="M3.3 17a9 9 0 1 1 17.4 0"/><path d="M5 20h14" />@endsection
@section('heading', 'Pelan-pelan dulu, ya')
@section('message', 'Anda mengirim terlalu banyak permintaan dalam waktu singkat (misalnya saat memakai chatbot). Tunggu sekitar satu menit lalu coba lagi.')
@section('actions')
    <button type="button" class="btn btn-primary" onclick="location.reload()"><svg viewBox="0 0 24 24"><path d="M21 12a9 9 0 1 1-3-6.7L21 8"/><path d="M21 3v5h-5"/></svg>Coba Lagi</button>
@endsection
