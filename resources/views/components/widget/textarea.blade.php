@props(['name' => 'text','placeholder'=>'Текст сообщения'])

<textarea
    name="{{ $name }}"
    placeholder="{{ $placeholder }}"
    rows="2"
    class="w-full border rounded-lg p-2 mt-2 focus:ring-2 focus:ring-blue-500 focus:outline-none"
></textarea>
