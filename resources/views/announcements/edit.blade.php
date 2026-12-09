<x-app-layout>
    <x-slot name="header"><h2 class="text-xl font-semibold text-gray-800">Edit Announcement</h2></x-slot>
    <div class="py-8"><div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8"><form method="POST" action="{{ route('announcements.update', $announcement) }}" class="space-y-5 rounded-md border border-gray-200 bg-white p-6">@csrf @method('PATCH')
        <div><x-input-label for="title" value="Title" /><x-text-input id="title" name="title" class="mt-1 w-full" :value="old('title', $announcement->title)" required /><x-input-error :messages="$errors->get('title')" /></div>
        <div><x-input-label for="body" value="Message" /><textarea id="body" name="body" rows="8" class="mt-1 w-full rounded-md border-gray-300" required>{{ old('body', $announcement->body) }}</textarea></div>
        <div><x-input-label for="department_id" value="Department" /><select id="department_id" name="department_id" class="mt-1 w-full rounded-md border-gray-300"><option value="">Company-wide</option>@foreach($departments as $department)<option value="{{ $department->id }}" @selected(old('department_id', $announcement->department_id) == $department->id)>{{ $department->name }}</option>@endforeach</select></div>
        <div class="grid gap-4 sm:grid-cols-2"><div><x-input-label for="published_at" value="Publish at" /><input id="published_at" name="published_at" type="datetime-local" value="{{ old('published_at', $announcement->published_at?->format('Y-m-d\\TH:i')) }}" class="mt-1 w-full rounded-md border-gray-300"></div><div><x-input-label for="expires_at" value="Expires at" /><input id="expires_at" name="expires_at" type="datetime-local" value="{{ old('expires_at', $announcement->expires_at?->format('Y-m-d\\TH:i')) }}" class="mt-1 w-full rounded-md border-gray-300"></div></div>
        <x-primary-button>Save changes</x-primary-button>
    </form></div></div>
</x-app-layout>
