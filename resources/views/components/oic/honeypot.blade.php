{{--
    Champ anti-robot (piège) à placer dans chaque formulaire public, après @csrf.
    Invisible et hors de la navigation clavier ; doit rester vide (règle « prohibited » dans OicFormRequest).
--}}
<div aria-hidden="true" style="position: absolute; left: -10000px; width: 1px; height: 1px; overflow: hidden">
    <label for="{{ \App\Http\Requests\Oic\OicFormRequest::HONEYPOT }}">{{ __('Ne pas remplir ce champ') }}</label>
    <input type="text" id="{{ \App\Http\Requests\Oic\OicFormRequest::HONEYPOT }}" name="{{ \App\Http\Requests\Oic\OicFormRequest::HONEYPOT }}" value="" tabindex="-1" autocomplete="off">
</div>
