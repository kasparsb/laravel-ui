@extends('layout')

@section('content')

<x-ui::page class="scroll-beyond">

    <div class="col-items">
        <x-ui::title class="t-4">Manual pagination</x-ui::title>
        <x-ui::pagination
            itemsPerPage="20"
            itemsCount="434"
            :currentPage="$page"
            :link="route('pagination', ['page' => '#page#'])"

            onEachSide="2"
            />
    </div>

    <div class="col-items">
        <x-ui::title class="t-4">With paginator</x-ui::title>
        <x-ui::pagination
            :paginator="$products"
            onEachSide="1"
            onEdges="1"
            />
    </div>

    <div class="col-items">
        <x-ui::title class="t-4">Hide navigation</x-ui::title>
        <x-ui::pagination
            :paginator="$products"
            :hideNav="true"
            onEachSide="1"
            onEdges="1"
            />
    </div>

    <div class="col-items">
        <x-ui::title class="t-4">Without edges, withous sides</x-ui::title>
        <x-ui::pagination
            :paginator="$products"
            :hideNav="false"
            onEachSide="0"
            onEdges="0"
            />
    </div>

    <div class="col-items">
        <x-ui::title class="t-4">Without edges, withous sides, no current highlite</x-ui::title>
        <x-ui::pagination
            :paginator="$products"
            :hideNav="false"
            currentPageVariant="ghost"
            navVariant="outline"
            onEachSide="0"
            onEdges="0"
            />
    </div>

    <div class="col-items">
        <x-ui::title class="t-4">Laravel paginator</x-ui::title>
        <style>
            ul.pagination,
            ul.pagination li {
                list-style-type: none;
                margin: 0;
                padding: 0;
            }
            ul.pagination {
                display: flex;
            }
            ul.pagination li {
                display: block;
                padding: 4px;
            }
        </style>
        {{ $products->links() }}
    </div>

</x-ui::page>

@endsection