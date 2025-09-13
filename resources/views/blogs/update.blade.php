<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Update Blog</title>
</head>
<body>
    <h2>Update Blog</h2>
    <form action="{{ route('blogs.update', $blog->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div>
            <label for="title">Title:</label>
            <input type="text" id="title" value="{{ $blog->title }}" name="title" required>
        </div>
        <div>
            <label for="content">Content:</label>
            <textarea id="content" name="content" required>{{ $blog->content }}</textarea>
        </div>
        <div>
            <label for="image">Image:</label>
            @if ($blog->image)
                <img src="{{ asset('images/' . $blog->image) }}" alt="Blog Image" width="200">
                <br>
                <small>Current Image</small>
            @endif
            <input type="file" id="image" name="image">
        </div>
        <button type="submit">Update Blog</button>
    </form>
    <a href="{{ route('blogs.index') }}">Back to Blogs</a>
</body>
</html>
