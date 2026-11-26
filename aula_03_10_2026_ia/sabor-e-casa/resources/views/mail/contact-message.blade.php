<x-mail::message>
# Nova mensagem de contato

**Nome:** {{ $contactMessage->name }}
**E-mail:** {{ $contactMessage->email }}
**Assunto:** {{ $contactMessage->subject }}

<x-mail::panel>
{{ $contactMessage->message }}
</x-mail::panel>

<x-mail::button :url="route('admin.dashboard')">
Abrir painel
</x-mail::button>

{{ setting('site_name') }}
</x-mail::message>
