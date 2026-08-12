@extends('layouts.admin')

@section('title', 'Tambah Produk')

@section('content')
<form method="POST" action="{{ route('admin.produk.store') }}" enctype="multipart/form-data">
  @include('admin.produk._form')
</form>
@endsection
