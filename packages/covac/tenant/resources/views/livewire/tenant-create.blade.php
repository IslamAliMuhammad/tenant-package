<div class="max-w-2xl mx-auto py-6">
    <h1 class="text-3xl font-bold text-gray-900 dark:text-white mb-6">Create New Tenant</h1>

    <div class="bg-white dark:bg-gray-800 shadow rounded-lg p-6">
        <form wire:submit="save" class="space-y-6">
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                    Tenant Name
                </label>
                <input wire:model="name" 
                       type="text" 
                       placeholder="Acme Corporation"
                       class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white">
                @error('name') 
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                    Domain
                </label>
                <input wire:model="domain" 
                       type="text" 
                       placeholder="acme.covac"
                       class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white">
                @error('domain') 
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
                <!-- <p class="mt-1 text-sm text-gray-500">
                    Use format: <code class="px-1 bg-gray-100 dark:bg-gray-700 rounded">tenant-name.localhost</code> for local development
                </p> -->
            </div>

            <div class="flex gap-3 pt-4">
                <button type="submit" 
                        class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                    Create Tenant
                </button>
                <a href="{{ route('tenants.index') }}" 
                   class="px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700 text-gray-700 dark:text-gray-300">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>
