@props(['name','placeholder'=>''])

<textarea
    name="{{ $name }}"
    placeholder="{{ $placeholder }}"
    rows="4"
    class="w-full border rounded-lg p-3 focus:ring-2 focus:ring-blue-500 focus:outline-none"
></textarea>
