@foreach ($options as $productId => $product)
    <x-ui::option
        :value="$productId"
        :disabled="$product->selected">
        {{ $product->name }}
        @if ($product->selected)
        <x-tabler-check />
        @endif
    </x-ui::option>
@endforeach
