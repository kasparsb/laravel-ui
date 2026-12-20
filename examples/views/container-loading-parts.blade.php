<x-ui::container
    loading="onreplace"
    data-form-submit-target
    >

    <x-ui::empty-state>
        <x-slot:title>This will be replaced by post result</x-slot:title>
        <x-slot:title-description>There will be loading indication before post</x-slot:title-description>
        <x-slot:button>
            <x-ui::button loading="onclick">Button with loading</x-ui::button>
        </x-slot:button>
    </x-ui::empty-state>

</x-ui::container>
