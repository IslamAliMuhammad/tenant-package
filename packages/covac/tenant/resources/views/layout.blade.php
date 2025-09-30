<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Tenant Management' }}</title>
    @fluxStyles
</head>
<body class="min-h-screen bg-zinc-50 dark:bg-zinc-900">
    <flux:sidebar sticky stashable class="bg-zinc-50 dark:bg-zinc-900 border-r border-zinc-200 dark:border-zinc-700">
        <flux:sidebar.toggle class="lg:hidden" icon="x-mark" />

        <flux:brand href="{{ route('dashboard') }}" logo="https://fluxui.dev/img/demo/logo.png" name="Covac Admin" class="px-2 dark:hidden" />
        <flux:brand href="{{ route('dashboard') }}" logo="https://fluxui.dev/img/demo/dark-mode-logo.png" name="Covac Admin" class="px-2 hidden dark:flex" />

        <flux:navlist variant="outline">
            <flux:navlist.item icon="home" href="{{ route('dashboard') }}">Dashboard</flux:navlist.item>
            <flux:navlist.item icon="building-office" href="{{ route('tenants.index') }}">Tenants</flux:navlist.item>
        </flux:navlist>

        <flux:spacer />

        <flux:navlist variant="outline">
            <flux:navlist.item icon="cog-6-tooth" href="{{ route('profile.edit') }}">Settings</flux:navlist.item>
        </flux:navlist>
    </flux:sidebar>

    <flux:header class="lg:hidden">
        <flux:sidebar.toggle class="lg:hidden" icon="bars-2" inset="left" />
        <flux:brand logo="https://fluxui.dev/img/demo/logo.png" name="Covac Admin" href="{{ route('dashboard') }}" class="dark:hidden" />
        <flux:brand logo="https://fluxui.dev/img/demo/dark-mode-logo.png" name="Covac Admin" href="{{ route('dashboard') }}" class="hidden dark:flex" />
    </flux:header>

    <flux:main class="p-6">
        {{ $slot }}
    </flux:main>

    @fluxScripts
</body>
</html>
