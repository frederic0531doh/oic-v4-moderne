{{--
    Bandeau de page de la version moderne — bloc v-moderne de docs/oic/maquette/PageHead.dc.html.
    Props : crumb (rubrique), title, lead, image (URL, optionnelle : asset('images/oic/…')).
    La rubrique du fil d'Ariane est un simple libellé, comme dans la maquette.
--}}
@props([
    'crumb' => 'À propos',
    'title' => 'Titre de la page',
    'lead' => null,
    'image' => null,
])

<section {{ $attributes }} style="position: relative; overflow: hidden; isolation: isolate; background: #061A33; color: #FFFFFF; font-family: Montserrat, sans-serif">
    <div aria-hidden="true" style="position: absolute; inset: 0; z-index: -1; background: radial-gradient(700px 360px at 80% 0%, rgba(6,84,149,.6), transparent 70%), radial-gradient(500px 260px at 0% 100%, rgba(242,126,47,.16), transparent 70%)"></div>
    <svg aria-hidden="true" focusable="false" viewBox="0 0 1440 420" preserveAspectRatio="none" style="position: absolute; inset: 0; z-index: -1; width: 100%; height: 100%; opacity: .45">
        <path class="phm-route" d="M-40 360 C 320 300, 560 400, 860 300 S 1260 160, 1500 200" fill="none" stroke="#F27E2F" stroke-width="2"></path>
        <path class="phm-route" d="M-40 400 C 420 360, 700 420, 1000 360 S 1320 300, 1500 330" fill="none" stroke="#BDC8DC" stroke-width="1.2" style="animation-duration: 4s"></path>
    </svg>
    <div style="max-width: 1240px; margin: 0 auto; padding: 56px 24px 72px; display: flex; flex-wrap: wrap; gap: 48px; align-items: center; justify-content: space-between">
        <div class="phm-in" style="flex: 1 1 560px; min-width: 0; display: flex; flex-direction: column; gap: 18px">
            <nav aria-label="{{ __('oic.page_head.breadcrumb') }}" style="display: flex; flex-wrap: wrap; gap: 6px; font-size: 13px">
                <a href="{{ route('home') }}" style="color: #FFFFFF; text-decoration: none; padding: 6px 14px; border-radius: 999px; background: rgba(255,255,255,.1); border: 1px solid rgba(255,255,255,.18)">{{ __('oic.page_head.home') }}</a>
                <span style="padding: 6px 14px; border-radius: 999px; background: rgba(255,255,255,.1); border: 1px solid rgba(255,255,255,.18); color: #D5DEEA">{{ $crumb }}</span>
                <span aria-current="page" style="padding: 6px 14px; border-radius: 999px; background: #F27E2F; color: #FFFFFF; font-weight: 600">{{ $title }}</span>
            </nav>
            <h1 class="phm-title" style="margin: 0; font-family: Jost, sans-serif; font-weight: 700; font-size: 56px; line-height: 60px; letter-spacing: -0.02em; color: #FFFFFF">{{ $title }}</h1>
            <span aria-hidden="true" style="display: block; width: 120px; height: 4px; border-radius: 4px; background: linear-gradient(90deg, #FFFFFF, #F27E2F)"></span>
            @if ($lead)
                <p style="margin: 0; max-width: 62ch; font-size: 19px; line-height: 30px; color: #D5DEEA">{{ $lead }}</p>
            @endif
        </div>
        @if ($image)
            <div class="phm-in2" style="flex: 0 1 440px; min-width: 280px; position: relative">
                <img class="phm-img" src="{{ $image }}" alt="" style="display: block; width: 100%; height: 300px; object-fit: cover; border-radius: 28px; box-shadow: 0 30px 60px rgba(0,0,0,.35)">
                <span style="position: absolute; left: -16px; bottom: 24px; display: inline-flex; align-items: center; gap: 10px; padding: 10px 16px; border-radius: 999px; background: rgba(255,255,255,.12); border: 1px solid rgba(255,255,255,.3); backdrop-filter: blur(12px); font-size: 13px; font-weight: 600; color: #FFFFFF"><span class="ph-pulse" aria-hidden="true"></span>{{ __('oic.page_head.badge') }}</span>
            </div>
        @endif
    </div>
</section>
