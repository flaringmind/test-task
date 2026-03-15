<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Заявки') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <form method="GET" action="{{ route('admin.tickets.index') }}"
                          class="p-4 rounded-lg shadow mb-6">
                        <div class="flex justify-center gap-3 mx-4 flex justify-center gap-3 mb-6">
                            <input
                                type="text"
                                name="email"
                                value="{{ request('email') }}"
                                placeholder="Email"
                                class="text-gray-900 border rounded p-2">
                            <input
                                type="text"
                                name="phone_number"
                                value="{{ request('phone_number') }}"
                                placeholder="Телефон"
                                class="text-gray-900 border rounded p-2">
                            <select name="status" class="text-gray-900 border rounded p-2 w-full">
                                <option value="">Все</option>
                                <option value="new"
                                    @selected(request('status') == 'new')>
                                    Новые
                                </option>
                                <option value="in_progress"
                                    @selected(request('status') == 'in_progress')>
                                    В работе
                                </option>
                                <option value="processed"
                                    @selected(request('status') == 'processed')>
                                    Обработанные
                                </option>
                            </select>

                            <input type="date" name="date_from" value="{{request('date_from')}}" class="text-gray-900 border rounded p-2">
                            <input type="date" name="date_to" value="{{request('date_to')}}" class="text-gray-900 border rounded p-2">

                            <x-secondary-button  type="submit">
                                Применить
                            </x-secondary-button>

                            <a href="{{ route('admin.tickets.index') }}"
                                class="inline-flex items-center px-4 py-2 bg-gray-800 dark:bg-gray-200 border
                                border-transparent rounded-md font-semibold text-xs text-white dark:text-gray-800 uppercase
                                tracking-widest hover:bg-gray-700 dark:hover:bg-white">
                                Сбросить
                            </a>

                        </div>
                    </form>

                    @if (session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif

                    <table class="container w-full mx-auto">
                        <thead class="border-b border-gray-200 dark:border-gray-600">
                        <tr>
                            <th class="text-left px-6 py-4 whitespace-no-wrap">
                                ID
                            </th>
                            <th class="text-left px-6 py-4 whitespace-no-wrap">
                                Имя
                            </th>
                            <th class="text-left px-6 py-4 whitespace-no-wrap">
                                Email
                            </th>
                            <th class="text-left px-6 py-4 whitespace-no-wrap">
                                Телефон
                            </th>
                            <th class="text-left px-6 py-4 whitespace-no-wrap">
                                Статус
                            </th>
                            <th class="text-left px-6 py-4 whitespace-no-wrap">
                                Дата
                            </th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($tickets as $ticket)
                            <tr>
                                <td class="px-6 py-4 whitespace-no-wrap">
                                    {{ $ticket->id }}
                                </td>
                                <td class="px-6 py-4 whitespace-no-wrap">
                                    {{ $ticket->customer->name }}
                                </td>
                                <td class="px-6 py-4 whitespace-no-wrap">
                                    {{ $ticket->customer->email }}
                                </td>
                                <td class="px-6 py-4 whitespace-no-wrap">
                                    {{ $ticket->customer->phone_number }}
                                </td>
                                <td class="px-6 py-4 whitespace-no-wrap">
                                    <span class="px-3 py-2 rounded text-xs {{ $ticket->status->color() }}">
                                        {{ $ticket->status->label() }}
                                    </span>

                                </td>
                                <td class="px-6 py-4 whitespace-no-wrap">
                                    {{ $ticket->created_at->format('d.m.Y H:i') }}
                                </td>
                                <td>
                                    <a href="{{ route('admin.tickets.show', $ticket) }}">
                                        <x-primary-button>Открыть</x-primary-button>
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>

                    <div class="mt-4">
                        {{ $tickets->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
