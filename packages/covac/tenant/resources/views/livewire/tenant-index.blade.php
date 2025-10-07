<div class="max-w-7xl mx-auto py-6">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-gray-900 dark:text-white">Tenant Management</h1>
        @can('create-tenants')
            <a href="{{ route('tenants.create') }}"
               class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                Create Tenant
            </a>
        @endcan
    </div>

    @if (session('success'))
        <div class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="mb-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded">
            {{ session('error') }}
        </div>
    @endif

    <div class="bg-white dark:bg-gray-800 shadow rounded-lg overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
            <thead class="bg-gray-50 dark:bg-gray-900">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Name</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Domain</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Database</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Status</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Created</th>
                    @canany(['suspend-tenants', 'delete-tenants'])
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">Actions</th>
                    @endcanany
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                @forelse ($tenants as $tenant)
                    <tr>
                        <td class="px-6 py-4 text-sm text-gray-900 dark:text-white">{{ $tenant->name }}</td>
                        <td class="px-6 py-4 text-sm text-gray-600 dark:text-gray-400"><code>{{ $tenant->domain }}</code></td>
                        <td class="px-6 py-4 text-sm text-gray-600 dark:text-gray-400"><code>{{ $tenant->database }}</code></td>
                        <td class="px-6 py-4">
                            <span class="px-2 py-1 text-xs rounded {{ $tenant->status === 'active' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                {{ ucfirst($tenant->status) }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-600 dark:text-gray-400">{{ $tenant->created_at->format('Y-m-d') }}</td>
                        @canany(['suspend-tenants', 'delete-tenants'])
                            <td class="px-6 py-4 text-sm space-x-2">
                                @can('suspend-tenants')
                                    @if ($tenant->status === 'active')
                                        <button wire:click="suspend({{ $tenant->id }})"
                                                class="text-orange-600 hover:text-orange-900">
                                            Suspend
                                        </button>
                                    @else
                                        <button wire:click="activate({{ $tenant->id }})"
                                                class="text-green-600 hover:text-green-900">
                                            Activate
                                        </button>
                                    @endif
                                @endcan

                                @can('delete-tenants')
                                    <button wire:click="delete({{ $tenant->id }})"
                                            wire:confirm="Are you sure? This will delete the tenant and their database!"
                                            class="text-red-600 hover:text-red-900">
                                        Delete
                                    </button>
                                @endcan
                            </td>
                        @endcanany
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-6 py-8 text-center text-gray-500">
                            No tenants yet. @can('create-tenants')Create your first tenant!@endcan
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
