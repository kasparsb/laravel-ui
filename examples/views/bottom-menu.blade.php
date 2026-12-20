@php
    $menuItems = [
        'index' => [
            'label' => 'Index',
            'icon' => 'tabler-book-upload',
        ],
        'dropdown-menu' => [
            'label' => 'Dropdown menu',
            'icon' => 'tabler-brand-auth0',
        ],
        'calendar' => [
            'label' => 'Calendar',
            'icon' => 'tabler-brand-beats',
        ],
        'page' => [
            'label' => 'Page',
            'icon' => 'tabler-layout-dashboard',
        ],
        'prefixsufix' => [
            'label' => 'Prefix sufix',
            'icon' => 'tabler-chart-bar',
        ],
        'editabletable' => [
            'label' => 'Editable table',
            'icon' => 'tabler-checkup-list',
        ],
        'repeatable' => [
            'label' => 'Repeatable',
            'icon' => 'tabler-replace',
        ],
        'more' => [
            'label' => 'More',
            'icon' => 'tabler-dots',
        ],
    ];
if (!isset($activeMenu)) {
    $activeMenu = '';
}
@endphp
<x-ui::nav-menu
    selected="{{ $activeMenu }}"
    >
    @foreach ($menuItems as $menuName => $menuItem)

    @if ($menuName == 'more')
    <x-ui::menu-item
        menu="layout-modal-menu"
        menu-show="onclick"
        :name="$menuName"
        menu-position-at="parent:.layout-bottom-menu"
        menu-position-at-dir="right top"
        menu-position-dir="left top"
        menu-position-y-offset="0"
        menu-position-x-offset="0"
        >
        @if ($menuItem['icon'])
        <x-slot:prefix>
            <x-dynamic-component :component="$menuItem['icon']" />
        </x-slot>
        @endif

        {{ $menuItem['label'] }}
    </x-ui:menu-item>
    @else
    <x-ui::menu-item
        as="link"
        :name="$menuName"
        :link="route($menuName)"
        >
        @if ($menuItem['icon'])
        <x-slot:prefix>
            <x-dynamic-component :component="$menuItem['icon']" />
        </x-slot>
        @endif

        {{ $menuItem['label'] }}
    </x-ui:menu-item>
    @endif

    @endforeach
</x-ui::nav-menu>