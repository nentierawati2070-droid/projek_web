@extends('errors.layout')

@section('code', '403')
@section('title', 'Akses ditolak')
@section('message', 'Anda tidak memiliki izin untuk membuka halaman ini.')
@section('actions')
    <a class="btn btn-primary" href="{{ route('admin.login') }}">Masuk admin</a>
@endsection
