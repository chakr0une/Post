<x-layout>
  <h2>Currently Available Posts</h2>
  
  <ul>
    @foreach ($posts as $post )
        <li>
          <x-card href="{{ route('posts.show',$post->id) }}">
            <h3>{{ $post->title }}</h3>
            <div>
              <h3>{{ $post->name }}</h3>
              <p>{{ $post->user->name }}</p>
            </div>
          </x-card>
        </li>
    @endforeach
  </ul>

{{ $posts->links() }}
</x-layout>