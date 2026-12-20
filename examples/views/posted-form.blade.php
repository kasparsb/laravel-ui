<x-ui::v-stack class="p-4">
    <x-ui::empty-state class="bw-0">
        <x-slot:icon>
            <x-tabler-check />
        </x-slot:icons>
        <x-slot:title class="t-4">Form submitted</x-slot:title>
    </x-ui::empty-state>

    <x-ui::details>
    @foreach ($data as $key => $value)
        <x-ui::detail :term="$key" :description="$value" />
    @endforeach
    </x-ui::details>
</x-ui::v-stack>
