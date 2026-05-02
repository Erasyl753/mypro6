<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Articles') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 overflow-hidden shadow-sm sm:rounded-lg">
                <!-- Create Article Form -->
                <form action="{{ route('articles.store') }}" method="POST" class="mb-6">
                    @csrf
                    <div class="mb-4">
                        <label class="block font-medium text-sm text-gray-700">Title</label>
                        <input type="text" name="title" class="border-gray-300 focus:border-indigo-500 rounded-md shadow-sm w-full" required>
                    </div>
                    <div class="mb-4">
                        <label class="block font-medium text-sm text-gray-700">Content</label>
                        <textarea name="content" class="border-gray-300 focus:border-indigo-500 rounded-md shadow-sm w-full" rows="4" required></textarea>
                    </div>
                    <button type="submit" class="bg-gray-800 text-white px-4 py-2 rounded-md font-semibold text-xs uppercase tracking-widest hover:bg-gray-700">
                        Post Article
                    </button>
                </form>

                <hr class="my-6">

                <!-- Articles List -->
                @foreach($articles as $article)
                    <div class="mb-6 p-4 border rounded-lg">
                        <h3 class="font-bold text-lg">{{ $article->title }}</h3>
                        <p class="text-sm text-gray-500 mb-2">By {{ $article->user->name }} at {{ $article->created_at->format('M d, Y') }}</p>
                        <p class="text-gray-700">{{ $article->content }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</x-app-layout>