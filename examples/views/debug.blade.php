@extends('layout')

@section('content')

<x-ui::page class="v-top h-center">

    <x-ui::form
        method="post"
        :action="route('samplepostdump')"
        >
        <x-ui::v-stack>
            <x-ui::field-select
                name="field-select-submit"
                :options="['viens' => 'viens', 'divi' => 'divi',]"
                on-change="submit"
                />
            <x-ui::toggle-switch
                label="submit form on change"
                name="toggle-switch"
                :checked="true"
                on-change="submit" />
            <x-ui::button loading="onsubmit" type="submit">Submit</x-ui::button>
        </x-ui::v-stack>
    </x-ui::form>


    @foreach ([1778099, /*2145064, 1704433, 891749, 1841402*/] as $fieldSelectValue)
    <x-ui::field-select
        :source-url="route('optionslist')"
        :value-visual-url="route('options-single')"
        :value="$fieldSelectValue"
        :load-initial-value-visual="true"
        />
    @endforeach


    @php
        $index = 0;
        $products = [
            ['pallets_count' => 2, 'bags_count_per_pallet' => 10, 'order_product_id' => 1778099],
            ['pallets_count' => 12, 'bags_count_per_pallet' => 20, 'order_product_id' => 2145064],
        ];
    @endphp
    <x-ui::table
        :rows="$products"
        name="cargo_units[{{ $index }}][products]"
        :track-deleted="true"
        >

        <x-ui::table-col
            type="field-select"
            name="order_product_id"
            :select-source-url="route('optionslist')"
            :select-value-visual-url="route('options-single')"
            :select-load-initial-value-visual="true"
            >
            Produkts
        </x-ui::table-col>
        <x-ui::table-col
            class="w-28"
            type="field-text"
            name="bags_count_per_pallet"
            >
            Maisu skaits uz paletes
        </x-ui::table-col>
        <x-ui::table-col
            class="w-28"
            type="field-text"
            name="pallets_count"
            >
            Palešu skaits
        </x-ui::table-col>

        <x-ui::table-col-actions
            class="w-16"
            menu="cargo-unit-edit-form-tabler-menu"
            />
    </x-ui::table>

    <x-ui::button-outline
        class="h-left"
        as="add.tableRow"
        table="cargo_units[{{ $index }}][products]"
        :track-deleted="true"
        >
        Pievienot
    </x-ui::button-outline>




    @php
        $index = 1;
        $products = [
            ['pallets_count' => 2, 'bags_count_per_pallet' => 10, 'order_product_id' => 1778099],
            ['pallets_count' => 12, 'bags_count_per_pallet' => 20, 'order_product_id' => 2145064],
        ];
    @endphp
    <x-ui::table
        :rows="$products"
        name="cargo_units[{{ $index }}][products]"
        :track-deleted="true"
        >

        <x-ui::table-col
            type="field-select"
            name="order_product_id"
            :select-source-url="route('optionslist')"
            :select-value-visual-url="route('options-single')"
            :select-load-initial-value-visual="true"
            >
            Produkts
        </x-ui::table-col>
        <x-ui::table-col
            class="w-28"
            type="field-text"
            name="bags_count_per_pallet"
            >
            Maisu skaits uz paletes
        </x-ui::table-col>
        <x-ui::table-col
            class="w-28"
            type="field-text"
            name="pallets_count"
            >
            Palešu skaits
        </x-ui::table-col>

        <x-ui::table-col-actions
            class="w-16"
            menu="cargo-unit-edit-form-tabler-menu"
            />
    </x-ui::table>

    <x-ui::button-outline
        class="h-left"
        as="add.tableRow"
        table="cargo_units[{{ $index }}][products]"
        :track-deleted="true"
        >
        Pievienot
    </x-ui::button-outline>



    <x-ui::card data-comment-container>
        <x-ui::button
            menu="withactions"
            menu-position-at-dir="right bottom"
            data-trash-comment-route="{{ route('post-return-form') }}"
            >Open menu with actions</x-ui::button>
    </x-ui::card>

</x-ui::page>

<x-ui::dropdown-menu name="cargo-unit-edit-form-tabler-menu">
    <x-ui::menu-item as="delete.tableRow">Delete</x-ui::menu-item>
</x-ui::dropdown-menu>


<x-ui::dropdown-menu name="withactions">
    <div class="menu-content">
        Some content
    </div>

    <x-ui::menu-item
        as="post"
        link-source="data-trash-comment-route"
        replace-html="parent:[data-comment-container]"
        replace-html-target="dropdownMenuOpenTrigger"
        >
        <x-slot:prefix>
            <x-tabler-trash />
        </x-slot:prefix>
        Trash comment
    </x-ui::menu-item>
</x-ui::dropdown-menu>

@endsection

@section('scripts')
<script>
    // let q = window.webit.domHelpers.q;
    // let clickp = window.webit.domHelpers.clickp;
    // let Table = window.webit.ui.Table;
    // let Form = window.webit.ui.Form;

    // clickp('[name=postwithcustomdata]', () => {
    //     Form.submit(q('#test-form'), {
    //         customField1: 'asdasdasd',
    //         customField2: 'dfgdgdgdf',
    //     })
    // })

    // Table.onDeleteRow(tableEl => {
    //     console.log('table row deleted', tableEl);
    // })

</script>
<style>

</style>
@endsection