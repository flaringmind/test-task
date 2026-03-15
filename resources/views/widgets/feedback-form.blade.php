<x-widget.layout>
    <h2 class="text-xl font-semibold mb-2 text-center">
        Вы можете оставить обратную связь
    </h2>

    <form id="feedback-form">
        <x-widget.input
            id="name"
            name="name"
            required
            placeholder="Ваше имя"
        />
        <x-widget.input-error id="name-error"/>

        <x-widget.input
            id="email"
            name="email"
            type="email"
            required
            placeholder="Email"
        />
        <x-widget.input-error id="email-error"/>

        <x-widget.input
            id="phone"
            name="phone_number"
            type="tel"
            required
            placeholder="+131234567890"
        />
        <x-widget.input-error id="phone_number-error"/>

        <x-widget.input
            id="subject"
            name="subject"
            type="text"
            required
            placeholder="Тема"
        />
        <x-widget.input-error id="subject-error"/>

        <x-widget.textarea/>
        <x-widget.input-error id="text-error"/>

        <x-widget.file-dropzone/>
        <x-widget.input-error id="attachments-error"/>

        <div id="success" class="hidden bg-green-100 text-green-700 p-2 rounded-lg mb-2"></div>
        <div id="error" class="hidden bg-red-100 text-red-700 p-2 rounded-lg mb-2"></div>
        <div id="ratelimit-error" class="hidden bg-red-100 text-red-700 p-2 rounded-lg mb-2"></div>

        <x-widget.button>
            Отправить заявку
        </x-widget.button>
    </form>
</x-widget.layout>
