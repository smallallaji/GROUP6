<x-app-layout>
    <x-slot name="header"><h2 class="text-xl font-semibold text-gray-800">Employee Profile</h2></x-slot>
    <div class="py-8">
        <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">
            <div class="rounded-md border border-gray-200 bg-white p-6">
                <h1 class="text-2xl font-semibold text-gray-900">{{ $user->name }}</h1>
                <p class="mt-1 text-gray-600">{{ $user->job_title ?? 'Team member' }}</p>
                @if(auth()->user()->isAdministrator())
                    <div class="mt-5 flex gap-3">
                        <a href="{{ route('directory.edit', $user) }}" class="rounded-md border px-4 py-2 text-sm">Edit employee</a>
                        @if($user->is_active)
                            <form method="POST" action="{{ route('directory.destroy', $user) }}" onsubmit="return confirm('Deactivate this employee?')">@csrf @method('DELETE')<button class="rounded-md border border-red-300 px-4 py-2 text-sm text-red-700">Deactivate</button></form>
                        @endif
                    </div>
                @endif
                <dl class="mt-6 grid gap-4 sm:grid-cols-2">
                    <div><dt class="text-sm text-gray-500">Department</dt><dd>{{ $user->department?->name ?? 'Unassigned' }}</dd></div>
                    <div><dt class="text-sm text-gray-500">Email</dt><dd>{{ $user->email }}</dd></div>
                    <div><dt class="text-sm text-gray-500">Phone</dt><dd>{{ $user->phone ?? '-' }}</dd></div>
                    <div><dt class="text-sm text-gray-500">Office</dt><dd>{{ $user->office_location ?? '-' }}</dd></div>
                </dl>
            </div>
        </div>
    </div>
</x-app-layout>
