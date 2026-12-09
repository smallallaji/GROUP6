<x-app-layout>
    <x-slot name="header"><h2 class="text-xl font-semibold text-gray-800">Add Employee</h2></x-slot>
    <div class="py-8"><div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8"><form method="POST" action="{{ route('directory.store') }}" class="space-y-5 rounded-md border border-gray-200 bg-white p-6">@csrf
        <div class="grid gap-4 sm:grid-cols-2"><div><x-input-label for="name" value="Name" /><x-text-input id="name" name="name" class="mt-1 w-full" :value="old('name')" required /></div><div><x-input-label for="email" value="Email" /><x-text-input id="email" name="email" type="email" class="mt-1 w-full" :value="old('email')" required /></div></div>
        <div><x-input-label for="password" value="Temporary password" /><x-text-input id="password" name="password" type="password" class="mt-1 w-full" required /></div>
        <div class="grid gap-4 sm:grid-cols-2"><div><x-input-label for="role" value="Role" /><select id="role" name="role" class="mt-1 w-full rounded-md border-gray-300"><option value="employee">Employee</option><option value="manager">Manager</option><option value="administrator">Administrator</option></select></div><div><x-input-label for="department_id" value="Department" /><select id="department_id" name="department_id" class="mt-1 w-full rounded-md border-gray-300"><option value="">Unassigned</option>@foreach($departments as $department)<option value="{{ $department->id }}">{{ $department->name }}</option>@endforeach</select></div></div>
        <div class="grid gap-4 sm:grid-cols-2"><div><x-input-label for="job_title" value="Job title" /><x-text-input id="job_title" name="job_title" class="mt-1 w-full" :value="old('job_title')" /></div><div><x-input-label for="phone" value="Phone" /><x-text-input id="phone" name="phone" class="mt-1 w-full" :value="old('phone')" /></div></div>
        <div><x-input-label for="office_location" value="Office location" /><x-text-input id="office_location" name="office_location" class="mt-1 w-full" :value="old('office_location')" /></div>
        <input type="hidden" name="is_active" value="1"><x-primary-button>Add employee</x-primary-button>
    </form></div></div>
</x-app-layout>
