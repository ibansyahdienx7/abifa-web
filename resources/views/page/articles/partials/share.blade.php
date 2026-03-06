@php
    $shareUrl = $shareUrl ?? url()->current();
    $shareTitle = $shareTitle ?? '';
    $shareText = $shareText ?? $shareTitle;
@endphp
<div class="article-share" data-article-share data-share-url="{{ $shareUrl }}" data-share-title="{{ $shareTitle }}" data-share-text="{{ $shareText }}">
    <span class="article-share-label">{{ __('messages.articles_page.share_article') }}</span>
    <div class="article-share-buttons">
        @php
            $encodedUrl = rawurlencode($shareUrl);
            $encodedTitle = rawurlencode($shareTitle);
            $encodedText = rawurlencode($shareText . ' ' . $shareUrl);
        @endphp
        <a href="https://www.facebook.com/sharer/sharer.php?u={{ $encodedUrl }}" target="_blank" rel="noopener noreferrer" class="article-share-btn article-share-btn--facebook" aria-label="Facebook">
            <i class="bi bi-facebook"></i>
        </a>
        <a href="https://twitter.com/intent/tweet?url={{ $encodedUrl }}&text={{ $encodedTitle }}" target="_blank" rel="noopener noreferrer" class="article-share-btn article-share-btn--twitter" aria-label="X (Twitter)">
            <i class="bi bi-twitter-x"></i>
        </a>
        <a href="https://www.linkedin.com/sharing/share-offsite/?url={{ $encodedUrl }}" target="_blank" rel="noopener noreferrer" class="article-share-btn article-share-btn--linkedin" aria-label="LinkedIn">
            <i class="bi bi-linkedin"></i>
        </a>
        <a href="https://wa.me/?text={{ $encodedText }}" target="_blank" rel="noopener noreferrer" class="article-share-btn article-share-btn--whatsapp" aria-label="WhatsApp">
            <i class="bi bi-whatsapp"></i>
        </a>
        <a href="https://t.me/share/url?url={{ $encodedUrl }}&text={{ $encodedTitle }}" target="_blank" rel="noopener noreferrer" class="article-share-btn article-share-btn--telegram" aria-label="Telegram">
            <i class="bi bi-telegram"></i>
        </a>
        <button type="button" class="article-share-btn article-share-btn--native d-none" data-article-share-native aria-label="{{ __('messages.articles_page.share_native') }}">
            <i class="bi bi-share"></i>
            <span>{{ __('messages.articles_page.share_native') }}</span>
        </button>
        <button type="button" class="article-share-btn article-share-btn--copy" data-article-share-copy aria-label="{{ __('messages.articles_page.copy_link') }}">
            <i class="bi bi-link-45deg"></i>
            <span class="article-share-copy-text">{{ __('messages.articles_page.copy_link') }}</span>
        </button>
    </div>
</div>
<script>
(function() {
    var block = document.querySelector('[data-article-share]');
    if (!block) return;
    var url = block.getAttribute('data-share-url') || '';
    var title = block.getAttribute('data-share-title') || '';
    var text = block.getAttribute('data-share-text') || title;
    var nativeBtn = block.querySelector('[data-article-share-native]');
    var copyBtn = block.querySelector('[data-article-share-copy]');
    var copyLabel = copyBtn ? copyBtn.querySelector('.article-share-copy-text') : null;
    var copiedLabel = {!! json_encode(__('messages.articles_page.link_copied')) !!};

    if (nativeBtn && typeof navigator !== 'undefined' && navigator.share) {
        nativeBtn.classList.remove('d-none');
        nativeBtn.addEventListener('click', function() {
            navigator.share({ title: title, text: text, url: url }).catch(function() {});
        });
    }

    if (copyBtn) {
        copyBtn.addEventListener('click', function() {
            if (!url) return;
            if (navigator.clipboard && navigator.clipboard.writeText) {
                navigator.clipboard.writeText(url).then(function() {
                    if (copyLabel) copyLabel.textContent = copiedLabel;
                    copyBtn.setAttribute('aria-label', copiedLabel);
                    setTimeout(function() {
                        if (copyLabel) copyLabel.textContent = copyBtn.getAttribute('data-copy-original') || copyLabel.textContent;
                        copyBtn.setAttribute('aria-label', copyBtn.getAttribute('data-copy-original'));
                    }, 2000);
                });
            } else {
                var ta = document.createElement('textarea');
                ta.value = url;
                ta.setAttribute('readonly', '');
                ta.style.position = 'absolute';
                ta.style.left = '-9999px';
                document.body.appendChild(ta);
                ta.select();
                try {
                    document.execCommand('copy');
                    if (copyLabel) copyLabel.textContent = copiedLabel;
                    copyBtn.setAttribute('aria-label', copiedLabel);
                } finally {
                    document.body.removeChild(ta);
                    setTimeout(function() {
                        if (copyLabel) copyLabel.textContent = copyBtn.getAttribute('data-copy-original') || copyLabel.textContent;
                        copyBtn.setAttribute('aria-label', copyBtn.getAttribute('data-copy-original'));
                    }, 2000);
                }
            }
        });
        if (copyLabel) copyBtn.setAttribute('data-copy-original', copyLabel.textContent);
    }
})();
</script>
