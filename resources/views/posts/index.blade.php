<h1>POSTS</h1>
@auth
    <a href="{{ route('posts.create') }}">CREATE</a>   
@endauth

<ul>
    @foreach ($posts as $post)
        <li>
            <h3><a href="{{ route('posts.show',$post) }}">Bài Viết: {{ $post->title }}</a></h3>
            <a href="{{ route('posts.edit',$post) }}">Edit</a>

            <form method="POST" action="{{ route('posts.destroy',$post) }}" style="display: inline">
                @csrf
                @method('DELETE')

                <button type="submit">DELETE</button>
            </form>
        </li>
    @endforeach 
</ul>


