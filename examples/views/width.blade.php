@extends('layout')

@section('content')

<x-ui::page class="scroll-beyond">
    <div class="width w-full"><label class="t-3.5 px-2">w-full</label></div>
    <div class="width w-0.5"><label class="t-3.5 px-2">w-0.5</label></div>
    <div class="width w-1"><label class="t-3.5 px-2">w-1</label></div>
    <div class="width w-1.5"><label class="t-3.5 px-2">w-1.5</label></div>
    <div class="width w-2"><label class="t-3.5 px-2">w-2</label></div>
    <div class="width w-2.5"><label class="t-3.5 px-2">w-2.5</label></div>
    <div class="width w-3"><label class="t-3.5 px-2">w-3</label></div>
    <div class="width w-3.5"><label class="t-3.5 px-2">w-3.5</label></div>
    <div class="width w-4"><label class="t-3.5 px-2">w-4</label></div>
    <div class="width w-5"><label class="t-3.5 px-2">w-5</label></div>
    <div class="width w-6"><label class="t-3.5 px-2">w-6</label></div>
    <div class="width w-7"><label class="t-3.5 px-2">w-7</label></div>
    <div class="width w-8"><label class="t-3.5 px-2">w-8</label></div>
    <div class="width w-9"><label class="t-3.5 px-2">w-9</label></div>
    <div class="width w-10"><label class="t-3.5 px-2">w-10</label></div>
    <div class="width w-11"><label class="t-3.5 px-2">w-11</label></div>
    <div class="width w-12"><label class="t-3.5 px-2">w-12</label></div>
    <div class="width w-14"><label class="t-3.5 px-2">w-14</label></div>
    <div class="width w-16"><label class="t-3.5 px-2">w-16</label></div>
    <div class="width w-18"><label class="t-3.5 px-2">w-18</label></div>
    <div class="width w-20"><label class="t-3.5 px-2">w-20</label></div>
    <div class="width w-24"><label class="t-3.5 px-2">w-24</label></div>
    <div class="width w-28"><label class="t-3.5 px-2">w-28</label></div>
    <div class="width w-32"><label class="t-3.5 px-2">w-32</label></div>
    <div class="width w-36"><label class="t-3.5 px-2">w-36</label></div>
    <div class="width w-40"><label class="t-3.5 px-2">w-40</label></div>
    <div class="width w-44"><label class="t-3.5 px-2">w-44</label></div>
    <div class="width w-48"><label class="t-3.5 px-2">w-48</label></div>
    <div class="width w-52"><label class="t-3.5 px-2">w-52</label></div>
    <div class="width w-56"><label class="t-3.5 px-2">w-56</label></div>
    <div class="width w-64"><label class="t-3.5 px-2">w-64</label></div>
    <div class="width w-72"><label class="t-3.5 px-2">w-72</label></div>
    <div class="width w-80"><label class="t-3.5 px-2">w-80</label></div>
    <div class="width w-96"><label class="t-3.5 px-2">w-96</label></div>
    <div class="width w-112"><label class="t-3.5 px-2">w-112</label></div>
    <div class="width w-128"><label class="t-3.5 px-2">w-128</label></div>
    <div class="width w-144"><label class="t-3.5 px-2">w-144</label></div>
    <div class="width w-160"><label class="t-3.5 px-2">w-160</label></div>
</x-ui::page>
@endsection

@section('scripts')
<style>
    .width {
        background-color: hsl(var(--color-blue-200));
        position: relative;
        height: 40px;
    }
    .width label {
        position: absolute;
        left: 0;
        top: 0;
        height: 40px;
        line-height: 40px;
        width: 100px;
    }
</style>
@endsection