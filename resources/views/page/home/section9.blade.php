<!-- FAQ Section -->
<section id="faq" class="faq section light-background">
    <div class="container" data-aos="fade-up" data-aos-delay="100">
        <div class="section-title mb-5">
            <h2>{{ __('messages.page_contact.faq_title') }}</h2>
            <p>{{ __('messages.page_contact.faq_subtitle') }}</p>
        </div>

        <div class="row gy-4 justify-content-between">
            <div class="col-lg-8">
                <div class="faq-list">
                    @foreach([1, 2, 3, 4, 5, 6] as $i)
                    <div class="faq-item {{ $i === 1 ? 'faq-active' : '' }}" data-aos="fade-up" data-aos-delay="{{ $i * 50 }}">
                        <h3>{{ __('messages.page_contact.faq' . $i . '_q') }}</h3>
                        <div class="faq-content">
                            <p>{{ __('messages.page_contact.faq' . $i . '_a') }}</p>
                        </div>
                        <i class="bi bi-plus faq-toggle"></i>
                    </div>
                    @endforeach
                </div>
            </div>

            <div class="col-lg-4 d-flex align-items-stretch" data-aos="fade-up" data-aos-delay="200">
                <div class="faq-card-modern w-100">
                    <div class="faq-card-icon">
                        <i class="bi bi-chat-dots-fill"></i>
                    </div>
                    <h3>{{ __('messages.page_contact.faq_card_title') }}</h3>
                    <p class="faq-card-desc">{{ __('messages.page_contact.faq_card_desc') }}</p>
                    <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', config('app.whatsapp')) }}?text=Halo%20{{ urlencode(config('app.brand')) }}"
                        target="_blank" rel="noopener" class="btn-whatsapp">
                        <i class="bi bi-whatsapp"></i>
                        {{ __('messages.page_contact.faq_card_btn') }}
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
