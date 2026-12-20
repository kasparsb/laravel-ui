@extends('layout')

@section('content')

<x-ui::page
    as="form"
    :action="route('samplepostdump')"
    class="scroll-beyond">

    <x-ui::button type="submit" loading="onsubmit">Submit</x-ui::button>


    <x-ui::h-stack class="v-top gap-12">

        <x-ui::repeatable
            :new-item-link="route('repeatable-new-item')"
            :copy-item-link="route('repeatable-copy-item')"
            :new-item-scroll-into-view="true"
            :is-empty="false"
            :track-deleted="true"
            id-field-selector="[data-field-id]"
            deleted-field-selector="[data-field-deleted]"
            >

            <x-ui::v-stack>
                <x-ui::button-outline
                    class="h-right"
                    as="add.repeatableItem"
                    >Add new</x-ui::button-outline>

                <x-ui::v-stack>

                    <x-ui::repeatable-blank-item />

                    @include('repeatable-new-item', [
                        'index' => 0,
                        'product' => null,
                    ])
                    {{-- @include('repeatable-new-item', [
                        'index' => 1
                    ])
                    @include('repeatable-new-item', [
                        'index' => 2
                    ]) --}}
                </x-ui::v-stack>

                <x-ui::button-outline
                    class="h-right"
                    as="add.repeatableItem"
                    >Add new</x-ui::button-outline>
            </x-ui::v-stack>



            <x-slot:new-item-placeholder>
                <x-ui::v-stack>
                    <div class="skeleton-line"></div>
                    <div class="skeleton-line"></div>
                </x-ui::v-stack>
            </x-slot:new-item-placeholder>

            <x-slot:empty-state>
                <x-ui::empty-state>
                    <x-slot:icon>
                        <x-tabler-replace />
                    </x-slot:icon>
                    <x-slot:title>No products</x-slot:title>
                    <x-slot:button>
                        <x-ui::button
                            as="add.repeatableItem"
                            >Add new product</x-ui::button>
                    </x-slot:button>
                </x-ui::empty-state>
            </x-slot:empty-state>
        </x-ui::repeatable>




        <x-ui::repeatable
            :new-item-link="route('repeatable-new-item')"
            :is-empty="false"
            >

            <x-ui::v-stack>
                <x-ui::button-outline
                    class="h-right"
                    as="add.repeatableItem"
                    >Add new</x-ui::button-outline>

                <x-ui::v-stack>

                    <x-ui::repeatable-blank-item />

                    @include('repeatable-new-item', [
                        'index' => 0,
                        'product' => null,
                    ])
                    {{-- @include('repeatable-new-item', [
                        'index' => 1
                    ])
                    @include('repeatable-new-item', [
                        'index' => 2
                    ]) --}}
                </x-ui::v-stack>

                <x-ui::button-outline
                    class="h-right"
                    as="add.repeatableItem"
                    >Add new</x-ui::button-outline>
            </x-ui::v-stack>


            <x-slot:empty-state>

                <x-ui::button-outline
                    as="add.repeatableItem"
                    >Add new product</x-ui::button-outline>

            </x-slot:empty-state>
        </x-ui::repeatable>

    </x-ui::h-stack>

</x-ui::page>

<x-ui::dropdown-menu name="repeatable-menu">
    <x-ui::menu-item
        as="copy.repeatableItem"
        as-target="dropdownMenuOpenTrigger"
        >
        <x-slot:prefix>
            <x-tabler-copy />
        </x-slot:prefix>
        Kopēt
    </x-ui::menu-item>
    <x-ui::menu-item
        class="danger"
        as="delete.repeatableItem"
        as-target="dropdownMenuOpenTrigger"
        >
        <x-slot:prefix>
            <x-tabler-trash />
        </x-slot:prefix>
        Dzēst
    </x-ui::menu-item>
</x-ui::dropdown-menu>

@endsection