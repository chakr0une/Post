
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Post App</title>
    @vite('resources/css/app.css')
</head>
<body>
    <header>
        <nav>
            <a href="/">Home</a>
            <a href={{ route("posts.index") }}>All Posts</a>
            <a href="{{ route('posts.create') }}">Create New Post</a>
        </nav>
    </header>

    <main class="container">
        {{ $slot }}
    </main>
</body>
</html>