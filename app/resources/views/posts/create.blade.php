@extends('layouts.app')

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

@section('content')
    <div class="container mt-4">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow-sm">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">新規投稿を作成</h5>
                    </div>
                    <div class="card-body">

                        <form action="{{ route('posts.store') }}" method="POST">
                            @csrf

                            <div class="mb-3">
                                <label for="text" class="form-label fs-5">いま何してる？</label>
                                <textarea class="form-control" id="text" name="body" rows="4" placeholder="ここにメッセージを入力してね！" required></textarea>
                            </div>

                            <div class="mb-4">
                                <label for="image" class="form-label fs-5">画像（任意）</label>
                                <input class="form-control" type="file" id="image" accept="image/*">
                            </div>

                            <div class="d-flex justify-content-between">
                                <a href="/posts" class="btn btn-outline-secondary">キャンセル</a>
                                <button type="submit" class="btn btn-primary">投稿する</button>
                            </div>
                        </form>


                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
