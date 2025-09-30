<?php

namespace Covac\Tenant\Livewire;

use Livewire\Component;
use Covac\Tenant\Services\TenantService;

class TenantCreate extends Component
{
    public $name = '';
    public $domain = '';

    protected $rules = [
        'name' => 'required|string|max:255',
        'domain' => 'required|string|unique:tenants,domain',
    ];

    public function save()
    {
        $this->validate();

        app(TenantService::class)->createTenant([
            'name' => $this->name,
            'domain' => $this->domain,
        ]);

        session()->flash('success', 'Tenant created successfully!');
        
        return redirect()->route('tenants.index');
    }

    public function render()
    {
        return view('tenant::livewire.tenant-create');
    }
}
