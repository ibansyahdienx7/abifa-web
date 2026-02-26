(function () {
    "use strict";

    /* ========== Main.js - Core UI ========== */
    function toggleScrolled() {
        var selectBody = document.querySelector('body');
        var selectHeader = document.querySelector('#header');
        if (!selectHeader) return;
        if (!selectHeader.classList.contains('scroll-up-sticky') && !selectHeader.classList.contains('sticky-top') && !selectHeader.classList.contains('fixed-top')) return;
        var y = window.scrollY;
        selectBody.classList.toggle('scrolled', y > 20);
        selectBody.classList.toggle('scrolled-hero-1', y > 40);
        selectBody.classList.toggle('scrolled-hero-2', y > 100);
        selectBody.classList.toggle('scrolled-hero-3', y > 180);
        selectBody.classList.toggle('scrolled-hero-4', y > 280);
    }
    document.addEventListener('scroll', toggleScrolled, { passive: true });
    window.addEventListener('load', toggleScrolled);

    document.addEventListener('click', function (e) {
        var openChat = e.target.closest('.abifa-open-chat');
        if (openChat) {
            e.preventDefault();
            var toggle = document.getElementById('abifa-chat-toggle');
            var panel = document.getElementById('abifa-chat-panel');
            if (toggle && panel && panel.hidden) {
                panel.hidden = false;
                var input = document.getElementById('abifa-chat-input');
                if (input) setTimeout(function () { input.focus(); }, 100);
            }
        }
    });

    var mobileNavToggleBtn = document.querySelector('.mobile-nav-toggle');
    function mobileNavToogle() {
        document.querySelector('body').classList.toggle('mobile-nav-active');
        if (mobileNavToggleBtn) {
            mobileNavToggleBtn.classList.toggle('bi-list');
            mobileNavToggleBtn.classList.toggle('bi-x');
        }
    }
    if (mobileNavToggleBtn) {
        mobileNavToggleBtn.addEventListener('click', mobileNavToogle);
    }

    document.querySelectorAll('#navmenu a').forEach(function (navmenu) {
        navmenu.addEventListener('click', function () {
            if (document.querySelector('.mobile-nav-active')) mobileNavToogle();
        });
    });

    document.querySelectorAll('.navmenu .toggle-dropdown').forEach(function (navmenu) {
        navmenu.addEventListener('click', function (e) {
            e.preventDefault();
            this.parentNode.classList.toggle('active');
            var next = this.parentNode.nextElementSibling;
            if (next) next.classList.toggle('dropdown-active');
            e.stopImmediatePropagation();
        });
    });

    var scrollTop = document.querySelector('.scroll-top');
    function toggleScrollTop() {
        if (scrollTop) scrollTop.classList.toggle('active', window.scrollY > 100);
    }
    if (scrollTop) {
        scrollTop.addEventListener('click', function (e) {
            e.preventDefault();
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
    }
    window.addEventListener('load', toggleScrollTop);
    document.addEventListener('scroll', toggleScrollTop);

    function aosInit() {
        if (typeof AOS !== 'undefined') {
            AOS.init({ duration: 600, easing: 'ease-in-out', once: true, mirror: false });
        }
    }
    window.addEventListener('load', aosInit);

    if (typeof GLightbox !== 'undefined') {
        GLightbox({ selector: '.glightbox' });
    }
    if (typeof PureCounter !== 'undefined') new PureCounter();

    var selectTyped = document.querySelector('.typed');
    if (selectTyped && typeof Typed !== 'undefined') {
        var typed_strings = selectTyped.getAttribute('data-typed-items');
        if (typed_strings) {
            typed_strings = typed_strings.split(',');
            new Typed('.typed', { strings: typed_strings, loop: true, typeSpeed: 100, backSpeed: 50, backDelay: 2000 });
        }
    }

    function initSwiper() {
        if (typeof Swiper === 'undefined') return;
        document.querySelectorAll(".init-swiper").forEach(function (swiperElement) {
            var configEl = swiperElement.querySelector(".swiper-config");
            if (!configEl) return;
            var config = JSON.parse(configEl.innerHTML.trim());
            var navScope = swiperElement.closest("[data-swiper-nav-outside]") || swiperElement;
            var nextBtn = navScope.querySelector(".swiper-button-next");
            var prevBtn = navScope.querySelector(".swiper-button-prev");
            if (nextBtn && prevBtn) config.navigation = { nextEl: nextBtn, prevEl: prevBtn };
            if (swiperElement.classList.contains("swiper-tab") && typeof initSwiperWithCustomPagination === 'function') {
                initSwiperWithCustomPagination(swiperElement, config);
            } else {
                new Swiper(swiperElement, config);
            }
        });
    }
    window.addEventListener("load", initSwiper);

    document.querySelectorAll('.faq-item h3, .faq-item .faq-toggle, .faq-item .faq-header').forEach(function (faqItem) {
        faqItem.addEventListener('click', function () { faqItem.parentNode.classList.toggle('faq-active'); });
    });

    window.addEventListener('load', function () {
        if (window.location.hash && document.querySelector(window.location.hash)) {
            setTimeout(function () {
                var section = document.querySelector(window.location.hash);
                var scrollMarginTop = parseInt(getComputedStyle(section).scrollMarginTop, 10) || 0;
                window.scrollTo({ top: section.offsetTop - scrollMarginTop, behavior: 'smooth' });
            }, 100);
        }
    });

    var navmenulinks = document.querySelectorAll('.navmenu a');
    function navmenuScrollspy() {
        navmenulinks.forEach(function (navmenulink) {
            if (!navmenulink.hash) return;
            var section = document.querySelector(navmenulink.hash);
            if (!section) return;
            var position = window.scrollY + 100;
            if (position >= section.offsetTop && position <= section.offsetTop + section.offsetHeight) {
                document.querySelectorAll('.navmenu a.active').forEach(function (l) { l.classList.remove('active'); });
                navmenulink.classList.add('active');
            } else navmenulink.classList.remove('active');
        });
    }
    window.addEventListener('load', navmenuScrollspy);
    document.addEventListener('scroll', navmenuScrollspy);

    /* ========== Cookie Consent ========== */
    (function () {
        var COOKIE_CONSENT_KEY = 'cookie_consent';
        var banner = document.getElementById('cookie-consent-banner');
        if (!banner) return;
        function hideBanner() {
            banner.classList.remove('cookie-consent-visible');
            banner.classList.add('cookie-consent-hidden');
        }
        function setConsent(value) { try { localStorage.setItem(COOKIE_CONSENT_KEY, value); } catch (e) { } }
        function showBanner() {
            banner.setAttribute('aria-hidden', 'false');
            banner.classList.remove('cookie-consent-hidden');
            requestAnimationFrame(function () { banner.classList.add('cookie-consent-visible'); });
        }
        function init() {
            var consent = localStorage.getItem(COOKIE_CONSENT_KEY);
            if (consent === 'accepted' || consent === 'declined') { hideBanner(); return; }
            showBanner();
        }
        var acceptBtn = document.getElementById('cookie-consent-accept');
        var declineBtn = document.getElementById('cookie-consent-decline');
        if (acceptBtn) acceptBtn.addEventListener('click', function () { setConsent('accepted'); hideBanner(); });
        if (declineBtn) declineBtn.addEventListener('click', function () { setConsent('declined'); hideBanner(); });
        if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', init);
        else init();
    })();

    /* ========== Contact Form - CKEditor + Validation ========== */
    document.addEventListener('DOMContentLoaded', function () {
        var contactForm = document.querySelector('#contact form.php-email-form');
        var contactMsg = document.getElementById('contact-message');
        var contactEditor = null;
        if (contactMsg && typeof ClassicEditor !== 'undefined') {
            ClassicEditor.create(contactMsg, {
                toolbar: ['bold', 'italic', 'underline', '|', 'bulletedList', 'numberedList', '|', 'link', 'blockQuote', '|', 'undo', 'redo'],
                placeholder: contactMsg.getAttribute('placeholder') || ''
            }).then(function (editor) {
                contactEditor = editor;
                contactMsg.removeAttribute('required');
            }).catch(function (err) { console.error(err); });
        }
        if (contactForm) {
            contactForm.addEventListener('submit', function (e) {
                var errEl = contactForm.querySelector('.error-message');
                var sentEl = contactForm.querySelector('.sent-message');
                function showErr(msg) {
                    e.preventDefault();
                    e.stopImmediatePropagation();
                    if (errEl) { errEl.textContent = msg || 'Please fill all required fields.'; errEl.classList.add('d-block'); }
                    if (sentEl) sentEl.classList.remove('d-block');
                    return false;
                }
                var name = (contactForm.querySelector('[name="name"]') || {}).value;
                var email = (contactForm.querySelector('[name="email"]') || {}).value;
                var subject = (contactForm.querySelector('[name="subject"]') || {}).value;
                if (!name || !email || !subject) return showErr(contactForm.getAttribute('data-msg-required'));
                if (contactEditor) {
                    contactEditor.updateSourceElement();
                    var html = contactEditor.getData();
                    var textOnly = (html || '').replace(/<[^>]*>/g, '').trim();
                    if (!textOnly) return showErr(contactForm.getAttribute('data-msg-required'));
                } else {
                    var msgEl = contactForm.querySelector('[name="message"]');
                    if (msgEl && !(msgEl.value || '').trim()) return showErr(contactForm.getAttribute('data-msg-required'));
                }
            }, true);
            contactForm.addEventListener('reset', function () { if (contactEditor) contactEditor.setData(''); });
        }

        /* ========== Feedback Form - CKEditor + File Upload ========== */
        var feedbackForm = document.querySelector('#feedback form.php-email-form');
        var feedbackDesc = document.getElementById('feedback-description');
        var fileInput = document.getElementById('feedback-attachments');
        var filePreviewGrid = document.getElementById('file-preview-grid');
        var fileUploadZone = document.getElementById('file-upload-zone');
        var feedbackEditor = null;
        if (feedbackDesc && typeof ClassicEditor !== 'undefined') {
            ClassicEditor.create(feedbackDesc, {
                toolbar: ['bold', 'italic', 'underline', '|', 'bulletedList', 'numberedList', '|', 'link', 'blockQuote', '|', 'undo', 'redo'],
                placeholder: feedbackDesc.getAttribute('placeholder') || ''
            }).then(function (editor) {
                feedbackEditor = editor;
                feedbackDesc.removeAttribute('required');
            }).catch(function (err) { console.error(err); });
        }
        if (feedbackForm) {
            feedbackForm.addEventListener('submit', function (e) {
                var errEl = feedbackForm.querySelector('.error-message');
                var sentEl = feedbackForm.querySelector('.sent-message');
                function showErr(msg) {
                    e.preventDefault();
                    e.stopImmediatePropagation();
                    if (errEl) { errEl.textContent = msg || 'Please fill all required fields.'; errEl.classList.add('d-block'); }
                    if (sentEl) sentEl.classList.remove('d-block');
                    return false;
                }
                var name = (feedbackForm.querySelector('[name="name"]') || {}).value;
                var email = (feedbackForm.querySelector('[name="email"]') || {}).value;
                var subject = (feedbackForm.querySelector('[name="subject"]') || {}).value;
                var priority = (feedbackForm.querySelector('[name="priority"]') || {}).value;
                if (!name || !email || !subject || !priority) return showErr(feedbackForm.getAttribute('data-msg-required'));
                if (feedbackEditor) {
                    feedbackEditor.updateSourceElement();
                    var html = feedbackEditor.getData();
                    var textOnly = (html || '').replace(/<[^>]*>/g, '').trim();
                    if (!textOnly) return showErr(feedbackForm.getAttribute('data-msg-required'));
                } else {
                    var descEl = feedbackForm.querySelector('[name="description"]');
                    if (descEl && !(descEl.value || '').trim()) return showErr(feedbackForm.getAttribute('data-msg-required'));
                }
            }, true);
            feedbackForm.addEventListener('reset', function () {
                if (feedbackEditor) feedbackEditor.setData('');
                if (fileInput && filePreviewGrid) { fileInput.value = ''; if (typeof renderPreviews === 'function') renderPreviews(); }
            });
        }
        var imageTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
        var iconMap = { 'pdf': 'file-pdf', 'xls': 'file-excel', 'xlsx': 'file-excel', 'doc': 'file-word', 'docx': 'file-word' };
        function getFileIcon(name) { var ext = (name.split('.').pop() || '').toLowerCase(); return iconMap[ext] || 'file-earmark'; }
        function formatSize(bytes) { if (bytes < 1024) return bytes + ' B'; if (bytes < 1048576) return (bytes / 1024).toFixed(1) + ' KB'; return (bytes / 1048576).toFixed(1) + ' MB'; }
        function renderPreviews() {
            if (!filePreviewGrid || !fileInput) return;
            filePreviewGrid.innerHTML = '';
            var files = fileInput.files;
            for (var i = 0; i < files.length; i++) {
                var f = files[i];
                var card = document.createElement('div');
                card.className = 'file-preview-card';
                card.dataset.index = i;
                if (imageTypes.indexOf(f.type) !== -1) {
                    var img = document.createElement('img');
                    img.src = URL.createObjectURL(f);
                    img.alt = f.name;
                    card.appendChild(img);
                } else {
                    var iconWrap = document.createElement('div');
                    iconWrap.className = 'file-preview-icon';
                    iconWrap.innerHTML = '<i class="bi bi-' + getFileIcon(f.name) + '"></i>';
                    card.appendChild(iconWrap);
                }
                var nameSpan = document.createElement('div');
                nameSpan.className = 'file-preview-name';
                nameSpan.textContent = f.name;
                card.appendChild(nameSpan);
                var sizeSpan = document.createElement('div');
                sizeSpan.className = 'file-preview-size';
                sizeSpan.textContent = formatSize(f.size);
                card.appendChild(sizeSpan);
                var btn = document.createElement('button');
                btn.type = 'button';
                btn.className = 'file-remove-btn';
                btn.innerHTML = '&times;';
                btn.setAttribute('aria-label', 'Remove');
                btn.onclick = function () {
                    var idx = parseInt(this.closest('.file-preview-card').dataset.index, 10);
                    var dt = new DataTransfer();
                    for (var j = 0; j < fileInput.files.length; j++) if (j !== idx) dt.items.add(fileInput.files[j]);
                    fileInput.files = dt.files;
                    renderPreviews();
                };
                card.appendChild(btn);
                filePreviewGrid.appendChild(card);
            }
        }
        if (fileInput && filePreviewGrid) fileInput.addEventListener('change', renderPreviews);
        if (fileUploadZone && fileInput) {
            ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(function (evt) {
                fileUploadZone.addEventListener(evt, function (e) { e.preventDefault(); e.stopPropagation(); });
            });
            ['dragenter', 'dragover'].forEach(function (evt) {
                fileUploadZone.addEventListener(evt, function () { fileUploadZone.classList.add('dragover'); });
            });
            ['dragleave', 'drop'].forEach(function (evt) {
                fileUploadZone.addEventListener(evt, function () { fileUploadZone.classList.remove('dragover'); });
            });
            fileUploadZone.addEventListener('drop', function (e) {
                var files = e.dataTransfer.files;
                if (files.length) {
                    var dt = new DataTransfer();
                    for (var i = 0; i < fileInput.files.length; i++) dt.items.add(fileInput.files[i]);
                    for (var j = 0; j < files.length; j++) dt.items.add(files[j]);
                    fileInput.files = dt.files;
                    renderPreviews();
                }
            });
        }

        /* ========== About Charts ========== */
        if (typeof Chart !== 'undefined' && document.getElementById('aboutChartIndustry')) {
            var colors = { teal: '#2596be', tealLight: '#2ea8d4', amber: '#e8a82c', amberLight: '#f0b84d', gray: 'rgba(255,255,255,0.3)' };
            Chart.defaults.color = 'rgba(255,255,255,0.8)';
            Chart.defaults.borderColor = 'rgba(255,255,255,0.08)';
            var industryEl = document.getElementById('aboutChartIndustry');
            if (industryEl) {
                var industryLabelsData = industryEl.getAttribute('data-labels') || 'Pharma,Bio,Food';
                new Chart(industryEl, {
                    type: 'doughnut',
                    data: {
                        labels: industryLabelsData.split(','),
                        datasets: [{ data: [45, 35, 20], backgroundColor: [colors.teal, colors.amber, colors.tealLight], borderWidth: 0 }]
                    },
                    options: { responsive: true, maintainAspectRatio: false, cutout: '65%', plugins: { legend: { position: 'bottom' } } }
                });
            }
            var servicesEl = document.getElementById('aboutChartServices');
            if (servicesEl) {
                var servicesLabelsData = servicesEl.getAttribute('data-labels') || 'Software,Implementation,Validation,Training';
                new Chart(servicesEl, {
                    type: 'doughnut',
                    data: {
                        labels: servicesLabelsData.split(','),
                        datasets: [{ data: [30, 25, 25, 20], backgroundColor: [colors.teal, colors.amber, colors.tealLight, colors.amberLight], borderWidth: 0 }]
                    },
                    options: { responsive: true, maintainAspectRatio: false, cutout: '65%', plugins: { legend: { position: 'bottom' } } }
                });
            }
            var capabilitiesEl = document.getElementById('aboutChartCapabilities');
            if (capabilitiesEl) {
                var capLabelsData = capabilitiesEl.getAttribute('data-labels') || 'Sample,Quality,Reporting';
                new Chart(capabilitiesEl, {
                    type: 'bar',
                    data: {
                        labels: capLabelsData.split(','),
                        datasets: [{ label: 'Capabilities', data: [95, 92, 88], backgroundColor: [colors.teal, colors.amber, colors.tealLight], borderRadius: 8, borderSkipped: false }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        indexAxis: 'y',
                        scales: { x: { max: 100, grid: { color: 'rgba(255,255,255,0.06)' } }, y: { grid: { display: false } } },
                        plugins: { legend: { display: false } }
                    }
                });
            }
        }

        /* ========== Testimonial Form - Star Rating + Ajax ========== */
        document.querySelectorAll('.testimonial-ajax-form').forEach(function (form) {
            form.addEventListener('submit', function (e) {
                e.preventDefault();
                var f = this, loading = f.querySelector('.loading'), err = f.querySelector('.error-message'), sent = f.querySelector('.sent-message');
                if (loading) { loading.classList.remove('d-none'); loading.classList.add('d-block'); }
                if (err) { err.classList.add('d-none'); }
                if (sent) { sent.classList.add('d-none'); }
                fetch(f.action, { method: 'POST', body: new FormData(f), headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'text/plain' } })
                    .then(function (r) { return r.text().then(function (t) { return { ok: r.ok, text: t }; }); })
                    .then(function (o) {
                        if (loading) { loading.classList.remove('d-block'); loading.classList.add('d-none'); }
                        if (o.ok && o.text.trim() === 'OK') {
                            if (sent) { sent.classList.remove('d-none'); sent.classList.add('d-block'); }
                            f.reset();
                            f.querySelectorAll('.star-rating-input').forEach(function (c) {
                                var input = c.querySelector('.rating-value');
                                if (input) input.value = 5;
                                c.querySelectorAll('.star-box').forEach(function (b) { b.className = 'star-box fill-full'; });
                                var lbl = c.querySelector('.rating-label');
                                if (lbl) lbl.textContent = '5/5';
                            });
                        } else {
                            if (err) { err.textContent = o.text || 'Submission failed'; err.classList.remove('d-none'); err.classList.add('d-block'); }
                        }
                    })
                    .catch(function (ex) {
                        if (loading) loading.classList.remove('d-block');
                        if (err) { err.textContent = ex.message || 'Network error'; err.classList.remove('d-none'); }
                    });
            });
        });
        document.querySelectorAll('.star-rating-input').forEach(function (container) {
            var boxes = container.querySelectorAll('.star-box');
            var input = container.querySelector('.rating-value');
            var label = container.querySelector('.rating-label');
            var currentValue = 5;
            function fillClass(v, starIndex) {
                if (v >= starIndex) return 'fill-full';
                if (v >= starIndex - 0.5) return 'fill-half';
                return 'fill-empty';
            }
            function updateDisplay(value) {
                var v = parseFloat(value);
                boxes.forEach(function (b, i) { b.className = 'star-box ' + fillClass(v, i + 1); });
                if (label) label.textContent = v + '/5';
            }
            boxes.forEach(function (box) {
                box.querySelectorAll('.zone').forEach(function (zone) {
                    zone.addEventListener('click', function () {
                        currentValue = parseFloat(zone.dataset.value);
                        if (input) input.value = currentValue;
                        updateDisplay(currentValue);
                    });
                    zone.addEventListener('mouseenter', function () { updateDisplay(parseFloat(zone.dataset.value)); });
                });
            });
            container.addEventListener('mouseleave', function () { updateDisplay(input ? input.value : currentValue); });
            updateDisplay(input ? input.value : 5);
        });
    });
})();

(function () {
    const widget = document.getElementById('abifa-chat-widget');
    if (!widget) return;
    const toggle = document.getElementById('abifa-chat-toggle');
    const panel = document.getElementById('abifa-chat-panel');
    const closeBtn = document.getElementById('abifa-chat-close');
    const clearBtn = document.getElementById('abifa-chat-clear');
    const form = document.getElementById('abifa-chat-form');
    const input = document.getElementById('abifa-chat-input');
    const sendBtn = document.getElementById('abifa-chat-send');
    const messagesEl = document.getElementById('abifa-chat-messages');
    const welcomeEl = document.getElementById('abifa-chat-welcome');
    const sessionInput = document.getElementById('abifa-chat-session');
    const visitorNameInput = document.getElementById('abifa-chat-visitor-name');
    const visitorEmailInput = document.getElementById('abifa-chat-visitor-email');
    const VISITOR_STORAGE_KEY = 'abifa_chat_visitor';
    const initialWelcomeHtml = welcomeEl ? welcomeEl.outerHTML : '<div class="abifa-chat-welcome" id="abifa-chat-welcome">Halo! Ada yang bisa saya bantu?</div>';

    const STORAGE_KEY = 'abifa_chat_session';
    const API_SEND = (window.ABIFA_CHAT_CONFIG && window.ABIFA_CHAT_CONFIG.apiSend) || '/chat/send';
    const API_CLEAR = (window.ABIFA_CHAT_CONFIG && window.ABIFA_CHAT_CONFIG.apiClear) || '/chat/clear';
    const API_HISTORY = (window.ABIFA_CHAT_CONFIG && window.ABIFA_CHAT_CONFIG.apiHistory) || '/chat/history';

    function getSessionId() {
        let sid = sessionInput.value || sessionStorage.getItem(STORAGE_KEY);
        if (!sid) {
            sid = 'chat_' + Math.random().toString(36).slice(2) + Date.now().toString(36);
            sessionStorage.setItem(STORAGE_KEY, sid);
            sessionInput.value = sid;
        }
        return sid;
    }

    function ensureSession() { sessionInput.value = getSessionId(); }

    function appendMsg(role, content, timestamp) {
        const wel = document.getElementById('abifa-chat-welcome');
        if (role === 'assistant' && wel) wel.remove();
        const ts = timestamp ? new Date(timestamp).toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' }) : new Date().toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' });
        const div = document.createElement('div');
        div.className = 'abifa-chat-msg ' + role;
        div.innerHTML = '<div>' + linkify(escapeHtml(content).replace(/\n/g, '<br>')) + '</div><div class="abifa-chat-msg-ts">' + ts + '</div>';
        messagesEl.appendChild(div);
        messagesEl.scrollTop = messagesEl.scrollHeight;
    }

    function escapeHtml(s) {
        const d = document.createElement('div');
        d.textContent = s;
        return d.innerHTML;
    }

    function linkify(text) {
        const base = window.location.origin || '';
        return text
            .replace(/(https?:\/\/[^\s<>"')\]&;]+)/g, function (url) {
                const safe = url.replace(/&amp;/g, '&');
                return '<a href="' + safe + '" target="_blank" rel="noopener noreferrer" class="abifa-chat-link">' + url + '</a>';
            })
            .replace(/(^|[\s(])(\/[a-zA-Z0-9/_?-][^\s<>"')\]!]*)/g, function (_, before, path) {
                const href = path.startsWith('//') ? 'https:' + path : base + path;
                return before + '<a href="' + href + '" target="_blank" rel="noopener noreferrer" class="abifa-chat-link">' + path + '</a>';
            });
    }

    function showTyping() {
        const el = document.createElement('div');
        el.className = 'abifa-chat-typing';
        el.id = 'abifa-typing';
        el.textContent = '...';
        const wel = document.getElementById('abifa-chat-welcome');
        if (wel) wel.remove();
        messagesEl.appendChild(el);
        messagesEl.scrollTop = messagesEl.scrollHeight;
    }

    function hideTyping() {
        document.getElementById('abifa-typing')?.remove();
    }

    const visitorNotif = document.getElementById('abifa-chat-visitor-notif');

    function showVisitorNotif(show) {
        if (visitorNotif) visitorNotif.hidden = !show;
        if (visitorNameInput) visitorNameInput.classList.toggle('abifa-chat-input-error', show && !visitorNameInput.value.trim());
        if (visitorEmailInput) visitorEmailInput.classList.toggle('abifa-chat-input-error', show && !visitorEmailInput.value.trim());
    }

    async function sendMessage() {
        const msg = input.value.trim();
        if (!msg) return;

        showVisitorNotif(false);
        input.value = '';
        sendBtn.disabled = true;
        ensureSession();
        appendMsg('user', msg);
        showTyping();

        try {
            const formData = new FormData();
            formData.append('message', msg);
            formData.append('session_id', getSessionId());
            formData.append('_token', form.querySelector('input[name="_token"]')?.value || '');
            formData.append('visitor_name', (visitorNameInput && visitorNameInput.value.trim()) ? visitorNameInput.value.trim() : '-');
            formData.append('visitor_email', (visitorEmailInput && visitorEmailInput.value.trim()) ? visitorEmailInput.value.trim() : '-');

            const res = await fetch(API_SEND, {
                method: 'POST',
                body: formData,
                headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
            });
            const data = await res.json();

            hideTyping();
            if (data.success && data.response) {
                appendMsg('assistant', data.response);
            } else {
                var waUrl = (window.ABIFA_CHAT_CONFIG && window.ABIFA_CHAT_CONFIG.whatsappUrl) || '#';
                appendMsg('assistant', 'Maaf, terjadi kesalahan. Silakan coba lagi atau hubungi kami via WhatsApp untuk info lebih lanjut: ' + waUrl);
            }
        } catch (e) {
            hideTyping();
                var waUrl = (window.ABIFA_CHAT_CONFIG && window.ABIFA_CHAT_CONFIG.whatsappUrl) || '';
                appendMsg('assistant', 'Koneksi terputus. Silakan periksa internet Anda atau hubungi kami via WhatsApp untuk info lebih lanjut' + (waUrl ? ': ' + waUrl : '.'));
        }
        sendBtn.disabled = false;
    }

    async function loadHistory() {
        ensureSession();
        try {
            const res = await fetch(API_HISTORY + '?session_id=' + encodeURIComponent(getSessionId()), {
                headers: { 'Accept': 'application/json' }
            });
            const data = await res.json();
            if (data.messages && data.messages.length > 0) {
                const wel = document.getElementById('abifa-chat-welcome');
                if (wel) wel.remove();
                data.messages.forEach(m => appendMsg(m.role, m.content, m.created_at));
            }
        } catch (_) { }
    }

    async function clearMessages() {
        hideTyping();
        const sid = getSessionId();
        try {
            const formData = new FormData();
            formData.append('session_id', sid);
            formData.append('_token', form.querySelector('input[name="_token"]')?.value || '');
            await fetch(API_CLEAR, {
                method: 'POST',
                body: formData,
                headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
            });
        } catch (_) { }
        messagesEl.innerHTML = initialWelcomeHtml;
        const newSid = 'chat_' + Math.random().toString(36).slice(2) + Date.now().toString(36);
        sessionStorage.setItem(STORAGE_KEY, newSid);
        sessionInput.value = newSid;
        if (visitorNameInput) visitorNameInput.value = '';
        if (visitorEmailInput) visitorEmailInput.value = '';
        try { sessionStorage.removeItem(VISITOR_STORAGE_KEY); } catch (_) { }
    }

    if (clearBtn) clearBtn.addEventListener('click', clearMessages);

    function loadVisitorFromStorage() {
        try {
            const saved = sessionStorage.getItem(VISITOR_STORAGE_KEY);
            if (saved) {
                const d = JSON.parse(saved);
                if (visitorNameInput && d.name) visitorNameInput.value = d.name;
                if (visitorEmailInput && d.email) visitorEmailInput.value = d.email;
            }
        } catch (_) { }
    }
    function saveVisitorToStorage() {
        try {
            const name = visitorNameInput ? visitorNameInput.value.trim() : '';
            const email = visitorEmailInput ? visitorEmailInput.value.trim() : '';
            if (name || email) sessionStorage.setItem(VISITOR_STORAGE_KEY, JSON.stringify({ name: name, email: email }));
        } catch (_) { }
    }

    if (visitorNameInput) {
        visitorNameInput.addEventListener('change', saveVisitorToStorage);
        visitorNameInput.addEventListener('input', function () { showVisitorNotif(false); });
    }
    if (visitorEmailInput) {
        visitorEmailInput.addEventListener('change', saveVisitorToStorage);
        visitorEmailInput.addEventListener('input', function () { showVisitorNotif(false); });
    }

    if (toggle) toggle.addEventListener('click', function () {
        const isOpen = !panel.hidden;
        panel.hidden = isOpen;
        if (!isOpen) { ensureSession(); loadHistory(); loadVisitorFromStorage(); input.focus(); }
    });

    if (closeBtn) closeBtn.addEventListener('click', function () {
        panel.hidden = true;
        clearMessages();
    });

    if (form) form.addEventListener('submit', function (e) {
        e.preventDefault();
        sendMessage();
    });

    ensureSession();
    loadVisitorFromStorage();
})();
