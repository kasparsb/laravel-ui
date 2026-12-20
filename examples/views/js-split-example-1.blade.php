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

    <x-ui::form
        :replace-html="true"
        method="post"
        :action="route('js-split-example-1', ['fragment' => 'field-select'])">
        <x-ui::button
            type="submit"
            loading="onsubmit"
            >Post and replace html</x-ui::button>
    </x-ui::form>


    @if ($req->fragment == 'field-select')
    @fragment('field-select')
    <x-ui::form
        method="post"
        :replace-html="true"
        :action="route('post-return-form')"
        >
        <x-ui::v-stack>
            <x-ui::field-select
                name="number"
                :options="['viens', 'divi', 'trīs']"
                label="Select one"
                placeholder="Numbers" />
            <x-ui::field-date
                name="date"
                label="Date" />
            <x-ui::button-outline
                loading="onsubmit"
                type="submit">Submit</x-ui::button-outline>
        </x-ui::v-stack>
    </x-ui::form>
    @endFragment
    @endif



    <x-ui::svgs />
    <x-ui::script :defer="true" />

</body>
</html>