<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // データベースから投稿（Post）をすべて最新順で取得する
        $posts=Post::latest()->get();
        // 「posts.index」という名前の画面（ビュー）を開いて、そこに取得したデータを渡す
        return view('posts.index', compact('posts'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // create.blade.phpを開く
        return view('posts.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // 入力した文字（body）が空欄じゃないかチェック
        $request->validate([
            'body' => 'required|max:140',  // 必須で140文字まで
        ]);
        // DBの「posts」テーブルに新しいレコードを保存
        Post::create([
            'body' => $request->body,  // 入力された本文
            'user_id' => auth()->id(),  // ログインしているユーザーID
        ]);
        // 保存が終わったら「投稿一覧画面」へ遷移
        return redirect()->route('posts.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(Post $post)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Post $post)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Post $post)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Post $post)
    {
        //
    }
}
