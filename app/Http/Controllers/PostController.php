<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class PostController extends Controller
{
    use AuthorizesRequests;

    //Cách tự động không cần  $this->authorize nữa
    public function __construct()
    {
        $this->authorizeResource(Post::class, 'post');
    }

    /**
     * Display a listing of the resource.
     * /posts
     */
    public function index()
    {
        //
        // $this->authorize('viewAny', Post::class);
        $posts = Post::latest()->get();
        return view('posts.index', compact('posts'));
    }

    /**
     * Display the specified resource.
     * /posts/{post}
     */
    public function show(Post $post)
    {
        //
        // $this->authorize('view', $post);
        return view('posts.show', compact('post'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Post $post)
    {
        //
        // $this->authorize('create', $post);
        return view('posts.create', compact('post'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, Post $post)
    {
        //
        // $this->authorize('create', $post);


        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'content' => ['required', 'string']
        ]);

        // $post = Post::create([
        //     ...$data,
        //     'user_id' => $request->user()->id,
        // ]);
        $post = $request->user()->posts()->create($data);

        return redirect()->route('posts.show', $post);
    }



    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Post $post)
    {
        //
        // $post = $post;
        // return view('dash', compact('post'));

        // $this->authorize('view', $post);
        return view('posts.edit', compact('post'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Post $post)
    {
        // check policy trong contrller
        // $this->authorize('update', $post);
        // Gọi PostPolicy và gọi đến phương thức update để check phân quyền -> user không đúng trả về 403
        // return "User duoc quyen sua va da update";
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'content' => ['required', 'string']
        ]);

        $post->update($data);

        return redirect()->route('posts.show', $post);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Post $post)
    {
        //
        // $this->authorize('delete', $post);
        $post->delete();
        return redirect()->route('posts.index');
    }
}
