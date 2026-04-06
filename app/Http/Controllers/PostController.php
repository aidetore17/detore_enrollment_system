<?php

namespace App\Http\Controllers;

use App\Models\post;
use Illuminate\Http\Request;
//use Illuminate\Foundation\Auth\Access\AuthorizesRequests;


class PostController extends Controller
{
   // use AuthorizeRequests;

   /* public function _construct()
    {
        $this->authorizeResources(Post::class, 'post');
    }*/

    public function index() 
    {
        $posts = Post::with('user')
        ->latest()
        ->paginate(10);

        return view('posts.index', compact('posts'));
    }

    /**
     * Show theb form for creating a new resource.
     */

    public function create()
    {
        //
    }

    /**
     * store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'content' => 'required',
    ]);

    Post::create([
        'title' => $request->title,
        'content' =>$request->content,
        'user_id' => auth()->id(),
    ]);
    
     return redirect()->route('posts.index')->with('success', 'Post created successfully.');
    }
    /**
     * Display the specified resource.
     */
    public function show(post $post)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(post $post)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, post $post)
    {
        $request->validate([
            'title' => 'required',
            'content' => 'required',
        ]);
        $post->update($request->only('title', 'content'));

        return redirect()->route('posts.index')->with('success', 'Post updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(post $post)
    {
        $post->delete();
        return redirect()->route('posts.index')->with('success', 'Post deleted successfully.');
    }
}