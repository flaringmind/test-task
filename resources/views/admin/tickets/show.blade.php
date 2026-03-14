<h2>Заявка #{{ $ticket->id }}</h2>

<p><b>Имя:</b> {{ $ticket->customer->name }}</p>
<p><b>Email:</b> {{ $ticket->customer->email }}</p>
<p><b>Телефон:</b> {{ $ticket->customer->phone_number }}</p>

<p><b>Тема:</b> {{ $ticket->subject }}</p>

<p>{{ $ticket->text }}</p>
