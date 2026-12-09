<x-app-layout>
    <x-slot name="header"><h2 class="text-xl font-semibold text-gray-800">Announcement</h2></x-slot>
    <div class="py-8"><div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8"><article class="rounded-md border border-gray-200 bg-white p-6">
        <h1 class="text-2xl font-semibold text-gray-900">{{ $announcement->title }}</h1>
        <p class="mt-2 text-sm text-gray-500">Posted by {{ $announcement->author->name }}{{ $announcement->department ? ' to '.$announcement->department->name : '' }}</p>
        <div class="mt-6 whitespace-pre-line text-gray-700">{{ $announcement->body }}</div>
        @can('update', $announcement)<div class="mt-8 flex gap-3"><a href="{{ route('announcements.edit', $announcement) }}" class="rounded-md border px-4 py-2 text-sm">Edit</a><form method="POST" action="{{ route('announcements.destroy', $announcement) }}" onsubmit="return confirm('Delete this announcement?')">@csrf @method('DELETE')<button class="rounded-md border border-red-300 px-4 py-2 text-sm text-red-700">Delete</button></form></div>@endcan
    </article></div></div>
</x-app-layout>
