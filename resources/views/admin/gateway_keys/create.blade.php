<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">New gateway key</h2>
    </x-slot>

    <div class="py-8 max-w-lg mx-auto sm:px-6 lg:px-8">
        <form method="post" action="{{ route('admin.gateway-keys.store') }}" class="bg-white shadow rounded-md p-6 space-y-4">
            @csrf
            <div>
                <label for="name" class="block text-sm font-medium text-gray-700">Label</label>
                <input type="text" name="name" id="name" required class="mt-1 w-full rounded-md border-gray-300" />
            </div>
            <div>
                <label for="allowed_reader_ids" class="block text-sm font-medium text-gray-700">Allowed reader IDs (optional)</label>
                <p class="text-xs text-gray-500">Comma or space separated. Leave blank to allow any reader.</p>
                <input type="text" name="allowed_reader_ids" id="allowed_reader_ids" class="mt-1 w-full rounded-md border-gray-300" />
            </div>
            <button type="submit" class="px-4 py-2 bg-gray-800 text-white text-sm rounded-md">Create</button>
        </form>
    </div>
</x-app-layout>