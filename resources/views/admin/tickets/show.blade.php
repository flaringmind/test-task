<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Заявка №') . $ticket->id }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                        <div class="flex items-center justify-between  mb-3">
                            <div>
                                <h2>Заявка #{{ $ticket->id }}</h2>
                                <p class="text-gray-500">Создана: {{ $ticket->created_at->format('d.m.Y H:i') }}</p>
                            </div>
                            <div>
                                <a href="{{ route('admin.tickets.index') }}">
                                    <x-primary-button>Назад</x-primary-button>
                                </a>
                            </div>
                        </div>

                        <div class="card">
                            <div class="card-body">
                                <p class="py-1 whitespace-no-wrap"><b>Имя:</b> {{ $ticket->customer->name }}</p>
                                <p class="py-1 whitespace-no-wrap"><b>Email:</b> {{ $ticket->customer->email }}</p>
                                <p class="py-1 whitespace-no-wrap"><b>Телефон:</b> {{ $ticket->customer->phone_number }}</p>
                                <hr class="my-2">

                                @if(session('success'))
                                    <div class="bg-green-100 text-green-700 px-3 py-1 rounded my-2">
                                        {{ session('success') }}
                                    </div>
                                @endif

                                <form
                                    method="POST"
                                    action="{{ route('admin.tickets.update-status', $ticket) }}"
                                    class="flex items-center gap-3 my-2"
                                >
                                    @csrf
                                    @method('PATCH')
                                    <p class="py-1 whitespace-no-wrap"><b>Статус:</b></p>
                                    <select name="status" class="text-gray-900 text-sm border rounded px-4 py-1">
                                        @foreach(\App\Enums\TicketStatusEnum::cases() as $status)
                                            <option
                                                class="{{$status->color()}}"
                                                value="{{ $status->value }}"
                                                @selected($ticket->status === $status)
                                            >
                                                {{ $status->label() }}
                                            </option>
                                        @endforeach
                                    </select>

                                    <x-secondary-button type="submit">
                                        Сохранить
                                    </x-secondary-button>
                                </form>

                                @if($ticket->manager_responded_at)
                                    <p class="py-1 whitespace-no-wrap"><b>Дата ответа менеджера:</b> {{
                                        $ticket->manager_responded_at->format('d.m.Y H:i')
                                        }}
                                    </p>
                                @else
                                    <p class="py-1 whitespace-no-wrap">На эту заявку еще никто не ответил</p>
                                @endif

                                <hr class="my-3">
                                <p class="py-1 whitespace-no-wrap"><b>Тема:</b> {{ $ticket->subject }}</p>
                                <p class="py-3 whitespace-no-wrap"><b>Сообщение:</b> {{ $ticket->text }}</p>

                                <hr class="my-3">
                                <h3>Файлы</h3>

                                @foreach($ticket->getMedia('attachments') as $file)

                                    <a href="{{ $file->getUrl() }}" target="_blank" class="hover:underline">
                                        {{ $file->file_name }}
                                    </a>

                                    <br>

                                @endforeach
                                </div>
                            </div>
                        </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
