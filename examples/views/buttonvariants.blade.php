@extends('layout')

@section('content')

<x-ui::page class="scroll-beyond">

    <x-ui::v-stack class="h-left">
        <x-ui::button>Button</x-ui::button>
        <x-ui::button-ghost>Ghost</x-ui::button>
        <x-ui::button-outline>Outline</x-ui::button>
        <x-ui::button-secondary>Secondary</x-ui::button>
        <x-ui::button-link>Link</x-ui::button>
        <x-ui::button-danger>Danger</x-ui::button>
    </x-ui::v-stack>

    <x-ui::v-stack class="h-left">
        <x-ui::button :disabled="true">Button</x-ui::button>
        <x-ui::button-ghost :disabled="true">Ghost</x-ui::button>
        <x-ui::button-outline :disabled="true">Outline</x-ui::button>
        <x-ui::button-secondary :disabled="true">Secondary</x-ui::button>
        <x-ui::button-link :disabled="true">Link</x-ui::button>
        <x-ui::button-danger :disabled="true">Danger</x-ui::button>
    </x-ui::v-stack>

    <x-ui::v-stack class="h-left">
        <x-ui::button :loading="true">Button</x-ui::button>
        <x-ui::button-ghost :loading="true">Ghost</x-ui::button>
        <x-ui::button-outline :loading="true">Outline</x-ui::button>
        <x-ui::button-secondary :loading="true">Secondary</x-ui::button>
        <x-ui::button-link :loading="true">Link</x-ui::button>
        <x-ui::button-danger :loading="true">Danger</x-ui::button>
    </x-ui::v-stack>

    <x-ui::v-stack class="h-left">
        <x-ui::button :loading="true" class="icon">
            <x-tabler-upload />
        </x-ui::button>
        <x-ui::button-ghost :loading="true" class="icon">
            <x-tabler-refresh />
        </x-ui::button>
        <x-ui::button-outline :loading="true" class="icon">
            <x-tabler-activity />
        </x-ui::button>
        <x-ui::button-secondary :loading="true" class="icon">
            <x-tabler-ball-baseball />
        </x-ui::button>
        <x-ui::button-link :loading="true" class="icon">
            <x-tabler-box-multiple />
        </x-ui::button>
        <x-ui::button-danger :loading="true" class="icon">
            <x-tabler-trash />
        </x-ui::button>
    </x-ui::v-stack>

    <x-ui::v-stack class="h-left">
        <x-ui::title class="t-4">Buttons as link</x-ui::title>
        <x-ui::button as="link" :link="route('buttons')">Button</x-ui::button>
        <x-ui::button-ghost as="link" :link="route('buttons')" >Ghost</x-ui::button>
        <x-ui::button-outline as="link" :link="route('buttons')" >Outline</x-ui::button>
        <x-ui::button-secondary as="link" :link="route('buttons')">Secondary</x-ui::button>
        <x-ui::button-link as="link" :link="route('buttons')">Link</x-ui::button>
        <x-ui::button-danger as="link" :link="route('buttons')">Danger</x-ui::button>
    </x-ui::v-stack>

    <x-ui::v-stack class="h-left">
        <x-ui::title class="t-4">Buttons as link disabled</x-ui::title>
        <x-ui::button as="link" :link="route('buttons')" :disabled="true">Button</x-ui::button>
        <x-ui::button-ghost as="link" :link="route('buttons')"  :disabled="true">Ghost</x-ui::button>
        <x-ui::button-outline as="link" :link="route('buttons')"  :disabled="true">Outline</x-ui::button>
        <x-ui::button-secondary as="link" :link="route('buttons')" :disabled="true">Secondary</x-ui::button>
        <x-ui::button-link as="link" :link="route('buttons')" :disabled="true">Link</x-ui::button>
        <x-ui::button-danger as="link" :link="route('buttons')" :disabled="true">Danger</x-ui::button>
    </x-ui::v-stack>

    <x-ui::v-stack class="h-left">
        <x-ui::title class="t-4">Buttons with icons</x-ui::title>
        <x-ui::button>
            <x-tabler-upload />
            Button
        </x-ui::button>
        <x-ui::button-ghost>
            <x-tabler-refresh />
            Ghost
        </x-ui::button>
        <x-ui::button-outline>
            <x-tabler-activity />
            Outline
        </x-ui::button>
        <x-ui::button-secondary>
            <x-tabler-ball-baseball />
            Secondary
        </x-ui::button>
        <x-ui::button-link>
            <x-tabler-box-multiple />
            Link
        </x-ui::button>
        <x-ui::button-danger>
            <x-tabler-trash />
            Danger
        </x-ui::button>
    </x-ui::v-stack>

    <x-ui::v-stack class="h-left">
        <x-ui::title class="t-4">Small Buttons with icons</x-ui::title>
        <x-ui::h-stack>
            <x-ui::button class="small">
                <x-tabler-upload />
                Button
            </x-ui::button>
            <x-ui::button-ghost class="small">
                <x-tabler-refresh />
                Ghost
            </x-ui::button>
            <x-ui::button-outline class="small">
                <x-tabler-activity />
                Outline
            </x-ui::button>
            <x-ui::button-secondary class="small">
                <x-tabler-ball-baseball />
                Secondary
            </x-ui::button>
            <x-ui::button-link class="small">
                <x-tabler-box-multiple />
                Link
            </x-ui::button>
            <x-ui::button-danger class="small">
                <x-tabler-trash />
                Danger
            </x-ui::button>
        </x-ui::h-stack>
    </x-ui::v-stack>

    <x-ui::v-stack class="h-left">
        <x-ui::title class="t-4">Only icons</x-ui::title>
        <x-ui::button class="icon">
            <x-tabler-upload />
        </x-ui::button>
        <x-ui::button-ghost class="icon">
            <x-tabler-refresh />
        </x-ui::button>
        <x-ui::button-outline class="icon">
            <x-tabler-activity />
        </x-ui::button>
        <x-ui::button-secondary class="icon">
            <x-tabler-ball-baseball />
        </x-ui::button>
        <x-ui::button-link class="icon">
            <x-tabler-box-multiple />
        </x-ui::button>
        <x-ui::button-danger class="icon">
            <x-tabler-trash />
        </x-ui::button>
    </x-ui::v-stack>

    <x-ui::v-stack>
        <x-ui::title class="t-4">Horizontal buttons</x-ui::title>
        <x-ui::h-stack>
            <x-ui::button>Button</x-ui::button>
            <x-ui::button-ghost>Ghost</x-ui::button>
            <x-ui::button-outline>Outline</x-ui::button>
            <x-ui::button-secondary>Secondary</x-ui::button>
            <x-ui::button-link>Link</x-ui::button>
            <x-ui::button-danger>Danger</x-ui::button>
        </x-ui::h-stack>
    </x-ui::v-stack>

    <x-ui::v-stack>
        <x-ui::title class="t-4">Horizontal buttons with icons</x-ui::title>
        <x-ui::h-stack>
            <x-ui::button>
                <x-tabler-upload />
                Button
            </x-ui::button>
            <x-ui::button-ghost>
                <x-tabler-refresh />
                Ghost
            </x-ui::button>
            <x-ui::button-outline>
                <x-tabler-activity />
                Outline
            </x-ui::button>
            <x-ui::button-secondary>
                <x-tabler-ball-baseball />
                Secondary
            </x-ui::button>
            <x-ui::button-link>
                <x-tabler-box-multiple />
                Link
            </x-ui::button>
            <x-ui::button-danger>
                <x-tabler-trash />
                Danger
            </x-ui::button>
        </x-ui::h-stack>
    </x-ui::v-stack>

    <x-ui::v-stack>
        <x-ui::title class="t-4">Horizontal buttons some with icons</x-ui::title>
        <x-ui::h-stack>
            <x-ui::button>
                Button
            </x-ui::button>
            <x-ui::button-ghost>
                Ghost
            </x-ui::button>
            <x-ui::button-outline>
                Outline
            </x-ui::button>
            <x-ui::button-secondary>
                <x-tabler-ball-baseball />
                Secondary
            </x-ui::button>
            <x-ui::button-link>
                <x-tabler-box-multiple />
                Link
            </x-ui::button>
            <x-ui::button-danger>
                <x-tabler-trash />
                Danger
            </x-ui::button>
        </x-ui::h-stack>
    </x-ui::v-stack>

    <x-ui::v-stack>
        <x-ui::title class="t-4">Horizontal buttons only icons</x-ui::title>
        <x-ui::h-stack>
            <x-ui::button class="icon">
                <x-tabler-upload />
            </x-ui::button>
            <x-ui::button-ghost class="icon">
                <x-tabler-refresh />
            </x-ui::button>
            <x-ui::button-outline class="icon">
                <x-tabler-activity />
            </x-ui::button>
            <x-ui::button-secondary class="icon">
                <x-tabler-ball-baseball />
            </x-ui::button>
            <x-ui::button-link class="icon">
                <x-tabler-box-multiple />
            </x-ui::button>
            <x-ui::button-danger class="icon">
                <x-tabler-trash />
            </x-ui::button>
        </x-ui::h-stack>
    </x-ui::v-stack>

    <x-ui::v-stack>
        <x-ui::title class="t-4">Horizontal condesed buttons some with icons</x-ui::title>
        <x-ui::h-stack class="condensed">
            <x-ui::button-primary>
                <x-tabler-upload />
                Button
            </x-ui::button>
            <x-ui::button-ghost>
                Ghost
            </x-ui::button>
            <x-ui::button-secondary>
                <x-tabler-ball-baseball />
                Secondary
            </x-ui::button>
            <x-ui::button-link>
                <x-tabler-box-multiple />
                Link
            </x-ui::button>
            <x-ui::button-danger>
                <x-tabler-trash />
                Danger
            </x-ui::button>
            <x-ui::button-outline>
                Outline
            </x-ui::button>
        </x-ui::h-stack>
    </x-ui::v-stack>

    <x-ui::v-stack class="h-left">
        <x-ui::title class="t-4">Simple buttons loading onClick</x-ui::title>
        <x-ui::button loading="onclick">Button</x-ui::button>
        <x-ui::button-ghost loading="onclick">Ghost</x-ui::button>
        <x-ui::button-outline loading="onclick">Outline</x-ui::button>
        <x-ui::button-secondary loading="onclick">Secondary</x-ui::button>
        <x-ui::button-link loading="onclick">Link</x-ui::button>
        <x-ui::button-danger loading="onclick">Danger</x-ui::button>
    </x-ui::v-stack>

    <x-ui::v-stack>
        <x-ui::title class="t-4">With icons loading onclick</x-ui::title>
        <x-ui::h-stack class="condensed">
            <x-ui::button-primary loading="onclick">
                <x-tabler-upload />
                Button
            </x-ui::button>
            <x-ui::button-ghost loading="onclick">
                <x-tabler-refresh />
                Ghost
            </x-ui::button>
            <x-ui::button-secondary loading="onclick">
                <x-tabler-ball-baseball />
                Secondary
            </x-ui::button>
            <x-ui::button-link loading="onclick">
                <x-tabler-box-multiple />
                Link
            </x-ui::button>
            <x-ui::button-danger loading="onclick">
                <x-tabler-trash />
                Danger
            </x-ui::button>
            <x-ui::button-outline loading="onclick">
                Outline
            </x-ui::button>
        </x-ui::h-stack>
    </x-ui::v-stack>

    <x-ui::v-stack class="h-left">
        <x-ui::title class="t-4">Loading on post</x-ui::title>

        <x-ui::button loading="onpost" as="post" :link="route('samplepost')">Post</x-ui::button>
    </x-ui::v-stack>

    <x-ui::v-stack class="h-left">
        <x-ui::title class="t-4">Loading on delete</x-ui::title>

        <x-ui::button-danger loading="ondelete" as="delete" :link="route('sampledelete')">
            <x-tabler-trash />
            Delete
        </x-ui::button-danger>
    </x-ui::v-stack>

    <x-ui::v-stack>
        <x-ui::title class="t-4">Large icons with text</x-ui::title>
        <x-ui::h-stack>
            <x-ui::button-primary class="icon-large" loading="onclick">
                <x-tabler-upload />
                Button
            </x-ui::button>
            <x-ui::button-ghost class="icon-large" loading="onclick">
                <x-tabler-refresh />
                Ghost
            </x-ui::button>
            <x-ui::button-secondary class="icon-large" loading="onclick">
                <x-tabler-ball-baseball />
                Secondary
            </x-ui::button>
            <x-ui::button-link class="icon-large" loading="onclick">
                <x-tabler-box-multiple />
                Link
            </x-ui::button>
            <x-ui::button-danger class="icon-large" loading="onclick">
                <x-tabler-trash />
                Danger
            </x-ui::button>
            <x-ui::button-outline class="icon-large" loading="onclick">
                <x-tabler-trash />
                Outline
            </x-ui::button>
        </x-ui::h-stack>
    </x-ui::v-stack>

    <x-ui::v-stack>
        <x-ui::title class="t-4">Large icons</x-ui::title>
        <x-ui::h-stack>
            <x-ui::button-primary class="icon-large" loading="onclick">
                <x-tabler-upload />
            </x-ui::button>
            <x-ui::button-ghost class="icon-large" loading="onclick">
                <x-tabler-refresh />
            </x-ui::button>
            <x-ui::button-secondary class="icon-large" loading="onclick">
                <x-tabler-ball-baseball />
            </x-ui::button>
            <x-ui::button-link class="icon-large" loading="onclick">
                <x-tabler-box-multiple />
            </x-ui::button>
            <x-ui::button-danger class="icon-large" loading="onclick">
                <x-tabler-trash />
            </x-ui::button>
            <x-ui::button-outline class="icon-large" loading="onclick">
                <x-tabler-trash />
            </x-ui::button>
        </x-ui::h-stack>
    </x-ui::v-stack>

    <x-ui::v-stack class="h-left">
        <x-ui::title class="t-4">Condensed h-stack with icons only</x-ui::title>
        <x-ui::h-stack class="condensed">
            <x-ui::button-outline class="icon">
                <x-tabler-upload />
            </x-ui::button-outline>
            <x-ui::button-outline class="icon">
                <x-tabler-refresh />
            </x-ui::button-outline>
            <x-ui::button-outline class="icon">
                <x-tabler-activity />
            </x-ui::button-outline>
            <x-ui::button-outline class="icon">
                <x-tabler-ball-baseball />
            </x-ui::button-outline>
            <x-ui::button-outline class="icon">
                <x-tabler-box-multiple />
            </x-ui::button-outline>
            <x-ui::button-outline class="icon">
                <x-tabler-trash />
            </x-ui::button-outline>
        </x-ui::h-stack>
    </x-ui::v-stack>

    <x-ui::v-stack class="h-left">
        <x-ui::title class="t-4">Condensed h-stack with large icons only</x-ui::title>
        <x-ui::h-stack class="condensed">
            <x-ui::button-outline class="icon-large">
                <x-tabler-upload />
            </x-ui::button-outline>
            <x-ui::button-outline class="icon-large">
                <x-tabler-refresh />
            </x-ui::button-outline>
            <x-ui::button-outline class="icon-large">
                <x-tabler-activity />
            </x-ui::button-outline>
            <x-ui::button-outline class="icon-large">
                <x-tabler-ball-baseball />
            </x-ui::button-outline>
            <x-ui::button-outline class="icon-large">
                <x-tabler-box-multiple />
            </x-ui::button-outline>
            <x-ui::button-outline class="icon-large">
                <x-tabler-trash />
            </x-ui::button-outline>
        </x-ui::h-stack>
    </x-ui::v-stack>

</x-ui::page>

@endsection