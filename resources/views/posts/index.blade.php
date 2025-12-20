<x-layout>
  <h2>Currently Available Posts</h2>
  
  <ul>
    @foreach ($posts as $post )
        <li>
          <x-card href="/posts/{{ $post->id }}">
            <h3>{{ $post->title }}</h3>
          </x-card>
        </li>
    @endforeach
  </ul>
</x-layout>