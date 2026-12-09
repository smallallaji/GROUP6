<x-app-layout>
    <x-slot name="header"><div class="flex items-center justify-between"><h2 class="text-xl font-semibold text-gray-800">Announcements</h2>@can('create', App\Models\Announcement::class)<a href="{{ route('announcements.create') }}" class="rounded-md bg-indigo-600 px-4 py-2 text-sm text-white">New announcement</a>@endcan</div></x-slot>
    <div class="py-8"><div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8">
        <div class="space-y-4">
            @forelse ($announcements as $announcement)
                <article class="rounded-md border border-gray-200 bg-white p-5"><div class="flex justify-between gap-4"><div><a href="{{ route('announcements.show', $announcement) }}" class="text-lg font-semibold text-gray-900">{{ $announcement->title }}</a><p class="mt-1 text-sm text-gray-500">{{ $announcement->author->name }} · {{ $announcement->published_at?->format('M j, Y') ?? 'Draft' }}</p></div>@if($announcement->department)<span class="text-sm text-gray-500">{{ $announcement->department->name }}</span>@endif</div><p class="mt-3 text-gray-700">{{ Str::limit($announcement->body, 220) }}</p></article>
            @empty
                <div class="rounded-md border border-gray-200 bg-white p-8 text-center text-gray-500">No announcements.</div>
            @endforelse
        </div>
        <div class="mt-4">{{ $announcements->links() }}</div>
    </div></div>
</x-app-layout>
