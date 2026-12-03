@extends('errors.layout')
@section('tone', 'tone-amber')
@section('code', '403')
@section('caption', 'Akses ditolak')
@section('label', 'Akses dibatasi')
@section('icon')<rect x="4" y="11" width="16" height="10" rx="2.5"/><path d="M8 11V7a4 4 0 0 1 8 0v4"/><path d="M12 15.5v2" />@endsection
@section('heading', 'Area ini bukan untuk akun Anda')
@section('message', 'Anda tidak memiliki izin untuk membuka halaman ini. Beberapa fitur hanya tersedia untuk peran tertentu (Admin atau Petugas).')
@section('tips')
    <li>Pastikan Anda masuk dengan akun yang sesuai.</li>
    <li>Butuh akses tambahan? Hubungi Admin sistem.</li>
@endsection
