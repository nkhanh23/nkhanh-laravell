@can('update', $post)
    <form action="/posts/{{ $post->id }}" method="POST">
    @csrf
    @method('PUT')
    <input type="text" name="title" value="{{ $post->title }}">
    <button type="submit">Update</button>
</form>
@endcan

@cannot('update', $post)
    Bạn không được quyền sửa
@endcannot