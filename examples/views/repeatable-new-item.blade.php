<x-ui::card
    data-repeatable-item="{{ $index }}"
    class="compact"
    >
    <x-slot:title class="t-3.5">Item {{ $index+1 }}</x-slot:title>
    <x-slot:header-aside>
        <x-ui::button-outline class="icon" menu="repeatable-menu" menu-position-at-dir="right bottom">
            <x-tabler-dots />
        </x-ui::button-outline>
    </x-slot:header-aside>
    <x-ui::v-stack>
        <x-ui::field-text
            data-field-id
            name="products[{{ $index }}][id]"
            label="ID"
            :value="data_get($product, 'id')"
            />
    </x-ui::v-stack>

    <input
        type="hidden"
        name="products[{{ $index }}][_deleted]"
        data-field-deleted />
</x-ui::card>
