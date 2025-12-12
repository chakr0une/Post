<x-layout>
  <h2>Currently Available Posts</h2>
  
  <p>{{ $greeting }}</p>
  <ul>
    @foreach ($posts as $post )
        <li>
            <p>{{ $post['name'] }}</p>
            <a href="/posts/{{ $post['id'] }}">View Details</a>
        </li>
    @endforeach
  </ul>
</x-layout>