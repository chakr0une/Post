<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome To Post</title>
    @vite('resources/css/app.css')
</head>
<body class="text-center px-8 py-12">
    <h1>Welcome to the Post App</h1>
    <p>Click the button below to view the list of Post.</p>

    <a href="/posts" class="btn mt-4 inline-block">Post List!</a>
</body>
</html>