@extends('layout')

@section('content')

@php
    if (!isset($counter)) {
        $counter = 0;
    }
@endphp
<x-ui::page class="scroll-beyond">

    <x-ui::v-stack>
        <x-ui::title class="t-5">Button post, replaceHtml on button</x-ui::title>
        @fragment('button')
            <x-ui::button
                class="h-left"
                as="post"
                :link="route('post-return-button', ['counter' => $counter + 1, 'fragment' => 'button'])"
                :replaceHtml="true"
                loading="onclick"
                >
                Post
                @if ($counter > 0)
                    {{ $counter }}
                @endif
            </x-ui::button>
        @endfragment
    </x-ui::v-stack>

    <x-ui::v-stack>
        <x-ui::title class="t-5">Button post, replaceHtml parent wrapper</x-ui::title>
        @fragment('button-wrapper')
        <x-ui::card data-container>
            <x-ui::header>
                <x-slot:title>
                    Card header
                    @if ($counter > 0)
                        {{ $counter }}
                    @endif
                </x-slot>
            </x-ui::header>

            <x-ui::button
                class="h-left"
                as="post"
                :link="route('post-return-button', ['counter' => $counter + 1, 'fragment' => 'button-wrapper'])"
                replaceHtml="parent:[data-container]"
                loading="onclick"
                >
                Post
            </x-ui::button>
        </x-ui::card>
        @endfragment
    </x-ui::v-stack>

</x-ui::page>

@endsection