<x-ui::nav-menu class="nav-menu-vertical" :selected="$selected">
    <x-ui::menu-item
        as="link"
        :link="route('dropdown-menu')"
        name="dropdown-menu"
        >Index</x-ui::menu-item>
    <x-ui::menu-item
        as="link"
        :link="route('dropdown-menu-position')"
        name="dropdown-menu-position"
        >Dropdown menu position</x-ui::menu-item>
    <x-ui::menu-item
        as="link"
        :link="route('dropdown-menu-buttons')"
        name="dropdown-menu-buttons"
        >Dropdown menu buttons</x-ui::menu-item>
    <x-ui::menu-item
        as="link"
        :link="route('dropdown-menu-configuration')"
        name="dropdown-menu-configuration"
        >Dropdown menu configuration</x-ui::menu-item>
</x-ui::nav-menu>