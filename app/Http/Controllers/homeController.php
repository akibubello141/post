<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;

class homeController extends Controller
{
    
        public function index()
    {
        $posts = Post::all();
        return view('home', compact('posts'));
    }

    public function create()
    {
        return view('create');
    }

    public function store(Request $request)
    {
       post::create([
        'title' => $request->title,
        'content' => $request->content 
       ]);
     
        return redirect('/');
    }
     public function edit($id){
        $post = Post::find($id);
        return view('edit', compact('post'));
     }

    public function delete($id)
{
    Post::destroy($id);
    return redirect('/');
}

     public function update(Request $request, $id)
{
    $post = Post::find($id);

    $post->update([
        'title' => $request->title,
        'content' => $request->content
    ]);

    return redirect('/');
}
}
