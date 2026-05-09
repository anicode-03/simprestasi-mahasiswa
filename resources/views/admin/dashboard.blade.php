@extends('layouts.admin')

@section('content')
    @include('admin.partials.dashboard.index')
    @include('admin.partials.verifikasi.index')
    @include('admin.partials.prestasi.index')
    @include('admin.partials.mahasiswa.index')
    @include('admin.partials.jurusan.index')
    @include('admin.partials.kategori.index')
@endsection