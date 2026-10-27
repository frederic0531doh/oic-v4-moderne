/* @ds-bundle: {"format":4,"namespace":"OIC","components":[{"name":"Button"},{"name":"Badge"},{"name":"Icon"},{"name":"SectionTitle"},{"name":"FlagLine"},{"name":"NavBar"},{"name":"Hero"},{"name":"ServiceCard"},{"name":"NewsCard"},{"name":"StatTile"},{"name":"Timeline"},{"name":"CircleFrame"},{"name":"Quote"},{"name":"Notice"},{"name":"FormField"},{"name":"Footer"}]} */
(function () {
  var React = window.React;
  var h = React.createElement;
  var useState = React.useState;

  function cx() {
    var out = [];
    for (var i = 0; i < arguments.length; i++) if (arguments[i]) out.push(arguments[i]);
    return out.join(' ');
  }
  function omit(obj, keys) {
    var o = {};
    for (var k in obj) if (Object.prototype.hasOwnProperty.call(obj, k) && keys.indexOf(k) < 0) o[k] = obj[k];
    return o;
  }

  /* ---------- Icon (Lucide, ISC) ---------- */
  var ICONS = {
    'arrow-right': [['path', { d: 'M5 12h14' }], ['path', { d: 'm12 5 7 7-7 7' }]],
    'external-link': [['path', { d: 'M15 3h6v6' }], ['path', { d: 'M10 14 21 3' }], ['path', { d: 'M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6' }]],
    'chevron-down': [['path', { d: 'm6 9 6 6 6-6' }]],
    'alert': [['path', { d: 'm21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3' }], ['path', { d: 'M12 9v4' }], ['path', { d: 'M12 17h.01' }]],
    'info': [['circle', { cx: 12, cy: 12, r: 10 }], ['path', { d: 'M12 16v-4' }], ['path', { d: 'M12 8h.01' }]],
    'check': [['circle', { cx: 12, cy: 12, r: 10 }], ['path', { d: 'm9 12 2 2 4-4' }]],
    'x': [['circle', { cx: 12, cy: 12, r: 10 }], ['path', { d: 'm15 9-6 6' }], ['path', { d: 'm9 9 6 6' }]],
    'clock': [['circle', { cx: 12, cy: 12, r: 10 }], ['path', { d: 'M12 6v6l4 2' }]],
    'phone': [['path', { d: 'M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z' }]],
    'mail': [['rect', { width: 20, height: 16, x: 2, y: 4, rx: 2 }], ['path', { d: 'm22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7' }]],
    'map-pin': [['path', { d: 'M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z' }], ['circle', { cx: 12, cy: 10, r: 3 }]],
    'calendar': [['rect', { width: 18, height: 18, x: 3, y: 4, rx: 2 }], ['path', { d: 'M16 2v4' }], ['path', { d: 'M8 2v4' }], ['path', { d: 'M3 10h18' }]],
    'trending-up': [['polyline', { points: '22 7 13.5 15.5 8.5 10.5 2 17' }], ['polyline', { points: '16 7 22 7 22 13' }]],
    'globe': [['circle', { cx: 12, cy: 12, r: 10 }], ['path', { d: 'M12 2a14.5 14.5 0 0 0 0 20 14.5 14.5 0 0 0 0-20' }], ['path', { d: 'M2 12h20' }]],
    'search': [['circle', { cx: 11, cy: 11, r: 8 }], ['path', { d: 'm21 21-4.3-4.3' }]],
    'menu': [['path', { d: 'M4 6h16' }], ['path', { d: 'M4 12h16' }], ['path', { d: 'M4 18h16' }]],
    'download': [['path', { d: 'M12 15V3' }], ['path', { d: 'M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4' }], ['path', { d: 'm7 10 5 5 5-5' }]]
  };
  function Icon(props) {
    var name = props.name, size = props.size || 20;
    var parts = ICONS[name] || ICONS.info;
    return h('svg', {
      className: cx('oic-icon', props.className), width: size, height: size, viewBox: '0 0 24 24',
      fill: 'none', stroke: 'currentColor', strokeWidth: props.strokeWidth || 2, strokeLinecap: 'round', strokeLinejoin: 'round',
      'aria-hidden': props.label ? undefined : true, 'aria-label': props.label, role: props.label ? 'img' : undefined
    }, parts.map(function (p, i) { return h(p[0], Object.assign({ key: i }, p[1])); }));
  }
  Icon.names = Object.keys(ICONS);

  /* ---------- Button ---------- */
  function Button(props) {
    var variant = props.variant || 'primary', size = props.size || 'md';
    var rest = omit(props, ['variant', 'size', 'icon', 'iconRight', 'href', 'className', 'children', 'external']);
    var tag = props.href ? 'a' : 'button';
    var extra = props.href ? { href: props.href } : { type: props.type || 'button' };
    if (props.external) { extra.target = '_blank'; extra.rel = 'noopener'; }
    var right = props.iconRight || (props.external ? 'external-link' : null);
    return h(tag, Object.assign({}, rest, extra, { className: cx('oic-btn', 'button', 'oic-btn--' + variant, 'oic-btn--' + size, props.className) }),
      props.icon ? h(Icon, { name: props.icon, size: 18 }) : null,
      h('span', null, props.children),
      right ? h(Icon, { name: right, size: 18 }) : null,
      props.external ? h('span', { className: 'oic-sr' }, ' (nouvel onglet)') : null
    );
  }

  /* ---------- Badge ---------- */
  var BADGE_ICON = { info: 'info', succes: 'check', attente: 'clock', danger: 'x', neutre: null };
  function Badge(props) {
    var tone = props.tone || 'neutre';
    var ic = props.icon === false ? null : (props.icon || BADGE_ICON[tone]);
    return h('span', { className: cx('oic-badge', 'caption', 'oic-badge--' + tone, props.className) },
      ic ? h(Icon, { name: ic, size: 14 }) : null, props.children);
  }

  /* ---------- FlagLine ---------- */
  function FlagLine(props) {
    return h('span', { className: cx('oic-flag', props.align === 'center' && 'oic-flag--center', props.className), style: props.width ? { width: props.width } : null, 'aria-hidden': true },
      h('span', { className: 'oic-flag__o' }), h('span', { className: 'oic-flag__v' }));
  }

  /* ---------- SectionTitle ---------- */
  function SectionTitle(props) {
    var Tag = props.as || 'h2';
    return h('div', { className: cx('oic-stitle', props.inverse && 'oic-stitle--inverse', props.align === 'center' && 'oic-stitle--center', props.className) },
      props.number != null ? h('span', { className: 'oic-stitle__num', 'aria-hidden': true }, props.number) : null,
      props.eyebrow ? h('p', { className: 'oic-stitle__eyebrow eyebrow' }, props.eyebrow) : null,
      h(Tag, { className: 'oic-stitle__title' },
        h('strong', { className: 'h2' }, props.strong),
        props.light ? h('span', { className: 'h2-light' }, ' ' + props.light) : null),
      h('span', { className: 'oic-stitle__rule', 'aria-hidden': true }),
      props.children ? h('p', { className: 'oic-stitle__lead lead' }, props.children) : null
    );
  }

  /* ---------- NavBar ---------- */
  function NavBar(props) {
    return props.variant === 'pilule' ? h(NavBarPill, props) : h(NavBarMega, props);
  }

  /* Méga-menu institutionnel (variante par défaut) */
  function NavBarMega(props) {
    var items = props.items || [];
    var s = useState(props.defaultOpen == null ? -1 : props.defaultOpen), open = s[0], setOpen = s[1];
    var m = useState(false), mobile = m[0], setMobile = m[1];
    return h('header', { className: cx('oic-mh', props.className) },
      h('div', { className: 'oic-mh__inner' },
        h('a', { className: 'oic-mh__logo', href: props.homeHref || '#' },
          props.logoSrc ? h('img', { src: props.logoSrc, alt: 'Office Ivoirien des Chargeurs — accueil' }) : h('span', { className: 'h3' }, 'OIC')),
        h('nav', { className: cx('oic-mh__nav', mobile && 'is-open'), 'aria-label': 'Menu principal' },
          h('ul', { className: 'oic-mh__list' }, items.map(function (it, i) {
            var hasSub = it.children && it.children.length;
            var isOpen = open === i;
            return h('li', {
              key: i, className: cx('oic-mh__item', it.active && 'is-active', isOpen && 'is-open'),
              onMouseEnter: hasSub ? function () { setOpen(i); } : null,
              onMouseLeave: hasSub ? function () { setOpen(-1); } : null
            },
              hasSub
                ? h('button', { className: 'oic-mh__link nav', 'aria-expanded': isOpen, onClick: function () { setOpen(isOpen ? -1 : i); } }, it.label, h(Icon, { name: 'chevron-down', size: 16 }))
                : h('a', { className: 'oic-mh__link nav', href: it.href || '#', 'aria-current': it.active ? 'page' : undefined }, it.label),
              hasSub && isOpen ? h('div', { className: 'oic-mh__panel' },
                h('div', { className: cx('oic-mh__panel-inner', it.featured && 'has-feat') },
                  h('div', { className: 'oic-mh__intro' },
                    h('p', { className: 'oic-mh__kicker eyebrow' }, it.label),
                    h('p', { className: 'oic-mh__title h3' }, it.title || it.label),
                    it.description ? h('p', { className: 'oic-mh__desc small' }, it.description) : null),
                  h('ul', { className: 'oic-mh__grid' }, it.children.map(function (c, j) {
                    return h('li', { key: j }, h('a', { className: 'oic-mh__sub', href: c.href || '#', target: c.external ? '_blank' : undefined, rel: c.external ? 'noopener' : undefined },
                      h('span', { className: 'oic-mh__sub-label body-strong' }, c.label, c.external ? h(Icon, { name: 'external-link', size: 14 }) : null),
                      c.description ? h('span', { className: 'oic-mh__sub-desc small' }, c.description) : null));
                  })),
                  it.featured ? h('div', { className: 'oic-mh__feat' },
                    it.featured.eyebrow ? h('p', { className: 'oic-mh__feat-eyebrow eyebrow' }, it.featured.eyebrow) : null,
                    h('p', { className: 'oic-mh__feat-title h4' }, it.featured.title),
                    it.featured.text ? h('p', { className: 'oic-mh__feat-text small' }, it.featured.text) : null,
                    it.featured.cta ? h('div', null, h(Button, { variant: 'accent', size: 'sm', href: it.featured.href || '#', external: it.featured.external }, it.featured.cta)) : null
                  ) : null
                )) : null
            );
          }))
        ),
        h('div', { className: 'oic-mh__tools' },
          h('button', { className: 'oic-mh__icon-btn', 'aria-label': 'Rechercher', type: 'button' }, h(Icon, { name: 'search', size: 20 })),
          props.lang ? h('div', { className: 'oic-mh__lang caption', role: 'group', 'aria-label': 'Langue' },
            ['FR', 'EN'].map(function (l) { return h('a', { key: l, href: '#', 'aria-current': props.lang === l ? 'true' : undefined }, l); })) : null,
          props.cta ? h(Button, { variant: 'primary', size: 'sm', href: props.cta.href || '#', external: props.cta.external, className: 'oic-mh__cta' }, props.cta.label) : null,
          h('button', { className: 'oic-mh__burger oic-mh__icon-btn', 'aria-expanded': mobile, 'aria-label': 'Menu', type: 'button', onClick: function () { setMobile(!mobile); } }, h(Icon, { name: 'menu', size: 22 }))
        )
      )
    );
  }

  /* Barre pilule (maquette d'origine) */
  function NavBarPill(props) {
    var items = props.items || [];
    var s = useState(props.defaultOpen == null ? -1 : props.defaultOpen), open = s[0], setOpen = s[1];
    var m = useState(false), mobile = m[0], setMobile = m[1];
    return h('header', { className: cx('oic-header', props.className) },
      h('div', { className: 'oic-header__inner' },
        h('a', { className: 'oic-header__logo', href: props.homeHref || '#' },
          props.logoSrc ? h('img', { src: props.logoSrc, alt: 'Office Ivoirien des Chargeurs — accueil' }) : h('span', { className: 'h3' }, 'OIC')),
        h('button', { className: 'oic-header__burger', 'aria-expanded': mobile, 'aria-label': 'Menu', onClick: function () { setMobile(!mobile); } }, h(Icon, { name: 'menu', size: 24 })),
        h('nav', { className: cx('oic-nav', mobile && 'is-open'), 'aria-label': 'Menu principal' },
          h('ul', { className: 'oic-nav__list' }, items.map(function (it, i) {
            var hasSub = it.children && it.children.length;
            var isOpen = open === i;
            return h('li', {
              key: i, className: cx('oic-nav__item', (it.active || isOpen) && 'is-active'),
              onMouseEnter: hasSub ? function () { setOpen(i); } : null,
              onMouseLeave: hasSub ? function () { setOpen(-1); } : null
            },
              hasSub
                ? h('button', { className: 'oic-nav__link nav', 'aria-expanded': isOpen, onClick: function () { setOpen(isOpen ? -1 : i); } }, it.label, h(Icon, { name: 'chevron-down', size: 16 }))
                : h('a', { className: 'oic-nav__link nav', href: it.href || '#', 'aria-current': it.active ? 'page' : undefined }, it.label),
              hasSub && isOpen ? h('ul', { className: 'oic-nav__sub' }, it.children.map(function (c, j) {
                return h('li', { key: j }, h('a', { href: c.href || '#', className: 'small', target: c.external ? '_blank' : undefined },
                  c.label, c.external ? h(Icon, { name: 'external-link', size: 14 }) : null));
              })) : null
            );
          })),
          props.lang ? h('div', { className: 'oic-nav__lang caption' },
            ['FR', 'EN'].map(function (l) { return h('a', { key: l, href: '#', 'aria-current': props.lang === l ? 'true' : undefined }, l); })) : null
        )
      )
    );
  }

  /* ---------- Hero ---------- */
  function Hero(props) {
    var slides = props.slides || 1, s = useState(props.current || 0);
    var controlled = typeof props.onSelect === 'function';
    var cur = controlled ? (props.current || 0) : s[0];
    var setCur = controlled ? props.onSelect : s[1];
    return h('section', { className: cx('oic-hero', props.className), style: props.image ? { backgroundImage: 'url(' + props.image + ')' } : null },
      !props.image && props.patternSrc ? h('img', { className: 'oic-hero__pattern', src: props.patternSrc, alt: '' }) : null,
      h('div', { className: 'oic-hero__content' },
        props.eyebrow ? h('p', { className: 'oic-hero__eyebrow eyebrow' }, h('span', null, props.eyebrow)) : null,
        h('h1', { className: 'oic-hero__title display' }, h('span', null, props.title)),
        props.subtitle ? h('p', { className: 'oic-hero__sub lead' }, h('span', null, props.subtitle)) : null,
        (props.actions || props.children) ? h('div', { className: 'oic-hero__actions' }, props.actions, props.children) : null
      ),
      slides > 1 ? h('div', { className: 'oic-hero__dots', role: 'tablist', 'aria-label': 'Diapositives' },
        Array.from({ length: slides }).map(function (_, i) {
          return h('button', { key: i, role: 'tab', 'aria-selected': cur === i, 'aria-label': 'Diapositive ' + (i + 1), className: cx('oic-hero__dot', cur === i && 'is-active'), onClick: function () { setCur(i); } });
        })) : null
    );
  }

  /* ---------- ServiceCard ---------- */
  function ServiceCard(props) {
    return h('article', { className: cx('oic-scard', props.className) },
      h('div', { className: 'oic-scard__sigle' }, props.sigle),
      h('div', { className: 'oic-scard__body' },
        h('h3', { className: 'oic-scard__title h4' }, props.title),
        props.description ? h('p', { className: 'oic-scard__desc small' }, props.description) : null,
        h('a', { className: 'oic-scard__link button', href: props.href || '#', target: props.external ? '_blank' : undefined, rel: props.external ? 'noopener' : undefined },
          props.linkLabel || 'En savoir plus', h(Icon, { name: props.external ? 'external-link' : 'arrow-right', size: 16 }))
      )
    );
  }

  /* ---------- NewsCard ---------- */
  function NewsCard(props) {
    return h('article', { className: cx('oic-news', props.layout === 'row' && 'oic-news--row', props.className) },
      h('div', { className: 'oic-news__media' },
        props.image ? h('img', { src: props.image, alt: props.imageAlt || '' }) : (props.placeholderSrc ? h('img', { className: 'oic-news__ph', src: props.placeholderSrc, alt: '' }) : null)),
      h('div', { className: 'oic-news__body' },
        h('p', { className: 'oic-news__meta caption' }, props.category ? h('span', { className: 'oic-news__cat' }, props.category) : null, props.date ? h('time', null, props.date) : null),
        h('h3', { className: 'oic-news__title h4' }, h('a', { href: props.href || '#' }, props.title)),
        props.excerpt ? h('p', { className: 'oic-news__ex small' }, props.excerpt) : null
      )
    );
  }

  /* ---------- StatTile ---------- */
  function StatTile(props) {
    return h('div', { className: cx('oic-stat', props.inverse && 'oic-stat--inverse', props.className) },
      h('p', { className: 'oic-stat__value stat' }, props.value, props.unit ? h('span', { className: 'oic-stat__unit' }, ' ' + props.unit) : null),
      h('p', { className: 'oic-stat__label small' }, props.label),
      props.trend ? h('p', { className: cx('oic-stat__trend caption', props.trendTone === 'down' && 'is-down') }, h(Icon, { name: 'trending-up', size: 14 }), props.trend) : null
    );
  }

  /* ---------- Timeline ---------- */
  function Timeline(props) {
    var items = props.items || [];
    return h('ol', { className: cx('oic-tl', props.className) }, items.map(function (it, i) {
      return h('li', { key: i, className: cx('oic-tl__item', it.highlight && 'is-hl') },
        h('span', { className: 'oic-tl__year stat' }, it.year),
        h('span', { className: 'oic-tl__dot', 'aria-hidden': true }),
        h('div', { className: 'oic-tl__text' }, h('p', { className: 'oic-tl__title h4' }, it.title), it.text ? h('p', { className: 'small' }, it.text) : null)
      );
    }));
  }

  /* ---------- CircleFrame ---------- */
  function CircleFrame(props) {
    var size = props.size || 280;
    return h('figure', { className: cx('oic-circle', props.className), style: { width: size, height: size } },
      h('span', { className: 'oic-circle__img', style: props.src ? { backgroundImage: 'url(' + props.src + ')' } : null, role: props.alt ? 'img' : undefined, 'aria-label': props.alt }),
      h('span', { className: 'oic-circle__arc oic-circle__arc--1', 'aria-hidden': true }),
      h('span', { className: 'oic-circle__arc oic-circle__arc--2', 'aria-hidden': true })
    );
  }

  /* ---------- Quote ---------- */
  function Quote(props) {
    return h('figure', { className: cx('oic-quote', props.className) },
      h('blockquote', { className: 'oic-quote__text' }, '“' + props.children + '”'),
      h('span', { className: 'oic-quote__rule', 'aria-hidden': true }),
      h('figcaption', { className: 'oic-quote__by small' }, h('span', null, props.author), props.role ? h('span', { className: 'oic-quote__role' }, props.role) : null)
    );
  }

  /* ---------- Notice ---------- */
  function Notice(props) {
    var tone = props.tone || 'info';
    return h('aside', { className: cx('oic-notice', 'oic-notice--' + tone, props.className), role: tone === 'danger' ? 'alert' : 'note' },
      h('span', { className: 'oic-notice__icon' }, h(Icon, { name: tone === 'info' ? 'info' : tone === 'succes' ? 'check' : 'alert', size: 22 })),
      h('div', { className: 'oic-notice__body small' }, props.title ? h('p', { className: 'oic-notice__title body-strong' }, props.title) : null, props.children)
    );
  }

  /* ---------- FormField ---------- */
  var fid = 0;
  function FormField(props) {
    var idState = useState(function () { fid += 1; return props.id || 'oic-f-' + fid; }), id = idState[0];
    var kind = props.as || 'input';
    var describedBy = props.error ? id + '-err' : props.hint ? id + '-hint' : undefined;
    var ctrlProps = Object.assign({}, omit(props, ['label', 'hint', 'error', 'as', 'options', 'required', 'className', 'id']), {
      id: id, className: 'oic-field__ctrl body', 'aria-invalid': props.error ? true : undefined, 'aria-describedby': describedBy, required: props.required
    });
    var ctrl = kind === 'select'
      ? h('select', ctrlProps, (props.options || []).map(function (o) { return h('option', { key: o, value: o }, o); }))
      : kind === 'textarea' ? h('textarea', Object.assign({ rows: 4 }, ctrlProps)) : h('input', Object.assign({ type: 'text' }, ctrlProps));
    return h('div', { className: cx('oic-field', props.error && 'has-error', props.className) },
      h('label', { htmlFor: id, className: 'oic-field__label small' }, props.label, props.required ? h('span', { className: 'oic-field__req', 'aria-hidden': true }, ' *') : null),
      ctrl,
      props.error ? h('p', { id: id + '-err', className: 'oic-field__err caption' }, h(Icon, { name: 'x', size: 14 }), props.error)
        : props.hint ? h('p', { id: id + '-hint', className: 'oic-field__hint caption' }, props.hint) : null
    );
  }

  /* ---------- Footer ---------- */
  function Footer(props) {
    var cols = props.columns || [];
    var c = props.contact || {};
    return h('footer', { className: cx('oic-footer', props.className) },
      h(FlagLine, { className: 'oic-footer__flag', width: '100%' }),
      h('div', { className: 'oic-footer__inner' },
        h('div', { className: 'oic-footer__brand' },
          props.logoSrc ? h('img', { src: props.logoSrc, alt: 'Office Ivoirien des Chargeurs' }) : null,
          h('address', { className: 'small' },
            c.address ? h('p', null, h(Icon, { name: 'map-pin', size: 16 }), h('span', null, c.address)) : null,
            c.phone ? h('p', null, h(Icon, { name: 'phone', size: 16 }), h('span', null, c.phone)) : null,
            c.email ? h('p', null, h(Icon, { name: 'mail', size: 16 }), h('a', { href: 'mailto:' + c.email }, c.email)) : null)
        ),
        cols.map(function (col, i) {
          return h('div', { key: i, className: 'oic-footer__col' },
            h('p', { className: 'oic-footer__head eyebrow' }, col.title),
            h('ul', null, (col.links || []).map(function (l, j) {
              var link = typeof l === 'string' ? { label: l } : l;
              return h('li', { key: j }, h('a', { href: link.href || '#', className: 'small' }, link.label));
            })));
        })
      ),
      h('div', { className: 'oic-footer__legal caption' },
        h('span', null, props.legal || '© Office Ivoirien des Chargeurs (OIC)'),
        h('span', null, 'www.oic.ci'))
    );
  }

  window.OIC = Object.assign(window.OIC || {}, {
    Button: Button, Badge: Badge, Icon: Icon, SectionTitle: SectionTitle, FlagLine: FlagLine, NavBar: NavBar, Hero: Hero,
    ServiceCard: ServiceCard, NewsCard: NewsCard, StatTile: StatTile, Timeline: Timeline, CircleFrame: CircleFrame,
    Quote: Quote, Notice: Notice, FormField: FormField, Footer: Footer
  });
})();
