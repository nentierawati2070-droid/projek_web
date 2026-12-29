@extends('errors.layout')

@section('code', '419')
@section('title', 'Sesi berakhir')
@section('message', 'Halaman sudah terlalu lama terbuka. Muat ulang atau masuk kembali, lalu coba lagi.')
@section('actions')
    <a class="btn btn-primary" href="{{ route('admin.login') }}">Masuk kembali</a>
@endsection
