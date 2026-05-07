<!DOCTYPE html>
<html>
<head>
    <title>Create Post</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">

    <h1 class="mb-4">Add New Post</h1>

    <form method="POST" action="/store" class="card p-4 shadow-sm">
        @csrf
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
        <div class="mb-3">
            <label class="form-label">Title</label>
            <input type="text" name="title" class="form-control" placeholder="Enter title">
        </div>

        <div class="mb-3">
            <label class="form-label">Content</label>
            <textarea name="content" class="form-control" rows="5" placeholder="Enter content"></textarea>
        </div>

        <button type="submit" class="btn btn-success">Save Post</button>
        <a href="/" class="btn btn-secondary">Back</a>
     
    </form>

</div>

</body>
</html>