@extends('layout')

@section('content')

<x-ui::page class="scroll-beyond">

    <x-ui::v-stack>
        <x-ui::title class="t-5 mb-4">Default radio buttons</x-ui::title>
        <x-ui::radio-buttons
            class="gap-12"
            label="Select your favorite number"
            value="viens"
            name="favorite_number"
            >
            <x-ui::radio-button
                class="w-52"
                value="viens">Viens</x-ui::radio-button>
            <x-ui::radio-button
                class="w-52"
                value="divi">Divi</x-ui::radio-button>
            <x-ui::radio-button
                class="w-52"
                value="tris">Trīs</x-ui::radio-button>
        </x-ui::radio-buttons>
    </x-ui::v-stack>

    <x-ui::v-stack>
        <x-ui::title class="t-5 mb-4">Custom stack, condensed</x-ui::title>
        <x-ui::radio-buttons
            class="gap-12"
            label="Select your favorite number"
            value="viens"
            name="favorite_number"
            >
            <x-ui::radio-button
                class="w-52 card hide-check"
                value="viens">Viens</x-ui::radio-button>
            <x-ui::radio-button
                class="w-52 card hide-check"
                value="divi">Divi</x-ui::radio-button>
            <x-ui::radio-button
                class="w-52 card hide-check"
                value="tris">Trīs</x-ui::radio-button>
        </x-ui::radio-buttons>
    </x-ui::v-stack>

    <x-ui::v-stack>
        <x-ui::title class="t-5 mb-4">Hide visual check element</x-ui::title>
        <x-ui::radio-buttons
            class="gap-12"
            label="Select your favorite number"
            value="viens"
            name="favorite_number"
            >
            <x-ui::h-stack class="condensed">
                <x-ui::radio-button
                    class="card hide-check"
                    value="viens">Viens</x-ui::radio-button>
                <x-ui::radio-button
                    class="card hide-check"
                    value="divi">Divi</x-ui::radio-button>
                <x-ui::radio-button
                    class="card hide-check"
                    value="tris">Trīs</x-ui::radio-button>
            </x-ui::h-stack>
        </x-ui::radio-buttons>
    </x-ui::v-stack>

    <x-ui::v-stack>
        <x-ui::title class="t-5 mb-4">Default radio buttons as cards</x-ui::title>
        <x-ui::radio-buttons
            class="gap-12"
            label="Select your favorite number"
            value="viens"
            name="favorite_number4"
            >
            <x-ui::radio-button
                class="card w-52"
                value="viens">Viens</x-ui::radio-button>
            <x-ui::radio-button
                class="card w-52"
                value="divi">Divi</x-ui::radio-button>
            <x-ui::radio-button
                class="card w-52"
                value="tris" :disabled="true">Trīs</x-ui::radio-button>
        </x-ui::radio-buttons>
    </x-ui::v-stack>

    <x-ui::v-stack>
        <x-ui::title class="t-5 mb-4">Default radio buttons as cards h-stack</x-ui::title>
        <x-ui::radio-buttons
            class="gap-12"
            label="Select your favorite number"
            value="viens"
            name="favorite_number4"
            >
            <x-ui::h-stack class="h-left">
                <x-ui::radio-button
                    class="card w-32"
                    value="viens">Viens</x-ui::radio-button>
                <x-ui::radio-button
                    class="card w-32"
                    value="divi">Divi</x-ui::radio-button>
                <x-ui::radio-button
                    class="card w-32"
                    value="tris">Trīs</x-ui::radio-button>
            </x-ui::h-stack>
        </x-ui::radio-buttons>
    </x-ui::v-stack>

    <x-ui::v-stack>
        <x-ui::title class="t-5 mb-4">One radio is disabled</x-ui::title>
        <x-ui::radio-buttons
            label="Select your favorite number"
            value="viens"
            name="favorite_number2"
            >
            <x-ui::radio-button
                class="w-52"
                value="viens">Viens</x-ui::radio-button>
            <x-ui::radio-button
                class="w-52"
                value="divi">Divi</x-ui::radio-button>
            <x-ui::radio-button
                class="w-52"
                value="tris" :disabled="true">Trīs</x-ui::radio-button>
        </x-ui::radio-buttons>
    </x-ui::v-stack>


    <x-ui::v-stack>
        <x-ui::title class="t-5 mb-4">Buttons with h-stack</x-ui::title>

        <x-ui::radio-buttons label="Radio buttons" name="buttons2" value="viens">
            <x-ui::h-stack class="h-stretch">
                <x-ui::radio-button value="viens" class="flex-1">Viens</x-ui::radio-button>
                <x-ui::radio-button value="divi" class="flex-1">Divi</x-ui::radio-button>
                <x-ui::radio-button value="trīs" class="flex-1">Trīs</x-ui::radio-button>
            </x-ui::h-stack>
        </x-ui::radio-buttons>
    </x-ui::v-stack>

    <x-ui::v-stack>
        <x-ui::title class="t-5 mb-4">Buttons with v-stack</x-ui::title>

        <x-ui::radio-buttons label="Radio buttons" name="buttons3" value="viens">
            <x-ui::v-stack class="gap-1.5">
                <x-ui::radio-button value="viens">Viens</x-ui::radio-button>
                <x-ui::radio-button value="divi">Divi</x-ui::radio-button>
                <x-ui::radio-button value="trīs">Trīs</x-ui::radio-button>
            </x-ui::v-stack>
        </x-ui::radio-buttons>
    </x-ui::v-stack>

    <x-ui::v-stack>
        <x-ui::title class="t-5 mb-4">Field radio buttons</x-ui::title>

        <x-ui::field-radio-buttons
            name="buttons34"
            value="viens"
            label="Favorite number"
            description="Select your favotire number"
            >
            <x-ui::radio-button value="viens">Viens</x-ui::radio-button>
            <x-ui::radio-button value="divi">Divi</x-ui::radio-button>
            <x-ui::radio-button value="trīs">Trīs</x-ui::radio-button>

        </x-ui::field-radio-buttons>
    </x-ui::v-stack>

    <x-ui::v-stack>
        <x-ui::title class="t-5 mb-4">Field radio buttons cards</x-ui::title>

        <x-ui::field-radio-buttons
            name="buttons34"
            value="viens"
            label="Favorite number"
            description="Select your favotire number"
            >

            <x-ui::radio-button class="card" value="viens">Viens</x-ui::radio-button>
            <x-ui::radio-button class="card" value="divi">Divi</x-ui::radio-button>
            <x-ui::radio-button class="card" value="trīs">Trīs</x-ui::radio-button>

        </x-ui::field-radio-buttons>
    </x-ui::v-stack>

    <x-ui::v-stack>
        <x-ui::title class="t-5 mb-4">Field radio buttons Error state</x-ui::title>

        <x-ui::field-radio-buttons
            name="buttons34"
            value="viens"
            label="Favorite number"
            description="Select your favotire number"
            error-message="You must select your favotire number"
            :has-error="true"
            >
            <x-ui::radio-button value="viens">Viens</x-ui::radio-button>
            <x-ui::radio-button value="divi">Divi</x-ui::radio-button>
            <x-ui::radio-button value="trīs">Trīs</x-ui::radio-button>

        </x-ui::field-radio-buttons>
    </x-ui::v-stack>

    <form method="post" action="{{ route('samplepostdump') }}">
        <x-ui::v-stack>
            <x-ui::title class="t-5 mb-4">Post form</x-ui::title>

            <x-ui::radio-buttons
                class="w-52"
                label="Select your favorite number"
                value="viens"
                name="test_number_asd"
                >
                <x-ui::radio-button class="card" value="viens">Viens</x-ui::radio-button>
                <x-ui::radio-button class="card" value="divi">Divi</x-ui::radio-button>
                <x-ui::radio-button class="card" value="tris">Trīs</x-ui::radio-button>
            </x-ui::radio-buttons>
            <x-ui::button-outline
                class="h-left"
                name="setvalue"
                >Set value Trīs</x-ui::button-outline >

            <x-ui::button type="submit" class="h-right">Submit</x-ui::button>
        </x-ui::v-stack>
    </form>

</x-ui::page>

@endsection

@section('scripts')
<script>
    let {q, form, click, dispatchEvent} = window.webit.domHelpers
    click('[name=setvalue]', () => {
        let data = form(q('form'));
        console.log(data.test_number_asd);
        data.test_number_asd = 'tris'

        dispatchEvent(q('form [name=test_number_asd]'), 'change')

    })
</script>
@endsection