<x-ui::nav-menu class="my-4" selected="{{ $activeMenu }}">
    <x-ui::menu-item name="index" :link="route('index')">
        Index
    </x-ui:menu-item>
    <x-ui::menu-item name="dropdown-menu" :link="route('dropdown-menu')">
        Dropdown menu
    </x-ui:menu-item>
    <x-ui::menu-item name="calendar" :link="route('calendar')">
        Calendar
    </x-ui:menu-item>
    <x-ui::menu-item name="pagination" :link="route('pagination')">
        Pagination
    </x-ui:menu-item>
    <x-ui::menu-item name="buttons" :link="route('buttons')">
        Buttons
    </x-ui:menu-item>
    <x-ui::menu-item name="buttonvariants" :link="route('buttonvariants')">
        Button variants
    </x-ui:menu-item>
    <x-ui::menu-item name="fileupload" :link="route('fileupload')">
        File upload
    </x-ui:menu-item>
    <x-ui::menu-item name="radio-buttons" :link="route('radio-buttons')">
        Radio buttons
    </x-ui:menu-item>
    <x-ui::menu-item name="fields" :link="route('fields')">
        Fields
    </x-ui:menu-item>
    <x-ui::menu-item name="avatars" :link="route('avatars')">
        Avatars
    </x-ui:menu-item>
    <x-ui::menu-item name="stacks" :link="route('stacks')">
        Stacks
    </x-ui:menu-item>
    <x-ui::menu-item name="tabs" :link="route('tabs')">
        Tabs
    </x-ui:menu-item>
    <x-ui::menu-item name="editabletable" :link="route('editabletable')">
        Editable table
    </x-ui:menu-item>
    <x-ui::menu-item name="datetime" :link="route('datetime')">
        Date time
    </x-ui:menu-item>
    <x-ui::menu-item name="prefixsufix" :link="route('prefixsufix')">
        Prefix sufix
    </x-ui:menu-item>
    <x-ui::menu-item name="debug" :link="route('debug')">
        Debug
    </x-ui:menu-item>
    <x-ui::menu-item name="showcase" :link="route('showcase')">
        Showcase
    </x-ui:menu-item>
</x-ui::nav-menu>