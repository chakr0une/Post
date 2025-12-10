<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Post App</title>
</head>
<body>
  <h2>Currently Available Posts</h2>
  
  <p>{{ $greeting }}</p>
  <ul>
    <li>Post List</li>
    <li>
        <a href="/post/{{ $posts[0]['id'] }}">{{ $posts[0]['name'] }}</a>
    </li>
    <li>
        <a href="/post/{{ $posts[1]['id'] }}">{{ $posts[1]['name'] }}</a>
    </li>
  </ul>
  
</body>
</html>