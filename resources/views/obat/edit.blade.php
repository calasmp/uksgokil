@extends('layouts.app')
@section('title', 'Ubah Obat')

@section('content')
<div class="card col-md-6">
    <div class="card-body">
        <h4 class="mb-3">Ubah Obat</h4>
        <form action="{{ route('obat.update', $obat) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            @include('obat._form')
            <button class="btn btn-warning">Simpan Perubahan</button>
            <a href="{{ route('obat.index') }}" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</div>
@endsection