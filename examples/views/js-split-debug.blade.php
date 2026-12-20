@php
    $table1Rows = [
        [
            'id' => '111',
            'number' => 'number 1',
            'total' => '2024-01-01',
            'email' => '1',
            'favorite_number' => 'viens',
        ],
        [
            'id' => '222',
            'number' => 'number 2',
            'total' => '2024-02-01',
            'email' => '0',
            'favorite_number' => '',
        ],
        [
            'number' => 'number 3',
            'total' => '2024-03-21',
            'email' => '0',
            'favorite_number' => 'divi',
        ],
        [
            'number' => 'number 4',
            'total' => '2024-04-20',
            'email' => '1',
        ],
        [
            'number' => 'number 5',
            'total' => '2024-05-12',
            'email' => '1',
        ],
    ];
    $selectOptions = [
        'viens' => 'Viens',
        'divi' => 'Divi',
        'tris' => 'Trīs',
    ];
@endphp
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>UI</title>
    <x-ui::style :deferFont="true" :defer="true" />
    <style>
        html, body {
            height: 100dvh
        }
        body {
            display: flex;
            justify-content: center;
            align-items: center;
        }
    </style>
</head>
<body>


    {{-- <x-ui::toggle-switch label="Are you bot" name="bot" /> --}}

    {{-- <x-ui::tabs selected="b">
        <x-ui::tab name="a">A</x-ui::tab>
        <x-ui::tab name="b">B</x-ui::tab>
        <x-ui::tab name="c">C</x-ui::tab>
    </x-ui::tabs> --}}
    {{-- <x-ui::calendar /> --}}
    {{-- <x-ui::field-date :clearable="true" :value="now()" /> --}}
    {{-- <x-ui::field-date-time /> --}}
    {{-- <x-ui::field-select
        :options="['viens', 'divi', 'trīs']"
        label="Select one"
        placeholder="Numbers" /> --}}
    {{-- <x-ui::file-upload
        name="file"
        :multiple="false"
        :preview="true"
        :canDownload="true"
        /> --}}

    {{-- <x-ui::button menu="menu1">Open menu</x-ui::button>
    <x-ui::dropdown-menu name="menu1">
        Menu
    </x-ui::dropdown-menu> --}}

    {{-- <x-ui::button loading="onclick">Loading button</x-ui::button> --}}

    {{-- <x-ui::button
        loading="onclick"
        as="post"
        :replace-html="true"
        :link="route('post-return-form')"
        >Post</x-ui::button> --}}

    {{-- <x-ui::button
        loading="onclick"
        as="get"
        :replace-html="true"
        :link="route('get-return-form')"
        >Button get</x-ui::button> --}}

    {{-- <x-ui::button
        loading="onclick"
        as="delete"
        :replace-html="true"
        :link="route('delete-return-html')"
        >Button delete</x-ui::button> --}}

    {{-- <x-ui::form
        method="post"
        :action="route('post-return-form')"
        :replace-html="true"
        >
        <x-ui::v-stack>
            <x-ui::field-text name="name" />
            <x-ui::button type="submit" loading="onsubmit">Submit</x-ui::button>
        </x-ui::v-stack>
    </x-ui::form> --}}

    {{-- <x-ui::form
        method="post"
        :action="route('post-return-form')"
        :replace-html="true"
        >
        <x-ui::field-date
            name="date"
            :clearable="true"
            :value="now()"
            onChange="submit" />
    </x-ui::form> --}}

    {{-- <x-ui::h-stack>
        <x-ui::field-text name="email" />
        <x-ui::button as="copy:[name=email]">Copy</x-ui::button>
    </x-ui::h-stack> --}}

    <x-ui::form
        :replace-html="true"
        method="post"
        :action="route('js-split-debug', ['fragment' => 'field-select'])">
        <x-ui::button type="submit">Post</x-ui::button>
    </x-ui::form>

    @if ($req->fragment == 'field-select')
    @fragment('field-select')
    <x-ui::field-select
        :options="['viens', 'divi', 'trīs']"
        label="Select one"
        placeholder="Numbers" />
    @endFragment
    @endif

    {{-- <x-ui::table
        :rows="$table1Rows"
        name="table22"
        :trackDeleted="true"
        >

        <x-ui::table-col-checkbox />

        <x-ui::table-col
            name="number"
            class="w-36 h-center"
            type="field-text"
            >
            <x-tabler-edit />Total
        </x-ui::table-col>
        <x-ui::table-col
            type="field-date"
            name="total"
            >
            Total
        </x-ui::table-col>
        <x-ui::table-col
            type="field-select"
            name="visual_type"
            :select-options="$selectOptions"
            >
            Select1
        </x-ui::table-col>
        <x-ui::table-col
            type="field-select"
            name="visual_type2"
            :select-source-url="route('optionslist')"
            >
            Select2
        </x-ui::table-col>
        <x-ui::table-col
            type="toggle-switch"
            name="email"
            class="w-28 h-right"
            >Email</x-ui::table-col>
        <x-ui::table-col
            type="field-select"
            name="favorite_number"
            class="w-28 h-left"
            placeholder="select number one three double bone"
            :selectOptions="['viens' => 'Viens', 'divi' => 'Divi']"
            >Favorite number</x-ui::table-col>
        <x-ui::table-col-actions menu="actions2" />
    </x-ui::table> --}}



    <x-ui::svgs :defer="true" />
    <x-ui::script :defer="true" />

</body>
</html>