@props(['name','type'=>'text','placeholder'=>''])

<input
    name="{{ $name }}"
    type="{{ $type }}"
    placeholder="{{ $placeholder }}"
    class="w-full border rounded-lg p-3 focus:ring-2 focus:ring-blue-500 focus:outline-none"
/>
