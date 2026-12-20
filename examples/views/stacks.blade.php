@extends('layout')

@section('content')

<x-ui::page class="scroll-beyond">

    <div>
        <x-ui::title class="t-5">Vertical stack, v-stack</x-ui::title>
        <x-ui::title-description>Stack items are vertical</x-ui::title-description>
        <x-ui::v-stack class="mt-3 gap-8 h-stretch">
            <x-ui::field-text label="Name" description="Enter your name" />
            <x-ui::field-text label="Surname" description="Enter your surname" />
            <x-ui::field-textarea label="Description" description="Enter extended description" />
        </x-ui::v-stack>
    </div>

    <div>
        <x-ui::title class="t-5 mb-3">Horizontal stack, h-stack</x-ui::title>
        <x-ui::h-stack class="gap-4">
            <x-ui::field-text label="Name" description="Enter your name" />
            <x-ui::field-text label="Surname" description="Enter your surname" />
            <x-ui::field-textarea label="Description" description="Enter extended description" />

            <x-ui::field-text label="Name" description="Enter your name" />
            <x-ui::field-text label="Surname" description="Enter your surname" />
            <x-ui::field-textarea label="Description" description="Enter extended description" />
        </x-ui::h-stack>
    </div>


    <div>
        <x-ui::title class="t-5 mb-3">Horizontal stack, h-stack</x-ui::title>
        <x-ui::h-stack class="gap-4">
            <x-ui::field-text label="Name" description="Enter your name" />
            <x-ui::field-text label="Surname" description="Enter your surname" />
            <x-ui::field-textarea label="Description" description="Enter extended description" />

            <x-ui::field-text label="Name" description="Enter your name" />
            <x-ui::field-text label="Surname" description="Enter your surname" />
            <x-ui::field-textarea label="Description" description="Enter extended description" />
        </x-ui::h-stack>
    </div>

    <div>
        <x-ui::title class="t-5 mb-3">Horizontal stack, h-stack</x-ui::title>
        <x-ui::h-stack class="gap-4 h-space-between h-40">
            <x-ui::button>Button</x-ui::button>
            <x-ui::button-ghost>Ghost</x-ui::button>
            <x-ui::button-outline>Outline</x-ui::button>
            <x-ui::button-secondary>Secondary</x-ui::button>
            <x-ui::button-link>Link</x-ui::button>
            <x-ui::button-danger>Danger</x-ui::button>
        </x-ui::h-stack>
    </div>

    <div>
        <x-ui::title class="t-5 mb-3">Vertical stack, v-stack</x-ui::title>
        <x-ui::v-stack class="gap-4">
            <x-ui::button>Button</x-ui::button>
            <x-ui::button-ghost>Ghost</x-ui::button>
            <x-ui::button-outline>Outline</x-ui::button>
            <x-ui::button-secondary>Secondary</x-ui::button>
            <x-ui::button-link>Link</x-ui::button>
            <x-ui::button-danger>Danger</x-ui::button>
        </x-ui::v-stack>
    </div>

    <div>
        <x-ui::title class="t-5 mb-3">Vertical stack, v-stack</x-ui::title>
        <x-ui::v-stack class="gap-4 h-stretch">
            <x-ui::button>Button</x-ui::button>
            <x-ui::button-ghost>Ghost</x-ui::button>
            <x-ui::button-outline>Outline</x-ui::button>
            <x-ui::button-secondary>Secondary</x-ui::button>
            <x-ui::button-link>Link</x-ui::button>
            <x-ui::button-danger>Danger</x-ui::button>
        </x-ui::v-stack>
    </div>

</x-ui::page>

@endsection