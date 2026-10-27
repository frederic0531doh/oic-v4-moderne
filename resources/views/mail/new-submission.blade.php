<x-mail::message>
# {{ $submission->type->label() }} reçu(e)

Une nouvelle demande est arrivée sur le site oic.ci.

- **Référence :** {{ $submission->reference }}
- **Reçue le :** {{ $submission->created_at->translatedFormat('d F Y à H:i') }}

<x-mail::button :url="$url">
Ouvrir dans l'administration
</x-mail::button>

{{ config('app.name') }}
</x-mail::message>
