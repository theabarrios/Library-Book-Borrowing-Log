@extends('layouts.app')

@section('content')
<h3>Add Book</h3>
<form action="{{ route('books.store') }}" method="POST">
    @include('books._form')
</form>

@endsection