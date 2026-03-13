@props([
    'name' => 'attachments[]',
    'multiple' => true,
])

<div
    id="dropzone"
    class="border border-dashed border-black rounded-lg mt-2 p-6 text-center cursor-pointer hover:border-blue-400 transition"
>
    <input
        type="file"
        id="file-input"
        name="{{ $name }}"
        @if($multiple) multiple @endif
        class="hidden"
    >
    <p class="text-gray-600">
        Выберите файлы
    </p>
    <p class="text-sm text-gray-400">
        или перетащите их сюда
    </p>
</div>
<div id="file-preview" class="mt-4 space-y-2"></div>
