<x-layout>
    <div class="max-w-2xl mx-auto bg-white shadow-md rounded-lg p-6">
        <form action="{{ route('posts.store') }}" method="POST">
            @csrf
            <h1 class="text-2xl font-bold mb-6">Create a New Post</h1>
            {{-- Title --}}
            <label for="title">Title:</label>
            <input class="mt-1 block w-full rounded-md border-gray-300 bg-gray-100 p-2 focus:border-red-500 focus:ring-red-500" type="text" id="title" name="title" required value="{{ old('title') }}"/>

            {{-- Flairs (tags/categories) --}}
            <label for="flairs">Flairs:</label>
            <input class="mt-1 block w-full rounded-md border-gray-300 bg-gray-100 p-2 focus:border-red-500 focus:ring-red-500" type="text" id="flairs" name="flairs" required placeholder="Separate multiple flairs (tags) with commas." value="{{ old('flairs') }}"/>


            {{-- Body --}}
            <label for="body">Body:</label>
            <textarea class="mt-1 block w-full rounded-md border-gray-300 bg-gray-100 p-2 focus:border-red-500 focus:ring-red-500" rows="5t" id="body" name="body" required>
                {{ old('body') }}
            </textarea>

            <button class="inline-flex items-center px-4 py-2 bg-red-500 text-white font-semibold rounded-md hover:bg-red-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500" type="submit">Create Post</button>
        {{-- Validation Errors --}}

        @if ($errors->any())
        <ul class="px-4 py-3 bg-red-100">
            @foreach ($errors->all() as $error)
                <li class="my-2 text-red-500">{{ $error }}</li>
            @endforeach
        </ul>
        @endif
        </form>
    </div>
</x-layout>