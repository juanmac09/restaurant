<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Create Event
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <form method="POST" action="{{ route('events.store') }}">
                    @csrf

                    <div>
                        <label class="block">Title</label>
                        <input type="text" name="title" class="border rounded w-full p-2" value="{{ old('title') }}">
                        @error('title') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
                    </div>

                    <div class="mt-4">
                        <label class="block">Description</label>
                        <textarea name="description" class="border rounded w-full p-2">{{ old('description') }}</textarea>
                        @error('description') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
                    </div>

                    <div class="mt-4">
                        <label class="block">Date</label>
                        <input type="date" name="date" class="border rounded w-full p-2" value="{{ old('date') }}">
                        @error('date') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
                    </div>

                    <div class="mt-4">
                        <label class="block">Location</label>
                        <input type="text" name="location" class="border rounded w-full p-2" value="{{ old('location') }}">
                        @error('location') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
                    </div>

                    <div class="mt-6">
                        <button class="bg-blue-500 text-white px-4 py-2 rounded">Save</button>
                        <a href="{{ route('events.index') }}" class="ml-4 bg-gray-500 text-white px-4 py-2 rounded">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
