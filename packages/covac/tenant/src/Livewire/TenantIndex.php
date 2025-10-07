<?php

namespace Covac\Tenant\Livewire;

use Livewire\Component;
use Covac\Tenant\Models\Tenant;

class TenantIndex extends Component
{
    public function suspend($tenantId)
    {
        if (!auth()->user()->can('suspend-tenants')) {
            session()->flash('error', 'Unauthorized action.');
            return;
        }

        $tenant = Tenant::findOrFail($tenantId);
        $tenant->update(['status' => 'suspended']);
        
        session()->flash('success', 'Tenant suspended successfully!');
    }

    public function activate($tenantId)
    {
        if (!auth()->user()->can('suspend-tenants')) {
            session()->flash('error', 'Unauthorized action.');
            return;
        }

        $tenant = Tenant::findOrFail($tenantId);
        $tenant->update(['status' => 'active']);
        
        session()->flash('success', 'Tenant activated successfully!');
    }

    public function delete($tenantId)
    {
        if (!auth()->user()->can('delete-tenants')) {
            session()->flash('error', 'Unauthorized action.');
            return;
        }

        $tenant = Tenant::findOrFail($tenantId);
        app(\Covac\Tenant\Services\TenantService::class)->deleteTenant($tenant);
        
        session()->flash('success', 'Tenant deleted successfully!');
    }

    public function render()
    {
        return view('tenant::livewire.tenant-index', [
            'tenants' => Tenant::latest()->get()
        ]);
    }
}
