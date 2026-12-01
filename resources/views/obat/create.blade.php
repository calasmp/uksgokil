@extends('layouts.app')
@section('title', 'Tambah Obat')

@section('content')
<div class="card col-md-6">
    <div class="card-body">
        <h4 class="mb-3">Tambah Obat</h4>
        <form action="{{ route('obat.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @include('obat._form')
            <button class="btn btn-success">Simpan</button>
            <a href="{{ route('obat.index') }}" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</div>
@endsection