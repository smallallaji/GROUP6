<x-app-layout>
    <x-slot name="header"><h2 class="text-xl font-semibold text-gray-800">Upload Document</h2></x-slot>
    <div class="py-8"><div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8"><form method="POST" action="{{ route('documents.store') }}" enctype="multipart/form-data" class="space-y-5 rounded-md border border-gray-200 bg-white p-6">@csrf
        <div><x-input-label for="title" value="Title" /><x-text-input id="title" name="title" class="mt-1 w-full" :value="old('title')" required /><x-input-error :messages="$errors->get('title')" /></div>
        <div><x-input-label for="description" value="Description" /><textarea id="description" name="description" rows="4" class="mt-1 w-full rounded-md border-gray-300">{{ old('description') }}</textarea></div>
        <div><x-input-label for="file" value="File" /><input id="file" name="file" type="file" required class="mt-1 block w-full text-sm text-gray-600"><p class="mt-1 text-xs text-gray-500">PDF, Office, text, or CSV. Maximum 10 MB.</p><x-input-error :messages="$errors->get('file')" /></div>
        <x-primary-button>Upload</x-primary-button>
    </form></div></div>
</x-app-layout>
