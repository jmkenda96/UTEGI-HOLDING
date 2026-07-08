@extends('layouts.admin')


@section('content')
<div class="container">
    <h1>View Image</h1>
    <img src="{{ asset('storage/'.$image->path) }}" alt="Image" class="img-fluid">
</div>
@endsection
