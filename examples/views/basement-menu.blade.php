<x-ui::nav-menu>
    <x-ui::menu-item as="link" name="settings">
        <x-slot:prefix>
            <x-tabler-settings />
        </x-slot>
        Settings
    </x-ui:menu-item>
    <x-ui::menu-item as="link" name="logout" :link="route('logout')">
        <x-slot:prefix>
            <x-tabler-logout />
        </x-slot>
        Logout
    </x-ui::menu-item>
</x-ui::nav-menu>