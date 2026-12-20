@php
    $menuItems = [
        'index' => [
            'label' => 'Index',
            'icon' => 'tabler-book-upload',
        ],
        'menu' => [
            'label' => 'Menu',
            'icon' => 'tabler-menu-deep',
        ],
        'card' => [
            'label' => 'Card',
            'icon' => 'tabler-credit-card-pay',
        ],
        'aspect-ratio' => [
            'label' => 'Aspect ratio',
            'icon' => 'tabler-aspect-ratio',
        ],
        'dropdown-menu' => [
            'label' => 'Dropdown menu',
            'icon' => 'tabler-brand-auth0',
        ],
        'badge' => [
            'label' => 'Badge',
            'icon' => 'tabler-badge-cc',
        ],
        'calendar' => [
            'label' => 'Calendar',
            'icon' => 'tabler-brand-beats',
        ],
        'pagination' => [
            'label' => 'Pagination',
            'icon' => 'tabler-message-reply',
        ],
        'buttons' => [
            'label' => 'Buttons',
            'icon' => 'tabler-circle-caret-down',
        ],
        'buttonvariants' => [
            'label' => 'Button variants',
            'icon' => 'tabler-brand-kickstarter',
        ],
        'button-actions' => [
            'label' => 'Button Actions',
            'icon' => 'tabler-current-location',
        ],
        'filesingle' => [
            'label' => 'File Single',
            'icon' => 'tabler-brand-itch',
        ],
        'fileupload' => [
            'label' => 'File upload',
            'icon' => 'tabler-bucket-off',
        ],
        'radio-buttons' => [
            'label' => 'Radio buttons',
            'icon' => 'tabler-building-castle',
        ],
        'fields' => [
            'label' => 'Fields',
            'icon' => 'tabler-building-circus',
        ],
        'field-components' => [
            'label' => 'Field components',
            'icon' => 'tabler-tool',
        ],
        'field-select-empty-state' => [
            'label' => 'Field select empty state',
            'icon' => 'tabler-building-circus',
        ],
        'form' => [
            'label' => 'Form',
            'icon' => 'tabler-forms',
        ],
        'avatars' => [
            'label' => 'Avatars',
            'icon' => 'tabler-candy',
        ],
        'stacks' => [
            'label' => 'Stacks',
            'icon' => 'tabler-car-crane',
        ],
        'tabs' => [
            'label' => 'Tabs',
            'icon' => 'tabler-dog',
        ],
        'editabletable' => [
            'label' => 'Editable table',
            'icon' => 'tabler-checkup-list',
        ],
        'table' => [
            'label' => 'Table',
            'icon' => 'tabler-table',
        ],
        'repeatable' => [
            'label' => 'Repeatable',
            'icon' => 'tabler-replace',
        ],
        'datetime' => [
            'label' => 'Date time',
            'icon' => 'tabler-chef-hat',
        ],
        'prefixsufix' => [
            'label' => 'Prefix sufix',
            'icon' => 'tabler-chart-bar',
        ],
        'width' => [
            'label' => 'Width',
            'icon' => 'tabler-cat',
        ],
        'empty-state' => [
            'label' => 'Empty state',
            'icon' => 'tabler-clock-24',
        ],
        'page' => [
            'label' => 'Page',
            'icon' => 'tabler-layout-dashboard',
        ],
        'skeleton' => [
            'label' => 'Skeleton',
            'icon' => 'tabler-skull',
        ],
        'layout-top-menu' => [
            'label' => 'Layout top menu',
            'icon' => 'tabler-border-top',
        ],
        'debug' => [
            'label' => 'Debug',
            'icon' => 'tabler-coins',
        ],
        'showcase' => [
            'label' => 'Showcase',
            'icon' => 'tabler-device-desktop-search',
        ],
        'examples' => [
            'label' => 'Examples',
            'icon' => 'tabler-test-pipe',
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
    <x-ui::menu-item as="link" :name="$menuName" :link="route($menuName)">

        @if ($menuItem['icon'])
        <x-slot:prefix>
            <x-dynamic-component :component="$menuItem['icon']" />
        </x-slot>
        @endif

        {{ $menuItem['label'] }}

    </x-ui:menu-item>
    @endforeach
</x-ui::nav-menu>