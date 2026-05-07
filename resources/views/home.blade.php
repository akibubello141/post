<!DOCTYPE html>
<html>
<head>
    <title>Blog App</title>

    <!-- Bootstrap CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">

    <h1 class="mb-4">All Posts</h1>

    <a href="/create" class="btn btn-primary mb-3">Add New Post</a>

    @foreach($posts as $post)
        <div class="card mb-3 shadow-sm">
            <div class="card-body">
                <h4 class="card-title">{{ $post->title }}</h4>
                <p class="card-text">{{ $post->content }}</p>
                <a href="/edit/{{ $post->id }}" class="btn btn-warning btn-sm">edit</a>

                <form action="/delete/{{$post->id}}" method="post" style="display:inline-block">
                    @csrf
                    <button type="submit" class="btn btn-danger">delete</button>
                </form>
            </div>
            
        </div>
    @endforeach
</div>

</body>
</html>