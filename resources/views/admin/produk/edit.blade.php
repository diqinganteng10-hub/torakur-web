@extends('layouts.admin')

@section('title', 'Edit Produk')

@section('content')
<form method="POST" action="{{ route('admin.produk.update', $produk) }}" enctype="multipart/form-data">
  @include('admin.produk._form')
</form>
@endsection
