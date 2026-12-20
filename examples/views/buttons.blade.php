@extends('layout')

@section('content')

<x-ui::page class="scroll-beyond">

    <x-ui::v-stack class="h-left">
        <x-ui::title class="t-4">Button color c-100</x-ui::title>
        <x-ui::button-outline class="color-100">Button</x-ui::button-outline>
    </x-ui::v-stack>

    <x-ui::v-stack class="h-left">
        <x-ui::title class="t-4">Button</x-ui::title>
        <x-ui::button>Button</x-ui::button>
    </x-ui::v-stack>

    <x-ui::v-stack class="h-left">
        <x-ui::title class="t-4">Button link</x-ui::title>
        <x-ui::button-link as="link" :link="route('buttons')">Link</x-ui::button-link>
    </x-ui::v-stack>

    <x-ui::v-stack class="h-left">
        <x-ui::title class="t-4">Button delete</x-ui::title>
        <x-ui::button-danger as="delete" :link="route('buttons')">Delete</x-ui::button-danger>
    </x-ui::v-stack>

    <x-ui::v-stack class="h-left">
        <x-ui::title class="t-4">Button post</x-ui::title>
        <x-ui::button-outline as="post" :link="route('buttons')">Post</x-ui::button-outline>
    </x-ui::v-stack>

    <x-ui::v-stack class="h-left">
        <x-ui::title class="t-4">Button post with explicit redirect</x-ui::title>
        <x-ui::button-outline
            as="post"
            :redirect="route('buttons')"
            :link="route('buttons')"
            loading="onclick"
            >Post</x-ui::button-outline>
    </x-ui::v-stack>

    <x-ui::v-stack class="h-left">
        <x-ui::title class="t-4">Button post with redirect from fetch response</x-ui::title>
        <x-ui::button-outline
            as="post"
            :link="route('post-return-redirect')"
            redirect="fetchResponse.redirect"
            loading="onclick"
            >Post</x-ui::button-outline>
    </x-ui::v-stack>

    <x-ui::v-stack class="h-left">
        <x-ui::title class="t-4">Button menu onclick</x-ui::title>
        <x-ui::button-outline menu="actions2" menuShow="onclick">Menu</x-ui::button-outline>
    </x-ui::v-stack>

    <x-ui::v-stack class="h-left">
        <x-ui::title class="t-4">Button menu onhover</x-ui::title>
        <x-ui::button-outline menu="actions2" menuShow="onhover">Menu</x-ui::button-outline>
    </x-ui::v-stack>

    <x-ui::v-stack class="h-left">
        <x-ui::title class="t-4">Button delete table row</x-ui::title>
        <x-ui::h-stack class="h-right">
            <x-ui::button-ghost menu="actions4">Table actions</x-ui::button-ghost>
        </x-ui::h-stack>
        <div class="table w-full" data-name="table2">
            <table>
                <thead>
                    <tr>
                        <th><div>col 1</div></th>
                        <th><div>col 2</div></th>
                        <th>
                            <div>actions</div>
                        </th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>viens</td>
                        <td>divi</td>
                        <td>
                            <x-ui::button-outline as="delete.tableRow">delete table row</x-ui::button-outline>
                        </td>
                    </tr>
                    <tr>
                        <td>trīs</td>
                        <td>četri</td>
                        <td>
                            <x-ui::button-outline menu="actions2">menu</x-ui::button-outline>
                        </td>
                    </tr>
                    <tr>
                        <td>pieci</td>
                        <td>seši</td>
                        <td>
                            <x-ui::button-outline as="delete.tableRow">delete table row</x-ui::button-outline>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
        <x-ui::button-outline as="add.tableRow" table="table2">add table row</x-ui::button-outline>
    </x-ui::v-stack>





    <x-ui::dropdown-menu class="has-icons" name="actions2" align="left">
        <x-ui::menu-item>
            <x-tabler-edit />
            Profile
        </x-ui::menu-item>
        <x-ui::menu-item>
            Logout
        </x-ui::menu-item>
        <x-ui::menu-item>
            <x-tabler-settings />
            Settings
        </x-ui::menu-item>
        <x-ui::delimiter direction="horizontal" />
        <x-ui::menu-item class="danger" as="delete.tableRow">
            <x-tabler-trash />
            Delete
        </x-ui::menu-item>
    </x-ui::dropdown-menu>

    <x-ui::dropdown-menu class="has-icons" name="actions4" align="left">
        <x-ui::menu-item as="add.tableRow" table="table2">
            Add row
        </x-ui::menu-item>
        <x-ui::menu-item :disabled="true">
            Disabled action
        </x-ui::menu-item>
        <x-ui::menu-item loading="onclick">
            Loading
        </x-ui::menu-item>
        <x-ui::menu-item as="link" link="">
            Link
        </x-ui::menu-item>
    </x-ui::dropdown-menu>

</x-ui::page>

@endsection