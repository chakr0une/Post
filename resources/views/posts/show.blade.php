<x-layout>
  <h2>{{ $post->name }}</h2>
  <div class="bg-gray-200 p-4 rounded">
    <p><strong>Post name:</strong> {{ $post->name }}</p>
    <p><strong>Post title:</strong> {{ $post->title }}</p>
    <p><strong>Post flairs:</strong> {{ $post->flairs }}</p>
    <p>{{ $post->body }}</p>
  </div>

  <form action="{{ route('posts.destroy', $post->id) }}" method="Post">
    @csrf
    @method('DELETE')

    <button type="submit" class="btn my-4">Delete Post</button>
  </form>
</x-layout>