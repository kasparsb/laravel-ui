

    <div
        @if (1)
        style="border: 2px solid gray"
        @else
        style="border: 2px solid red"
        @endif
    >
        Parasts div, atribūtos ir @@if @@endif statement
    </div>

    <x-ui::card>
        Component, atribūtos nav @@if @@endif statement
    </x-ui::card>

    <x-ui::card

        style="{{ 1 ? 'border: 2px solid gray' : 'border: 2px solid red' }}"

    >
        Component, atribūtos ir @@if @@endif statement
    </x-ui::card>