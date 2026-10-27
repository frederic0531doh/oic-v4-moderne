<x-mail::message>
# {{ __('Votre demande a bien été reçue') }}

{{ __('Bonjour :name,', ['name' => $submission->name]) }}

{{ __('Nous avons bien reçu votre demande (:type) envoyée sur le site de l’Office Ivoirien des Chargeurs. Nos équipes vous répondront dans les meilleurs délais.', ['type' => __($submission->type->label())]) }}

**{{ __('Votre numéro de référence : :reference', ['reference' => $submission->reference]) }}**

@if ($trackingUrl)
<x-mail::button :url="$trackingUrl">
{{ __('Suivre mon ticket') }}
</x-mail::button>
@endif

{{ __('Pour toute question : :phone · :email', ['phone' => config('oic.contact.phone'), 'email' => config('oic.contact.email')]) }}

Office Ivoirien des Chargeurs
</x-mail::message>
