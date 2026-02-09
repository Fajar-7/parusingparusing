@extends('layouts.app')
@section('content')
    <h2>Dashboard Admin</h2>

    Total: {{ $total }} |
    Baru: {{ $baru }} |
    Diproses: {{ $diproses }} |
    Selesai: {{ $selesai }}

    <br><br>
    <a href="/admin/pengaduan">Semua Pengaduan</a> |
    <a href="/logout">Logout</a>
@endsection
