@extends('layouts.app')
@section('title', 'Tambah Siswa')

@section('content')
<div class="card col-md-6">
    <div class="card-body">
        <h4 class="mb-3">Tambah Siswa</h4>
        <form action="{{ route('siswa.store') }}" method="POST">
            @csrf
            @include('siswa._form')
            <button class="btn btn-success">Simpan</button>
            <a href="{{ route('siswa.index') }}" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</div>
@endsection