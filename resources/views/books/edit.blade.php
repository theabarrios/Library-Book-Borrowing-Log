@extends('layouts.app')

@section('content')
    <section>
        <h1 class="h3">Edit Book</h1>
        <form action="{{ route('books.update', $book) }}" method="POST">
            @method('PUT')
            @include('books._form')
        </form>
    </section>
@endsection