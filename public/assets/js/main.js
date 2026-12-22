/* Main JS - Atelier Bâti */
(() => {
  const header = document.getElementById('site-header');
  const toggle = document.getElementById('nav-toggle');
  const nav = document.getElementById('main-nav');
  const body = document.body;

  // Header scroll
  const onScroll = () => {
    if (!header) return;
    header.classList.toggle('scrolled', window.scrollY > 10);
  };
  window.addEventListener('scroll', onScroll, { passive: true });
  onScroll();

  // Mobile nav
  if (toggle && nav) {
    toggle.addEventListener('click', () => {
      const open = toggle.classList.toggle('open');
      nav.classList.toggle('open', open);
      body.classList.toggle('nav-open', open);
      toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
    });
    nav.querySelectorAll('a.nav-link').forEach(a => {
      a.addEventListener('click', () => {
        toggle.classList.remove('open');
        nav.classList.remove('open');
        body.classList.remove('nav-open');
        toggle.setAttribute('aria-expanded', 'false');
      });
    });
  }

  // Dropdowns (services / lang)
  function setupDropdown(rootSelector, toggleSelector, openClass) {
    document.querySelectorAll(rootSelector).forEach(root => {
      const btn = root.querySelector(toggleSelector);
      if (!btn) return;
      btn.addEventListener('click', (e) => {
        e.preventDefault();
        const isOpen = root.classList.toggle(openClass);
        btn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
        // close others
        document.querySelectorAll(rootSelector).forEach(other => {
          if (other !== root) {
            other.classList.remove(openClass);
            const b = other.querySelector(toggleSelector);
            if (b) b.setAttribute('aria-expanded', 'false');
          }
        });
      });
    });
    document.addEventListener('click', (e) => {
      document.querySelectorAll(rootSelector).forEach(root => {
        if (!root.contains(e.target)) {
          root.classList.remove(openClass);
          const b = root.querySelector(toggleSelector);
          if (b) b.setAttribute('aria-expanded', 'false');
        }
      });
    });
  }
  setupDropdown('.nav-item-has-dropdown', '.nav-dropdown-toggle', 'open');
  setupDropdown('.lang-switcher', '.lang-toggle', 'open');

  // FAQ accordion
  document.querySelectorAll('.faq-item').forEach(item => {
    const btn = item.querySelector('.faq-question');
    const answer = item.querySelector('.faq-answer');
    if (!btn || !answer) return;
    btn.addEventListener('click', () => {
      const isOpen = item.classList.contains('open');
      // close others
      const list = item.closest('.faq-list');
      if (list) {
        list.querySelectorAll('.faq-item').forEach(other => {
          other.classList.remove('open');
          const b = other.querySelector('.faq-question');
          const a = other.querySelector('.faq-answer');
          if (b) b.setAttribute('aria-expanded', 'false');
          if (a) a.style.maxHeight = '0px';
        });
      }
      if (!isOpen) {
        item.classList.add('open');
        btn.setAttribute('aria-expanded', 'true');
        answer.style.maxHeight = answer.scrollHeight + 'px';
      }
    });
  });

  // Reveal on scroll
  const revealEls = document.querySelectorAll('.reveal');
  if ('IntersectionObserver' in window && revealEls.length) {
    const obs = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          entry.target.classList.add('is-visible');
          obs.unobserve(entry.target);
        }
      });
    }, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });
    revealEls.forEach(el => obs.observe(el));
  } else {
    revealEls.forEach(el => el.classList.add('is-visible'));
  }

  // Flash auto-hide
  setTimeout(() => {
    document.querySelectorAll('.flash').forEach(f => {
      f.style.transition = 'opacity 400ms ease';
      f.style.opacity = '0';
      setTimeout(() => f.remove(), 450);
    });
  }, 5000);

  // Chatbot
  initChatbot();
})();

function initChatbot() {
  const root = document.getElementById('chatbot');
  const toggle = document.getElementById('chatbot-toggle');
  const panel = document.getElementById('chatbot-panel');
  const messages = document.getElementById('chatbot-messages');
  const options = document.getElementById('chatbot-options');
  if (!root || !toggle || !panel || !messages || !options) return;
  const cfg = window.AB_CHATBOT || {};
  const locale = cfg.locale || 'fr';

  const t = {
    fr: {
      hello: "Bonjour 👋 Je suis l'assistant Atelier Bâti. Comment puis-je vous aider ?",
      services: "Voir les services",
      quote: "Demander un devis",
      faq: "Questions fréquentes",
      contact: "Parler à un conseiller",
      whichService: "Quel type de travaux souhaitez-vous réaliser ?",
      where: "Dans quelle ville/d?partement/r?gion se situe votre projet ? (réponse libre)",
      budget: "Souhaitez-vous obtenir une estimation indicative ou un devis précis ?",
      estimator: "Estimation indicative",
      precise: "Devis précis",
      redirectQuote: "Parfait. Je vous redirige vers le formulaire de devis pour que notre équipe vous réponde rapidement.",
      redirectServices: "Voici nos services. Vous pouvez choisir celui qui correspond à votre besoin.",
      faqIntro: "Voici quelques réponses utiles :",
      contactInfo: "Vous pouvez nous contacter via la page Contact ou sur WhatsApp. Pour un chiffrage, le formulaire de devis est le plus rapide.",
      back: "Retour au menu",
      whatsapp: "WhatsApp",
      typeCity: "Ex : Paris, Lyon, Marseille...",
      send: "OK",
      thanksCity: "Merci. Pour un projet à {city}, le mieux est de demander un devis afin d'obtenir une estimation adaptée.",
    },
    ar: {
      hello: "مرحباً 👋 أنا مساعد أتيلييه باتي. كيف يمكنني مساعدتكم؟",
      services: "عرض الخدمات",
      quote: "طلب عرض سعر",
      faq: "أسئلة شائعة",
      contact: "التحدث مع مستشار",
      whichService: "ما نوع الأشغال التي ترغبون في إنجازها؟",
      where: "في أي مدينة/ولاية يقع مشروعكم؟ (إجابة حرة)",
      budget: "هل ترغبون في تقدير إرشادي أو عرض سعر دقيق؟",
      estimator: "تقدير إرشادي",
      precise: "عرض سعر دقيق",
      redirectQuote: "ممتاز. سأوجهكم إلى استمارة طلب عرض السعر ليجيبكم فريقنا بسرعة.",
      redirectServices: "هذه خدماتنا. يمكنكم اختيار ما يناسب حاجتكم.",
      faqIntro: "إليك بعض الإجابات المفيدة:",
      contactInfo: "يمكنكم التواصل معنا عبر صفحة الاتصال أو واتساب. وللحصول على تسعير، استمارة عرض السعر هي الأسرع.",
      back: "العودة للقائمة",
      whatsapp: "واتساب",
      typeCity: "مثال: تونس، سوسة، صفاقس...",
      send: "حسناً",
      thanksCity: "شكراً. لمشروع في {city}، الأفضل طلب عرض سعر للحصول على تقدير ملائم.",
    },
    en: {
      hello: "Hello 👋 I'm the Atelier Bâti assistant. How can I help you?",
      services: "View services",
      quote: "Request a quote",
      faq: "Frequently asked questions",
      contact: "Talk to an advisor",
      whichService: "What type of work would you like to carry out?",
      where: "Which city/region is your project in? (free text)",
      budget: "Would you like an indicative estimate or a precise quote?",
      estimator: "Indicative estimate",
      precise: "Precise quote",
      redirectQuote: "Perfect. I'll take you to the quote form so our team can respond quickly.",
      redirectServices: "Here are our services. You can pick the one that fits your need.",
      faqIntro: "Here are a few helpful answers:",
      contactInfo: "You can reach us via the Contact page or WhatsApp. For pricing, the quote form is the fastest option.",
      back: "Back to menu",
      whatsapp: "WhatsApp",
      typeCity: "e.g. Paris, Lyon, Marseille...",
      send: "OK",
      thanksCity: "Thanks. For a project in {city}, the best next step is to request a quote for a tailored estimate.",
    }
  }[locale] || t.fr;

  let data = { services: [], faqs: [] };

  function addMsg(text, who='bot') {
    const el = document.createElement('div');
    el.className = 'chat-msg chat-msg-' + who;
    el.textContent = text;
    messages.appendChild(el);
    messages.scrollTop = messages.scrollHeight;
  }
  function addHtml(html, who='bot') {
    const el = document.createElement('div');
    el.className = 'chat-msg chat-msg-' + who;
    el.innerHTML = html;
    messages.appendChild(el);
    messages.scrollTop = messages.scrollHeight;
  }
  function setOptions(btns) {
    options.innerHTML = '';
    btns.forEach(b => {
      const btn = document.createElement('button');
      btn.type = 'button';
      btn.className = 'chat-option';
      btn.textContent = b.label;
      btn.addEventListener('click', b.onClick);
      options.appendChild(btn);
    });
  }
  function clearOptions() { options.innerHTML = ''; }

  function showMenu() {
    addMsg(t.hello);
    setOptions([
      { label: t.services, onClick: showServices },
      { label: t.quote, onClick: showQuoteFlow },
      { label: t.faq, onClick: showFaq },
      { label: t.contact, onClick: showContact },
    ]);
  }

  function showServices() {
    addMsg(t.services, 'user');
    addMsg(t.whichService);
    const btns = (data.services || []).slice(0,6).map(s => ({
      label: s.title,
      onClick: () => { addMsg(s.title, 'user'); addMsg((s.excerpt || '') + ' '); setOptions([
        {label: t.precise, onClick: () => { addMsg(t.precise,'user'); addMsg(t.redirectQuote); clearOptions(); setTimeout(()=>{ window.location.href = cfg.quoteUrl; }, 900); }},
        {label: t.back, onClick: () => { addMsg(t.back,'user'); resetMenu(); }}
      ]); }
    }));
    btns.push({label: t.back, onClick: () => { addMsg(t.back,'user'); resetMenu(); }});
    setOptions(btns);
    if (!data.services.length) {
      addMsg(t.redirectServices);
      clearOptions();
      setTimeout(()=>{ window.location.href = cfg.servicesUrl; }, 700);
    }
  }

  function showQuoteFlow() {
    addMsg(t.quote, 'user');
    addMsg(t.where);
    clearOptions();
    const wrap = document.createElement('div');
    wrap.className = 'chat-input-wrap';
    const input = document.createElement('input');
    input.type = 'text';
    input.className = 'chat-input';
    input.placeholder = t.typeCity;
    const send = document.createElement('button');
    send.type = 'button';
    send.className = 'chat-send';
    send.textContent = t.send;
    const submit = () => {
      const val = (input.value || '').trim();
      if (!val) return;
      addMsg(val, 'user');
      wrap.remove();
      addMsg(t.thanksCity.replace('{city}', val));
      setOptions([
        {label: t.precise, onClick: () => { addMsg(t.precise,'user'); addMsg(t.redirectQuote); clearOptions(); setTimeout(()=>{ window.location.href = cfg.quoteUrl; }, 900); }},
        {label: t.back, onClick: () => { addMsg(t.back,'user'); resetMenu(); }}
      ]);
    };
    send.addEventListener('click', submit);
    input.addEventListener('keydown', (e) => { if (e.key === 'Enter') { e.preventDefault(); submit(); } });
    wrap.appendChild(input); wrap.appendChild(send);
    options.appendChild(wrap);
    input.focus();
  }

  function showFaq() {
    addMsg(t.faq, 'user');
    addMsg(t.faqIntro);
    const list = (data.faqs || []).slice(0, 3);
    list.forEach(f => addHtml('<strong>' + escapeHtml(f.q) + '</strong><br><span>' + escapeHtml(f.a) + '</span>'));
    const btns = [{label: t.quote, onClick: showQuoteFlow}, {label: t.back, onClick: () => { addMsg(t.back,'user'); resetMenu(); }}];
    setOptions(btns);
  }

  function showContact() {
    addMsg(t.contact, 'user');
    addMsg(t.contactInfo);
    const btns = [{label: t.quote, onClick: showQuoteFlow}];
    if (cfg.whatsappUrl) btns.push({label: t.whatsapp, onClick: () => { window.open(cfg.whatsappUrl, '_blank', 'noopener'); }});
    btns.push({label: t.back, onClick: () => { addMsg(t.back,'user'); resetMenu(); }});
    setOptions(btns);
  }

  function resetMenu() {
    setOptions([
      { label: t.services, onClick: showServices },
      { label: t.quote, onClick: showQuoteFlow },
      { label: t.faq, onClick: showFaq },
      { label: t.contact, onClick: showContact },
    ]);
  }

  function escapeHtml(s) { return (s||'').replace(/[&<>"']/g, m => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[m])); }

  toggle.addEventListener('click', () => {
    const open = root.classList.toggle('open');
    toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
    if (open && !root.dataset.loaded) {
      root.dataset.loaded = '1';
      // fetch data
      fetch((window.location.pathname.split('/').slice(0,2).join('/') || '/' + locale) + '/api/chatbot-data')
        .then(r => r.ok ? r.json() : null)
        .then(j => { if (j) data = j; showMenu(); })
        .catch(() => { showMenu(); });
    }
  });
}
