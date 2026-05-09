@extends('layouts.mahasiswa')

@section('sections')
    @include('mahasiswa.partials.dashboard')
    @include('mahasiswa.partials.pengajuan')
    @include('mahasiswa.partials.pengaturan')
@endsection

@push('modals')
    @include('mahasiswa.partials.modals')
@endpush