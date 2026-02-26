{{-- Live Chat AI Assistant Widget - PT. Abifa Teknik Indonesia --}}
<noscript>
    <p id="abifa-chat-seo-fallback">{{ __('messages.seo_chat.description') ?? 'Asisten AI 24/7 PT Abifa Teknik Indonesia untuk pertanyaan LIMS, GxP, CSV, CQV, pelatihan.' }}</p>
</noscript>
<script>
window.ABIFA_CHAT_CONFIG = {
    apiSend: "{{ route('chat.send') }}",
    apiClear: "{{ route('chat.clear') }}",
    apiHistory: "{{ route('chat.history') }}",
    whatsappUrl: "https://wa.me/{{ preg_replace('/[^0-9]/', '', config('app.whatsapp')) }}"
};
</script>
<div id="abifa-chat-widget" class="abifa-chat-widget">
    <button type="button" id="abifa-chat-toggle" class="abifa-chat-toggle"
        aria-label="{{ __('messages.chat.toggle') ?? 'Buka chat' }}">
        <img src="{{ asset('assets/img/iconlogo.png') }}" alt="" class="abifa-chat-toggle-img">
        <span class="abifa-chat-toggle-label">{{ __('messages.chat.assistant') ?? 'AI Assistant' }}</span>
    </button>

    <div id="abifa-chat-panel" class="abifa-chat-panel" hidden>
        <div class="abifa-chat-header">
            <div class="abifa-chat-header-inner">
                <img src="{{ asset('assets/img/iconlogo.png') }}" alt="" class="abifa-chat-logo">
                <div>
                    <strong>{{ config('app.brand') }}</strong>
                    <span class="abifa-chat-badge">{{ __('messages.chat.assistant') ?? 'AI Assistant' }}</span>
                </div>
            </div>
            <div class="abifa-chat-header-actions">
                <button type="button" id="abifa-chat-clear" class="abifa-chat-header-btn"
                    aria-label="{{ __('messages.chat.clear') ?? 'Hapus pesan' }}" title="{{ __('messages.chat.clear') ?? 'Hapus pesan' }}">
                    <i class="bi bi-trash3"></i>
                </button>
                <button type="button" id="abifa-chat-close" class="abifa-chat-close"
                    aria-label="{{ __('messages.chat.close') ?? 'Tutup' }}">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>
        </div>

        <div id="abifa-chat-visitor-wrap" class="abifa-chat-visitor-wrap">
            <input type="text" name="visitor_name" id="abifa-chat-visitor-name" class="abifa-chat-visitor-input"
                placeholder="{{ __('messages.chat.visitor_name_optional') ?? 'Nama Anda (optional)' }}" autocomplete="name" maxlength="255">
            <input type="email" name="visitor_email" id="abifa-chat-visitor-email" class="abifa-chat-visitor-input"
                placeholder="{{ __('messages.chat.visitor_email_optional') ?? 'Email Anda (optional)' }}" autocomplete="email" maxlength="255">
        </div>

        <div id="abifa-chat-messages" class="abifa-chat-messages">
            <div class="abifa-chat-welcome" id="abifa-chat-welcome">
                {{ __('messages.chat.welcome') ?? 'Halo! Saya asisten AI PT. Abifa Teknik Indonesia. Ada yang bisa saya bantu? Tanyakan tentang LIMS, GxP, CSV, pelatihan, atau informasi kontak kami.' }}
            </div>
        </div>

        <div class="abifa-chat-input-wrap">
            <form id="abifa-chat-form" class="abifa-chat-form">
                @csrf
                <input type="hidden" name="session_id" id="abifa-chat-session">
                <input type="text" name="message" id="abifa-chat-input" class="abifa-chat-input"
                    placeholder="{{ __('messages.chat.placeholder') ?? 'Ketik pesan...' }}" autocomplete="off"
                    maxlength="2000">
                <button type="submit" id="abifa-chat-send" class="abifa-chat-send"
                    aria-label="{{ __('messages.chat.send') ?? 'Kirim' }}">
                    <i class="bi bi-send-fill"></i>
                </button>
            </form>
        </div>
    </div>
</div>


<script>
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

        } catch (_) { console.warn('abifa-chat loadVisitorFromStorage:', _); }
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
        if (!isOpen) { ensureSession(); loadHistory(); loadVisitorFromStorage(); if (input) input.focus(); }
    });

    document.addEventListener('click', function (e) {
        const openChat = e.target.closest('.abifa-open-chat');
        if (openChat) {
            e.preventDefault();
            if (panel && panel.hidden) {
                panel.hidden = false;
                ensureSession();
                loadHistory();
                loadVisitorFromStorage();
                if (input) setTimeout(function () { input.focus(); }, 100);
            }
        }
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
</script>
