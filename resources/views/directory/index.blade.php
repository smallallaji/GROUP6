<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800">Employee Directory</h2>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <form method="GET" class="mb-6 flex gap-3">
                <input name="search" value="{{ request('search') }}" placeholder="Search name, email, or title" class="w-full rounded-md border-gray-300">
                <x-primary-button>Search</x-primary-button>
            </form>
            @if(auth()->user()->isAdministrator())
                <div class="mb-4"><a href="{{ route('directory.create') }}" class="rounded-md bg-indigo-600 px-4 py-2 text-sm text-white">Add employee</a></div>
            @endif

            <div class="overflow-hidden rounded-md border border-gray-200 bg-white">
                <table class="w-full text-left">
                    <thead class="border-b bg-gray-50 text-sm text-gray-600">
                        <tr><th class="px-4 py-3">Name</th><th class="px-4 py-3">Department</th><th class="px-4 py-3">Title</th><th class="px-4 py-3">Email</th></tr>
                    </thead>
                    <tbody class="divide-y">
                        @forelse ($users as $user)
                            <tr class="hover:bg-gray-50">
                                <td class="px-4 py-3"><a class="font-medium text-indigo-700" href="{{ route('directory.show', $user) }}">{{ $user->name }}</a></td>
                                <td class="px-4 py-3">{{ $user->department?->name ?? 'Unassigned' }}</td>
                                <td class="px-4 py-3">{{ $user->job_title ?? '-' }}</td>
                                <td class="px-4 py-3">{{ $user->email }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="px-4 py-8 text-center text-gray-500">No employees found.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-4">{{ $users->links() }}</div>
        </div>
    </div>
</x-app-layout>
