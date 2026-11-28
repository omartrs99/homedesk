/* HomeDesk — landing lp-convert-c + pages annexes (histoire, contact, politique, retours). Vanilla JS, sans dépendance.
   Le contenu reste visible sans JS ; ce script ajoute : variantes de titre (?h=), vidéos, 3D (PC),
   avant/après, CTA collant, formulaire COD (maquette : aucun envoi tant que CONFIG.orderEndpoint est null). */
(function () {
  'use strict';

  /* ---------- CONFIG — données officielles (regles-product-page.md §5) ---------- */
  var CONFIG = {
    currency: 'DT',
    prices: {                                  // [prix, prix barré] — barré uniquement sur la version avec sac
      medium: { bag: [199, 219], essential: [169, null] },
      large:  { bag: [209, 229], essential: [179, null] }
    },
    maxQty: 5,
    defaultProfile: 'Télétravailleur salarié',
    whatsapp: '',                              // ex. '21622123456' → affiche le bouton WhatsApp ; vide = masqué
    orderEndpoint: null                        // MAQUETTE : null = aucun envoi réel
  };

  /* Titres à tester (?h=1…6) — même angle : changer de position assis ↔ debout, en français simple */
  var HEADLINES = {
    1: ['Assis ou debout ? <span class="hand">Vous choisissez,</span> quand vous voulez.', 'Posez HomeDesk sur votre bureau, mettez votre PC dessus. Vous passez d\'assis à debout en 5 secondes.'],
    2: ['Travaillez assis. Puis debout. <span class="hand">Sur le même bureau.</span>', 'Pas besoin d\'acheter un nouveau bureau. HomeDesk se pose dessus et se monte sans outil.'],
    3: ['Fatigué d\'être assis toute la journée ? <span class="hand">Passez debout</span> en 5 secondes.', 'HomeDesk monte votre PC à la bonne hauteur, sur votre bureau actuel. Sans outil, sans moteur.'],
    4: ['Votre bureau devient assis-debout. <span class="hand">En 5 secondes.</span>', 'Un support simple qui se pose sur votre bureau. Sans outil, sans moteur, sans travaux.'],
    5: ['Assis le matin, <span class="hand">debout l\'après-midi.</span>', 'Avec HomeDesk, vous changez de position quand vous êtes fatigué, sans changer de bureau.'],
    6: ['Essayez le travail debout 3 jours chez vous. <span class="hand">Sans risque.</span>', 'HomeDesk se pose sur votre bureau. Vous payez à la livraison, et s\'il ne vous plaît pas, vous êtes remboursé.']
  };

  var reduced = matchMedia('(prefers-reduced-motion: reduce)').matches;
  function $(s, r) { return (r || document).querySelector(s); }
  function $$(s, r) { return Array.prototype.slice.call((r || document).querySelectorAll(s)); }
  function money(n) { return n.toLocaleString('fr-FR') + ' ' + CONFIG.currency; }
  function track(ev, data) { if (window.HD_WP) return; /* WordPress : le Pixel est géré par le thème (hd-pixel-events.js) */ try { if (window.fbq) window.fbq('track', ev, data || {}); } catch (e) {} }
  function onView(el, cb, opts) {
    if (!el) return;
    if (!('IntersectionObserver' in window)) { cb(true); return; }
    new IntersectionObserver(function (es) { es.forEach(function (e) { cb(e.isIntersecting); }); }, opts || { threshold: .25 }).observe(el);
  }

  var page = document.body.dataset.page || '';
  var hMatch = /[?&]h=(\d)/.exec(location.search), variant = hMatch && HEADLINES[hMatch[1]] ? hMatch[1] : '';
  if (variant) { $('#hdH1').innerHTML = HEADLINES[variant][0]; $('#hdSub').textContent = HEADLINES[variant][1]; }

  $('#yr').textContent = new Date().getFullYear();
  track('ViewContent', { content_name: 'HomeDesk', currency: 'TND', value: 169 });
  if (CONFIG.whatsapp) { var wa = $('#wa'); wa.hidden = false; wa.href = 'https://wa.me/' + CONFIG.whatsapp + '?text=' + encodeURIComponent('Bonjour, j\'ai une question sur HomeDesk.'); }

  /* Dernier CTA cliqué → joint à la commande (mesure des emplacements qui convertissent) */
  var lastCta = 'direct';
  document.addEventListener('click', function (e) { var a = e.target.closest('[data-cta]'); if (a) lastCta = a.dataset.cta; });

  /* ---------- Apparition au scroll ---------- */
  if ('IntersectionObserver' in window && !reduced) {
    var io = new IntersectionObserver(function (es) { es.forEach(function (e) { if (e.isIntersecting) { e.target.classList.add('in'); io.unobserve(e.target); } }); }, { rootMargin: '0px 0px -40px 0px' });
    $$('.rv').forEach(function (el, i) { el.style.transitionDelay = (i % 4) * 70 + 'ms'; io.observe(el); });
  } else $$('.rv').forEach(function (el) { el.classList.add('in'); });

  /* ---------- Vidéo hero : boucle muette → vidéo complète avec le son ---------- */
  (function () {
    var box = $('#heroVid'); if (!box) return;
    var v = $('video', box), btn = $('.hero__play', box);
    if (reduced) { v.removeAttribute('autoplay'); v.pause(); }
    onView(box, function (vis) { if (box.classList.contains('is-full')) { if (!vis) v.pause(); return; } if (vis && !reduced) v.play().catch(function () {}); else v.pause(); });
    btn.addEventListener('click', function () {
      box.classList.add('is-full');
      v.loop = false; v.muted = false; v.controls = true;
      v.src = btn.dataset.full; v.poster = '';
      v.play().catch(function () {});
      track('ViewContent', { content_name: 'video-farah' });
    });
  })();

  /* Header pilule (PC, version C) : se cache quand on descend, revient quand on remonte */
  (function () {
    var hd = $('.hd--pill'); if (!hd) return;
    var last = 0;
    addEventListener('scroll', function () {
      var y = scrollY;
      hd.classList.toggle('is-hidden', y > 300 && y > last + 2);
      if (y < last - 2 || y < 300) hd.classList.remove('is-hidden');
      last = y;
    }, { passive: true });
  })();

  /* Une seule vidéo avec le son à la fois */
  $$('video').forEach(function (v) { v.addEventListener('play', function () { if (v.muted) return; $$('video').forEach(function (o) { if (o !== v && !o.muted) o.pause(); }); }); });

  /* ---------- Assis / Debout : 3D sur PC (iframe différée), boucle vidéo sur mobile ---------- */
  (function () {
    var media = $('#modesMedia'); if (!media) return;
    var v = $('video', media), tog = $('.toggle'), desc = $('[data-mode-desc]'), frame = null, mode = 'debout';
    var DESC = {
      assis: 'Une seule étagère : le PC monte à hauteur des yeux, le clavier reste sur le bureau.',
      debout: 'Deux étagères : le PC en haut, le clavier et la souris juste en dessous.'
    };
    var conn = navigator.connection, light = conn && (conn.saveData || /(^|-)2g/.test(conn.effectiveType || ''));
    function webgl() { try { var c = document.createElement('canvas'); return !!(c.getContext('webgl2') || c.getContext('webgl')); } catch (e) { return false; } }
    var want3d = matchMedia('(min-width: 900px)').matches && !light && webgl();

    function set(next) {
      if (next === mode) return;
      mode = next; tog.dataset.active = mode;
      $$('button', tog).forEach(function (b) { b.setAttribute('aria-checked', String(b.dataset.mode === mode)); });
      desc.textContent = DESC[mode];
      if (frame) frame.contentWindow.postMessage({ hdMode: mode }, '*');
    }
    tog.addEventListener('click', function (e) { var b = e.target.closest('[data-mode]'); if (b) { tog.classList.add('is-used'); set(b.dataset.mode); } });
    tog.addEventListener('keydown', function (e) { if (e.key === 'ArrowLeft' || e.key === 'ArrowRight') { set(mode === 'assis' ? 'debout' : 'assis'); $('[data-mode="' + mode + '"]', tog).focus(); } });

    addEventListener('message', function (e) {
      if (!frame || e.source !== frame.contentWindow || !e.data) return;
      if (e.data.hdReady) { media.classList.add('is-3d'); v.pause(); if (mode !== 'debout') frame.contentWindow.postMessage({ hdMode: mode }, '*'); }
      if (e.data.hdFail) { frame.remove(); frame = null; want3d = false; v.play().catch(function () {}); }
    });

    onView(media, function (vis) {
      if (vis && want3d && !frame) {
        frame = document.createElement('iframe');
        frame.src = media.dataset['3d']; frame.title = 'HomeDesk en 3D : position assise ou debout'; frame.loading = 'eager';
        media.appendChild(frame);
      }
      if (media.classList.contains('is-3d')) return;
      if (vis && !reduced) { v.preload = 'auto'; v.play().catch(function () {}); } else v.pause();
    }, { rootMargin: '200px 0px', threshold: 0 });
  })();

  /* ---------- Avant / après ---------- */
  (function () {
    var b = $('#bab'); if (!b) return;
    var r = $('input', b), shown = false;
    function set(x) { b.style.setProperty('--x', x + '%'); }
    r.addEventListener('input', function () { set(r.value); });
    onView(b, function (vis) {
      if (!vis || shown || reduced) return; shown = true;
      var t0 = performance.now();
      (function s(n) { var k = Math.min(1, (n - t0) / 1600), x = 50 + Math.sin(k * Math.PI * 2) * 20 * (1 - k); set(x); r.value = x; if (k < 1) requestAnimationFrame(s); })(t0);
    }, { threshold: .5 });
  })();

  /* ---------- CTA collant : après le hero, masqué quand le formulaire est visible ---------- */
  (function () {
    var buy = $('#buy'), heroOut = false, ordIn = false;
    if (!buy) return;
    function upd() { var on = heroOut && !ordIn; buy.classList.toggle('is-on', on); buy.setAttribute('aria-hidden', String(!on)); $('a', buy).tabIndex = on ? 0 : -1; }
    onView($('.hero'), function (vis) { heroOut = !vis; upd(); }, { threshold: 0 });
    onView($('#commander'), function (vis) { ordIn = vis; upd(); }, { threshold: 0 });
  })();

  /* ---------- Formulaire COD ---------- */
  (function () {
    var form = $('#codForm'), cod = $('#cod'), qtyEl = $('#qty'), qty = 1, started = false;
    if (!form) return;                         // pages annexes : pas de formulaire de commande
    form.elements.profil.value = CONFIG.defaultProfile;
    function val(n) { return $('input[name=' + n + ']:checked', form).value; }
    function calc() {
      var size = val('size'), bag = val('bag') === '1', p = CONFIG.prices[size][bag ? 'bag' : 'essential'];
      return { size: size, bag: bag, unit: p[0], was: p[1], total: p[0] * qty, label: 'HomeDesk ' + (size === 'large' ? 'Large' : 'Medium') + (bag ? ' avec sac' : ' Essentiel') };
    }
    function summary(c) {
      return '<div><span>' + c.label + ' × ' + qty + '</span><span>' + money(c.total) + '</span></div>' +
        (c.was ? '<div class="free"><span>Vous économisez</span><span>−' + money((c.was - c.unit) * qty) + '</span></div>' : '') +
        '<div class="free"><span>Livraison (72h)</span><span>Gratuite</span></div>' +
        '<div class="tot"><span>À payer à la livraison</span><b>' + money(c.total) + '</b></div>';
    }
    function render() {
      var c = calc(), pr = CONFIG.prices[c.size];
      $('[data-p=bag1]').textContent = money(pr.bag[0]); $('[data-w=bag1]').textContent = money(pr.bag[1]); $('[data-p=bag0]').textContent = money(pr.essential[0]);
      $('#sum').innerHTML = summary(c);
      $('#codBtn').textContent = 'Confirmer ma commande — ' + money(c.total);
      /* pile de valeur synchronisée avec le choix */
      $('[data-size-name]').textContent = c.size === 'large' ? 'Large' : 'Medium';
      $$('[data-bag-only]').forEach(function (li) { li.hidden = !c.bag; });
      $('#stackSub').textContent = c.bag ? 'Version avec sac · la plus choisie' : 'Version Essentiel · le support seul';
    }
    $$('input[name=size], input[name=bag]', form).forEach(function (r) { r.addEventListener('change', render); });
    $$('[data-q]', form).forEach(function (b) { b.addEventListener('click', function () { qty = Math.max(1, Math.min(CONFIG.maxQty, qty + +b.dataset.q)); qtyEl.textContent = qty; render(); }); });
    /* InitiateCheckout au premier focus d'un champ */
    form.addEventListener('focusin', function (e) { if (!started && e.target.matches('input:not([type=radio]), select')) { started = true; var c = calc(); track('InitiateCheckout', { currency: 'TND', value: c.total, num_items: qty }); } });

    var phone = form.elements.phone;
    phone.addEventListener('input', function () { var d = phone.value.replace(/\D/g, '').slice(0, 8); phone.value = d.replace(/^(\d{2})(\d{0,3})(\d{0,3}).*/, function (_, a, b, c) { return [a, b, c].filter(Boolean).join(' '); }); });
    var rules = {
      name: function (v) { return v.trim().length >= 3 && /\s/.test(v.trim()); },
      phone: function (v) { return /^[2-9]\d{7}$/.test(v.replace(/\D/g, '')); },
      gov: function (v) { return !!v; },
      city: function (v) { return v.trim().length >= 2; },
      address: function (v) { return v.trim().length >= 4; },
      email: function (v) { return !v.trim() || /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(v.trim()); }
    };
    function check(el, show) {
      var ok = rules[el.name](el.value), f = el.closest('.fld');
      f.classList.toggle('ok', ok && !!el.value && el.tagName !== 'SELECT');
      if (show || f.classList.contains('bad')) f.classList.toggle('bad', !ok);
      el.setAttribute('aria-invalid', String(!ok));
      return ok;
    }
    Object.keys(rules).forEach(function (n) {
      var el = form.elements[n];
      el.addEventListener('blur', function () { if (el.value) check(el, true); });
      el.addEventListener('input', function () { check(el, false); });
      el.addEventListener('change', function () { check(el, false); });
    });

    form.addEventListener('submit', function (e) {
      e.preventDefault();
      var bad = Object.keys(rules).filter(function (n) { return !check(form.elements[n], true); });
      if (bad.length) {
        var first = form.elements[bad[0]];
        if (bad[0] === 'email') first.closest('details').open = true;
        first.focus({ preventScroll: true });
        first.closest('.fld').scrollIntoView({ block: 'center', behavior: reduced ? 'auto' : 'smooth' });
        cod.classList.remove('shake'); void cod.offsetWidth; cod.classList.add('shake');
        return;
      }
      var c = calc(), btn = $('#codBtn'), order = {
        size: c.size, version: c.bag ? 'avec-sac' : 'essentiel', qty: qty, unitPrice: c.unit, total: c.total,
        name: form.elements.name.value.trim(), phone: '+216' + form.elements.phone.value.replace(/\D/g, ''), gov: form.elements.gov.value,
        city: form.elements.city.value.trim(), address: form.elements.address.value.trim(), email: form.elements.email.value.trim(), profil: form.elements.profil.value,
        source: 'lp-convert-' + page, headline: variant || 'defaut', cta: lastCta, utm: location.search
      };
      btn.classList.add('load'); btn.textContent = 'Envoi en cours…';
      var send = CONFIG.orderEndpoint
        ? fetch(CONFIG.orderEndpoint, { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify(order) }).then(function (r) { if (!r.ok) throw 0; return r.json().catch(function () { return {}; }); })
        : new Promise(function (ok) { setTimeout(function () { ok({}); }, 900); }); /* MAQUETTE */
      send.then(function (res) {
        track('Lead', { currency: 'TND', value: c.total, content_name: c.label });
        $('#doneRef').textContent = 'N° ' + (res.order_id || ('HD-' + String(Date.now()).slice(-6)));
        $('#doneMsg').textContent = 'Merci ' + order.name.split(' ')[0] + ' ! On vous appelle au ' + order.phone.replace('+216', '+216 ') + ' pour confirmer la livraison à ' + order.city + '. Vous payez à la réception, et vous avez 3 jours pour l\'essayer.';
        $('#doneSum').innerHTML = summary(c);
        cod.classList.add('is-done');
        cod.scrollIntoView({ block: 'center', behavior: reduced ? 'auto' : 'smooth' });
        if (window.console) console.info('[HomeDesk] commande (maquette, non envoyée) :', order);
      }).catch(function () { alert('Une erreur est survenue. Merci de réessayer.'); }).then(function () { btn.classList.remove('load'); render(); });
    });
    $('#again').addEventListener('click', function () {
      form.reset(); form.elements.profil.value = CONFIG.defaultProfile; qty = 1; qtyEl.textContent = 1;
      $$('.fld', form).forEach(function (f) { f.classList.remove('ok', 'bad'); });
      cod.classList.remove('is-done'); render();
    });
    render();
  })();
})();
