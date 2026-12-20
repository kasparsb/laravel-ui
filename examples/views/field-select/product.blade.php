<x-ui::option
    :value="{{ $product->id }}"
    :disabled="$product->checked"
    >
    {{ $product->name }}
    @if ($product->selected)
    <x-tabler-check />
    @endif
</x-ui::option>