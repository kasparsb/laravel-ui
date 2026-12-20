@if ($row)
<x-ui::button-outline
    class="icon"
    name="openarticle"
    as="link"
    target="_blank"

    :link="$row->link"
    data-post-content-link="{{ route('lasearch.single', $row->post_id) }}"
    >
    <x-tabler-link />
</x-ui::button-outline>
@endif