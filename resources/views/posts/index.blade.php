@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Daftar Post</h1>
    <a href="{{ route('posts.create') }}" class="btn btn-success mb-3">+ Tambah Post</a>

    @foreach($posts as $post)
        <div class="card mb-2">
            <div class="card-body">
                <h5>{{ $post->title }}</h5>
                <a href="{{ route('posts.show', $post) }}" class="btn btn-primary">Lihat</a>
            </div>
        </div>
    @endforeach
</div>
@endsection

