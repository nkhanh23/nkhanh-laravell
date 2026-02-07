<h1>CREATE POST</h1>

<form method="POST" action="{{ route('posts.store',$post) }}">
    @csrf

    <div>
        <input type="text" value="{{ old('title') }}" name="title" id="">
    </div>

    <div>
        <textarea name="content" id="" cols="30" rows="10">{{ old('content') }}</textarea>
    </div>

    <button type="submit">SAVE</button>
</form>