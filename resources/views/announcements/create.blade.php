<x-app-layout>
    <x-slot name="header"><h2 class="text-xl font-semibold text-gray-800">New Announcement</h2></x-slot>
    <div class="py-8"><div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8"><form method="POST" action="{{ route('announcements.store') }}" class="space-y-5 rounded-md border border-gray-200 bg-white p-6">@csrf
        <div><x-input-label for="title" value="Title" /><x-text-input id="title" name="title" class="mt-1 w-full" :value="old('title')" required /><x-input-error :messages="$errors->get('title')" /></div>
        <div><x-input-label for="body" value="Message" /><textarea id="body" name="body" rows="8" class="mt-1 w-full rounded-md border-gray-300" required>{{ old('body') }}</textarea><x-input-error :messages="$errors->get('body')" /></div>
        <div><x-input-label for="department_id" value="Department" /><select id="department_id" name="department_id" class="mt-1 w-full rounded-md border-gray-300"><option value="">Company-wide</option>@foreach($departments as $department)<option value="{{ $department->id }}" @selected(old('department_id') == $department->id)>{{ $department->name }}</option>@endforeach</select></div>
        <div class="grid gap-4 sm:grid-cols-2"><div><x-input-label for="published_at" value="Publish at" /><input id="published_at" name="published_at" type="datetime-local" value="{{ old('published_at') }}" class="mt-1 w-full rounded-md border-gray-300"></div><div><x-input-label for="expires_at" value="Expires at" /><input id="expires_at" name="expires_at" type="datetime-local" value="{{ old('expires_at') }}" class="mt-1 w-full rounded-md border-gray-300"></div></div>
        <x-primary-button>Publish</x-primary-button>
    </form></div></div>
</x-app-layout>
