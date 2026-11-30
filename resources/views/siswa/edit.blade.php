@extends('layouts.app')
@section('title', 'Ubah Siswa')

@section('content')
<div class="card col-md-6">
    <div class="card-body">
        <h4 class="mb-3">Ubah Siswa</h4>
        <form action="{{ route('siswa.update', $siswa) }}" method="POST">
            @csrf
            @method('PUT')
            @include('siswa._form')
            <button class="btn btn-warning">Simpan Perubahan</button>
            <a href="{{ route('siswa.index') }}" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</div>
@endsection