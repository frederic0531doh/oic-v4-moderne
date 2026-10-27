{{--
    Pied de page de la version moderne — bloc v-moderne de docs/oic/maquette/Footer.dc.html.
    Colonnes : config('oic.footer_columns') ; coordonnées : config('oic.contact').
--}}
@php
    $contact = config('oic.contact');
    $columns = collect(config('oic.footer_columns', []))->map(fn (array $column) => [
        'title' => $column['title'],
        'links' => collect($column['links'])->map(fn (array $link) => [
            'label' => $link['label'],
            'href' => route($link['route'], $link['params'] ?? []),
        ])->all(),
    ]);
@endphp

<footer {{ $attributes }} style="background: #061A33; color: #FFFFFF; font-family: Montserrat, sans-serif; position: relative; overflow: hidden; isolation: isolate">
    <div aria-hidden="true" style="position: absolute; inset: 0; z-index: -1; background: radial-gradient(700px 300px at 90% 0%, rgba(6,84,149,.5), transparent 70%)"></div>
    <div style="max-width: 1240px; margin: 0 auto; padding: 72px 24px 32px">
        <div style="display: flex; flex-wrap: wrap; gap: 24px; justify-content: space-between; align-items: center; padding-bottom: 48px; border-bottom: 1px solid rgba(255,255,255,.12)">
            <p style="margin: 0; font-family: Jost, sans-serif; font-weight: 700; font-size: 40px; line-height: 46px; letter-spacing: -0.02em; max-width: 640px">{{ __('oic.footer.hook') }} <span style="color: #F27E2F">{{ __('oic.footer.hook_accent') }}</span></p>
            <div style="display: flex; flex-wrap: wrap; gap: 12px">
                <a class="ft-btn" href="{{ route('contact.appointment') }}" style="background: #F27E2F; color: #FFFFFF">{{ __('oic.footer.appointment') }}<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"></path></svg></a>
                <a class="ft-btn" href="{{ route('contact.index') }}" style="color: #FFFFFF; border: 1px solid rgba(255,255,255,.35)">{{ __('oic.footer.contact') }}</a>
            </div>
        </div>
        <div style="display: flex; flex-wrap: wrap; gap: 40px; padding-top: 48px">
            <div style="flex: 1 1 280px; max-width: 340px; display: flex; flex-direction: column; gap: 18px">
                <img src="{{ asset('images/oic/logos/oic-logo-blanc.svg') }}" alt="{{ __('oic.footer.logo_alt') }}" style="height: 56px; width: auto; align-self: flex-start">
                <p style="margin: 0; font-size: 14px; line-height: 23px; color: #BDC8DC">{{ $contact['address'] }}<br>{{ $contact['postal'] }}<br>{{ $contact['phone'] }} · {{ $contact['email'] }}</p>
                <div style="display: flex; gap: 12px; align-items: center; padding: 12px; border-radius: 18px; background: rgba(255,255,255,.06); border: 1px solid rgba(255,255,255,.12)">
                    <img src="{{ asset('images/oic/certifications/afaq-iso9001.png') }}" alt="{{ __('oic.footer.iso9001_alt') }}" style="height: 48px; width: auto; border-radius: 6px">
                    <img src="{{ asset('images/oic/certifications/afaq-iso27001.jpg') }}" alt="{{ __('oic.footer.iso27001_alt') }}" style="height: 48px; width: auto; border-radius: 6px">
                    <span style="font-size: 13px; line-height: 18px; color: #D5DEEA">{{ __('oic.footer.certified') }}</span>
                </div>
            </div>
            <div style="flex: 2 1 560px; display: grid; grid-template-columns: repeat(auto-fit, minmax(160px, 1fr)); gap: 24px">
                @foreach ($columns as $column)
                    <div style="display: flex; flex-direction: column">
                        <span style="font-family: 'Barlow Condensed', sans-serif; font-weight: 600; font-size: 15px; letter-spacing: .16em; text-transform: uppercase; color: #F27E2F; margin-bottom: 10px">{{ $column['title'] }}</span>
                        @foreach ($column['links'] as $link)
                            <a class="ftm-link" href="{{ $link['href'] }}">{{ $link['label'] }}</a>
                        @endforeach
                    </div>
                @endforeach
            </div>
        </div>
        <div style="display: flex; flex-wrap: wrap; gap: 12px 24px; justify-content: space-between; margin-top: 48px; padding-top: 20px; border-top: 1px solid rgba(255,255,255,.12); font-size: 13px; color: #9FB0C9">
            <span>{{ __('oic.footer.legal') }}</span>
            <span style="display: flex; gap: 6px; height: 4px; align-self: center" aria-hidden="true"><span style="width: 40px; border-radius: 4px; background: #F27E2F"></span><span style="width: 40px; border-radius: 4px; background: #FFFFFF"></span><span style="width: 40px; border-radius: 4px; background: #46A24B"></span></span>
        </div>
    </div>
</footer>
