{{-- Live Chat AI Assistant Widget - PT. Abifa Teknik Indonesia --}}
<noscript>
    <p id="abifa-chat-seo-fallback">{{ __('messages.seo_chat.description') ?? 'Asisten AI 24/7 PT Abifa Teknik Indonesia untuk pertanyaan LIMS, GxP, CSV, CQV, pelatihan.' }}</p>
</noscript>
<script>
window.ABIFA_CHAT_CONFIG = {
    apiSend: "{{ route('chat.send') }}",
    apiClear: "{{ route('chat.clear') }}",
    apiHistory: "{{ route('chat.history') }}",
    fillRequiredAssistant: {{ json_encode(__('messages.chat.fill_required_assistant')) }}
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

        <div id="abifa-chat-visitor-notif" class="abifa-chat-visitor-notif" hidden>
            {{ __('messages.chat.fill_required') ?? 'Silakan isi nama dan email terlebih dahulu.' }}
        </div>
        <div id="abifa-chat-visitor-wrap" class="abifa-chat-visitor-wrap">
            <input type="text" name="visitor_name" id="abifa-chat-visitor-name" class="abifa-chat-visitor-input"
                placeholder="{{ __('messages.chat.visitor_name') ?? 'Nama Anda' }}" autocomplete="name" maxlength="255">
            <input type="email" name="visitor_email" id="abifa-chat-visitor-email" class="abifa-chat-visitor-input"
                placeholder="{{ __('messages.chat.visitor_email') ?? 'Email Anda' }}" autocomplete="email" maxlength="255">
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
