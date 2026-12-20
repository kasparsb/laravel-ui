<x-ui::title>{!! $post->title !!}</x-ui::title>
<x-ui::h-stack class="mt-1">
    <span class="c-muted t-3.5">{!! $post->date !!}</span>
    <span class="fw-b t-3.5">{{ $post->category_name }}</span>
</x-ui::h-stack>
<div class="mt-4 t-4 text-block">
    {!! $post->post_content !!}
</div>
