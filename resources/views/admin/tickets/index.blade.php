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
                    <form method="GET" class="mb-4 flex gap-2">
                        <input type="text" name="email" placeholder="Email">
                        <input type="text" name="phone" placeholder="Телефон">
                        <select name="status">
                            <option value="">Все</option>
                            <option value="new">Новые</option>
                            <option value="in_progress">В работе</option>
                            <option value="processed">Обработано</option>
                        </select>
                        <input type="date" name="date_from">
                        <input type="date" name="date_to">

                        <button type="submit">Фильтр</button>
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
                                    {{ $ticket->status }}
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
