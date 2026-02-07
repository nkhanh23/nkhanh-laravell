<h1>EDIT POST</h1>

<form method="POST" action="{{ route('posts.update',$post) }}">
    @csrf
    @method('PUT')

    <div>
        <input type="text" value="{{ old('title'.$post->title) }}" name="title" id="">
    </div>

    <div>
        <textarea name="content" id="" cols="30" rows="10">{{ old('content'.$post->content) }}</textarea>
    </div>

    <button type="submit">UPDATE</button>
</form>