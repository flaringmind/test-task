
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

<table class="w-full">

    <thead>
    <tr>
        <th>ID</th>
        <th>Имя</th>
        <th>Email</th>
        <th>Телефон</th>
        <th>Статус</th>
        <th>Дата</th>
        <th></th>
    </tr>
    </thead>

    <tbody>
    @foreach($tickets as $ticket)

        <tr>

            <td>{{ $ticket->id }}</td>

            <td>{{ $ticket->customer->name }}</td>

            <td>{{ $ticket->customer->email }}</td>

            <td>{{ $ticket->customer->phone_number }}</td>

            <td>{{ $ticket->status }}</td>

            <td>{{ $ticket->created_at }}</td>

            <td>
                <a href="{{ route('admin.tickets.show',$ticket) }}">
                    Открыть
                </a>
            </td>

        </tr>

    @endforeach
    </tbody>

</table>

{{ $tickets->links() }}
