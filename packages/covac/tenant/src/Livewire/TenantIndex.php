<?php

namespace Covac\Tenant\Livewire;

use Livewire\Component;
use Covac\Tenant\Models\Tenant;

class TenantIndex extends Component
{
    public function suspend($tenantId)
    {
        $tenant = Tenant::findOrFail($tenantId);
        $tenant->update(['status' => 'suspended']);
        
        session()->flash('success', 'Tenant suspended successfully!');
    }

    public function activate($tenantId)
    {
        $tenant = Tenant::findOrFail($tenantId);
        $tenant->update(['status' => 'active']);
        
        session()->flash('success', 'Tenant activated successfully!');
    }

    public function delete($tenantId)
    {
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
