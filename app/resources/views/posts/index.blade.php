@extends('layouts.app')

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

@section('content')
    <div class="container mt-4">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2>投稿一覧</h2>
                    <a href='#' class="btn btn-primary">新規投稿</a>
                </div>

                @forelse ($posts as $post)
                    <div class="card shadow-sm mb-4">
                        <svg aria-label="Placeholder: Thumbnail" class="bd-placeholder-img card-img-top" height="60"
                            preserveAspectRatio="xMidYMid slice" role="img" width="100%"
                            xmlns="http://www.w3.org/2000/svg">
                            <title>Placeholder</title>
                            <rect width="100%" height="100%" fill="#55595c"></rect>
                            <text x="50%" y="50%" fill="#eceeef" dy=".3em" text-anchor="middle">
                                投稿者： {{ $post->user->name ?? '不明' }}
                            </text>
                        </svg>
                        <div class="card-body">
                            <p class="card-text fs-5">{{ $post->body }}</p>
                            <div class="d-flex justify-content-between align-items-center">
                                <div class="btn-group">
                                    <button type="button" class="btn btn-sm btn-outline-secondary">詳細</button>
                                    <button type="button" class="btn btn-sm btn-outline-secondary">編集</button>
                                </div>
                                <small class="text-body-secondary">
                                    {{ $post->created_at->format('Y/m/d H:i') }}
                                </small>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="card text-center p-5 shadow-sm">
                        <p class="text-muted mb-0">まだ投稿がありません。最初の投稿をしてみよう！</p>
                    </div>
                @endforelse

            </div>
        </div>
    </div>
@endsection
