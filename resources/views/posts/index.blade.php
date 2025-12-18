<x-layout>
  <h2>Currently Available Posts</h2>
  
  <ul>
    @foreach ($posts as $post )
        <li>
          <x-card href="/posts/{{ $post['id'] }}" :highlight="$post['age'] > 20">
            <h3>{{ $post['name'] }}</h3>
          </x-card>
        </li>
    @endforeach
  </ul>
</x-layout>