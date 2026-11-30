@extends('layouts.app')
@section('title', 'Catat Kunjungan')

@section('content')
<div class="card col-md-8">
    <div class="card-body">
        <h4 class="mb-3">Catat Kunjungan</h4>
        <form action="{{ route('kunjungan.store') }}" method="POST">
            @csrf
            @include('kunjungan._form')
            <button class="btn btn-success">Simpan</button>
            <a href="{{ route('kunjungan.index') }}" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</div>
@endsection