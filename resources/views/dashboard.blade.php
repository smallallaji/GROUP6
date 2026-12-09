<x-app-layout>
    <x-slot name="header"><h2 class="text-xl font-semibold text-gray-800">TeamBoard</h2></x-slot>
    <div class="py-8"><div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="grid gap-4 sm:grid-cols-3">
            <div class="rounded-md border border-gray-200 bg-white p-5"><p class="text-sm text-gray-500">Active employees</p><p class="mt-2 text-3xl font-semibold">{{ $employeeCount }}</p></div>
            <div class="rounded-md border border-gray-200 bg-white p-5"><p class="text-sm text-gray-500">Announcements</p><p class="mt-2 text-3xl font-semibold">{{ $announcementCount }}</p></div>
            <div class="rounded-md border border-gray-200 bg-white p-5"><p class="text-sm text-gray-500">Documents</p><p class="mt-2 text-3xl font-semibold">{{ $documentCount }}</p></div>
        </div>
        <div class="mt-6 rounded-md border border-gray-200 bg-white p-6"><h3 class="text-lg font-semibold">Recent announcements</h3><div class="mt-4 divide-y">@forelse($latestAnnouncements as $announcement)<a class="block py-3" href="{{ route('announcements.show', $announcement) }}"><span class="font-medium">{{ $announcement->title }}</span><span class="ml-2 text-sm text-gray-500">{{ $announcement->author?->name }}</span></a>@empty<p class="py-4 text-gray-500">No announcements yet.</p>@endforelse</div></div>
    </div></div>
</x-app-layout>
