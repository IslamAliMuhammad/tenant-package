<div class="p-6">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold">Tenant Management</h1>
        <a href="{{ route('tenants.create') }}"
           class="inline-flex items-center px-3 py-2 text-sm font-medium text-white bg-indigo-600 rounded-lg hover:bg-indigo-700">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 mr-1" fill="none" viewBox="0 0 24 24"
                 stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M12 4v16m8-8H4"/>
            </svg>
            Create Tenant
        </a>
    </div>

    <!-- Success Banner -->
    @if (session('success'))
        <div class="mt-4 p-3 rounded bg-green-100 text-green-800 text-sm">
            {{ session('success') }}
        </div>
    @endif

    <!-- Table Card -->
    <div class="mt-6 bg-white shadow rounded-lg overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-2 text-left text-sm font-medium text-gray-700">Name</th>
                    <th class="px-4 py-2 text-left text-sm font-medium text-gray-700">Domain</th>
                    <th class="px-4 py-2 text-left text-sm font-medium text-gray-700">Database</th>
                    <th class="px-4 py-2 text-left text-sm font-medium text-gray-700">Status</th>
                    <th class="px-4 py-2 text-left text-sm font-medium text-gray-700">Created</th>
                    <th class="px-4 py-2 text-left text-sm font-medium text-gray-700">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 text-sm">
                @forelse ($tenants as $tenant)
                    <tr>
                        <td class="px-4 py-2">{{ $tenant->name }}</td>
                        <td class="px-4 py-2"><code class="text-xs">{{ $tenant->domain }}</code></td>
                        <td class="px-4 py-2"><code class="text-xs">{{ $tenant->database }}</code></td>
                        <td class="px-4 py-2">
                            <span class="px-2 py-1 rounded text-xs font-medium
                                {{ $tenant->status === 'active' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                {{ ucfirst($tenant->status) }}
                            </span>
                        </td>
                        <td class="px-4 py-2">{{ $tenant->created_at->format('Y-m-d') }}</td>
                        <td class="px-4 py-2 flex gap-2">
                            @if ($tenant->status === 'active')
                                <button wire:click="suspend({{ $tenant->id }})"
                                        class="px-2 py-1 text-xs text-gray-700 bg-gray-100 rounded hover:bg-gray-200">
                                    Suspend
                                </button>
                            @else
                                <button wire:click="activate({{ $tenant->id }})"
                                        class="px-2 py-1 text-xs text-gray-700 bg-gray-100 rounded hover:bg-gray-200">
                                    Activate
                                </button>
                            @endif

                            <button wire:click="delete({{ $tenant->id }})"
                                    wire:confirm="Are you sure? This will delete the tenant and their database!"
                                    class="px-2 py-1 text-xs text-white bg-red-600 rounded hover:bg-red-700">
                                Delete
                            </button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-4 text-center text-gray-500">
                            No tenants yet. Create your first tenant!
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
