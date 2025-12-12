
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Post App</title>
</head>
<body>
    <header>
        <nav>
            <a href="/post">All Posts</a>
            <a href="/post/create">Create New Post</a>
        </nav>
    </header>

    <main class="container">
        {{ $slot }}
    </main>
</body>
</html>