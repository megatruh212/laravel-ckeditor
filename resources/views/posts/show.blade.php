@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <div class="card shadow-sm">
        <div class="card-body">
            <h1 class="card-title">{{ $post->title }}</h1>
            
            <p class="text-muted mb-3">
                <small>Dipublikasikan pada: {{ $post->created_at->format('d M Y') }}</small>
            </p>

            <div class="content">
                {!! $post->content !!}
            </div>

            <a href="{{ route('posts.index') }}" class="btn btn-secondary mt-4">← Kembali</a>
        </div>
    </div>
</div>
@endsection
