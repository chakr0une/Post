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
    @foreach ($posts as $post )
        <li>
            <p>{{ $post['name'] }}</p>
            <a href="/post/{{ $post['id'] }}">View Details</a>
        </li>
    @endforeach
  </ul>
  
</body>
</html>