<x-widget.layout>
    <x-widget.card>
        <h2 class="text-xl font-semibold mb-4 text-center">
            Вы можете оставить обратную связь
        </h2>

        <div id="success" class="hidden bg-green-100 text-green-700 p-3 rounded mb-3"></div>
        <div id="error" class="hidden bg-red-100 text-red-700 p-3 rounded mb-3"></div>

        <form id="feedbackForm" class="space-y-3">
            <x-widget.input
                id="name"
                name="name"
                required
                placeholder="Ваше имя"
            />
            <x-widget.input-error class="mt-2" />
            <x-widget.input
                name="email"
                type="email"
                required
                placeholder="Email"
            />
            <x-widget.input
                name="phone_number"
                type="phone"
                required
                placeholder="Телефон"
            />
            <x-widget.input
                name="subject"
                type="text"
                required
                placeholder="Тема"
            />
            <x-widget.textarea
                name="message"
                placeholder="Текст сообщения"
            />
            <x-widget.button>
                Отправить заявку
            </x-widget.button>
        </form>
    </x-widget.card>
    <script>

    </script>

</x-widget.layout>




{{--
<form method="POST" action="{{ route('tickets.store') }}">
    @csrf

    <!-- Customer Name -->
    <div>
        <x-input-label for="title" :value="__('Title')" />
        <x-text-input id="title" name="title" class="block mt-1 w-full" type="text"
                      :value="old('title')" required/>
        <x-input-error :messages="$errors->get('title')" class="mt-2" />
    </div>

    <!-- Customer Phone Number -->
    <div>
        <x-input-label for="description" :value="__('Description')" />
        <textarea id="description" name="description" class="block mt-1 w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500
            dark:focus:ring-indigo-600 rounded-md shadow-sm" required>{{ old('description') }}</textarea>
        <x-input-error :messages="$errors->get('description')" class="mt-2" />
    </div>

    <!-- Customer Email -->
    <div>
        <x-input-label for="description" :value="__('Description')" />
        <textarea id="description" name="description" class="block mt-1 w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500
            dark:focus:ring-indigo-600 rounded-md shadow-sm" required>{{ old('description') }}</textarea>
        <x-input-error :messages="$errors->get('description')" class="mt-2" />
    </div>

    <!-- Subject -->
    <div>
        <x-input-label for="description" :value="__('Description')" />
        <textarea id="description" name="description" class="block mt-1 w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500
            dark:focus:ring-indigo-600 rounded-md shadow-sm" required>{{ old('description') }}</textarea>
        <x-input-error :messages="$errors->get('description')" class="mt-2" />
    </div>

    <!-- Text -->
    <div>
        <x-input-label for="description" :value="__('Description')" />
        <textarea id="description" name="description" class="block mt-1 w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500
            dark:focus:ring-indigo-600 rounded-md shadow-sm" required>{{ old('description') }}</textarea>
        <x-input-error :messages="$errors->get('description')" class="mt-2" />
    </div>

    <!-- Files -->
    <div>
        <x-input-label for="description" :value="__('Description')" />
        <textarea id="description" name="description" class="block mt-1 w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500
            dark:focus:ring-indigo-600 rounded-md shadow-sm" required>{{ old('description') }}</textarea>
        <x-input-error :messages="$errors->get('description')" class="mt-2" />
    </div>










    <!-- Deadline At -->
    <div>
        <x-input-label for="deadline_at" :value="__('Deadline')" />
        <x-text-input id="deadline_at" name="deadline_at" class="block mt-1 w-full" type="date" min="{{ now()->toDateString() }}"
                      :value="old('deadline_at')" required/>
        <x-input-error :messages="$errors->get('deadline_at')" class="mt-2" />
    </div>

    <!-- Assigned User -->
    <div>
        <x-input-label for="user_id" :value="__('Assigned user')" />
        <select id="user_id" name="user_id" class="block mt-1 w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm">
            @foreach($users as $user)
                <option value="{{ $user->id }}"
                    @selected(old('user_id') == $user->id) >
                    {{ $user->first_name . ' ' . $user->last_name }}
                </option>
            @endforeach
        </select>
        <x-input-error :messages="$errors->get('user_id')" class="mt-2" />
    </div>

    <!-- Assigned Client -->
    <div>
        <x-input-label for="client_id" :value="__('Assigned client')" />
        <select id="client_id" name="client_id" class="block mt-1 w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm">
            @foreach($clients as $client)
                <option value="{{ $client->id }}"
                    @selected(old('client_id') == $client->id) >
                    {{ $client->company_name }}
                </option>
            @endforeach
        </select>
        <x-input-error :messages="$errors->get('client_id')" class="mt-2" />
    </div>

    <!-- Status -->
    <div>
        <x-input-label for="status" :value="__('Status')" />
        <select id="status" name="status" class="block mt-1 w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm">
            @foreach(\App\Enums\ProjectStatus::cases() as $status)
                <option value="{{ $status->value }}"
                    @selected(old('status') == $status->value) >
                    {{ $status->value }}
                </option>
            @endforeach
        </select>
        <x-input-error :messages="$errors->get('status')" class="mt-2" />
    </div>


    <div class="flex items-center justify-center mt-4">
        <x-primary-button class="ms-4">
            {{ __('Save') }}
        </x-primary-button>
    </div>
</form>
--}}
