@props(['id','name','type'=>'text','placeholder'=>''])

<input
    id="{{ $id }}"
    name="{{ $name }}"
    type="{{ $type }}"
    placeholder="{{ $placeholder }}"
    class="w-full border rounded-lg mt-2 p-2 focus:ring-2 focus:ring-blue-500 focus:outline-none"
/>
