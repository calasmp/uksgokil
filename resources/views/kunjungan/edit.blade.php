@extends('layouts.app')
@section('title', 'Ubah Kunjungan')

@section('content')
<div class="card col-md-8">
    <div class="card-body">
        <h4 class="mb-3">Ubah Kunjungan</h4>
        <form action="{{ route('kunjungan.update', $kunjungan) }}" method="POST">
            @csrf
            @method('PUT')
            @include('kunjungan._form')
            <button class="btn btn-warning">Simpan Perubahan</button>
            <a href="{{ route('kunjungan.index') }}" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</div>
@endsection