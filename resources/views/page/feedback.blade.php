{{-- Feedback Page - Same layout as Contact --}}
<div class="page-title" data-aos="fade-up">
    <div class="container">
        <h1>{{ __('messages.feedback.hero_title') }}</h1>
        <p class="mb-0">{{ __('messages.feedback.hero_subtitle') }}</p>
    </div>
</div>

<section id="feedback" class="contact section">
    <div class="container" data-aos="fade-up" data-aos-delay="100">
        <div class="row gy-4 mb-5">
            <div class="col-lg-4" data-aos="fade-up" data-aos-delay="100">
                <div class="contact-info-box">
                    <div class="icon-box">
                        <i class="bi bi-geo-alt"></i>
                    </div>
                    <div class="info-content">
                        <h4>{{ __('messages.contact.office') }}</h4>
                        <p>{{ config('app.address') }}</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-4" data-aos="fade-up" data-aos-delay="200">
                <div class="contact-info-box">
                    <div class="icon-box">
                        <i class="bi bi-envelope"></i>
                    </div>
                    <div class="info-content">
                        <h4>{{ __('messages.contact.email') }}</h4>
                        <p>
                            <a href="mailto:{{ config('app.email') }}" target="_blank">{{ config('app.email') }}</a>
                        </p>
                    </div>
                </div>
            </div>
            <div class="col-lg-4" data-aos="fade-up" data-aos-delay="300">
                <div class="contact-info-box contact-whatsapp-sticky">
                    <div class="icon-box">
                        <i class="bi bi-whatsapp"></i>
                    </div>
                    <div class="info-content">
                        <h4>{{ __('messages.contact.whatsapp') }}</h4>
                        <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', config('app.whatsapp')) }}?text=Halo%20{{ urlencode(config('app.brand')) }}"
                            target="_blank" rel="noopener"
                            class="btn btn-info w-100 d-inline-flex align-items-center justify-content-center gap-2 py-2 text-dark">
                            <i class="bi bi-whatsapp"></i>
                            {{ __('messages.nav.whatsapp') }}
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Feedback Form --}}
    <div class="container form-container-overlap mt-5">
        <div class="row justify-content-center" data-aos="fade-up" data-aos-delay="300">
            <div class="col-lg-8">
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
                        <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $err)
                                <li>{{ $err }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <div class="contact-form-wrapper">
                    <h2 class="text-center mb-4">{{ __('messages.feedback.hero_title') }}</h2>
                    <p class="text-center text-white mb-4">{{ __('messages.feedback.hero_subtitle') }}</p>

                    <form action="{{ route('feedback.submit') }}" method="post" enctype="multipart/form-data"
                        class="php-email-form" novalidate
                        data-msg-required="{{ __('validation.required', ['attribute' => __('messages.feedback.form_description')]) }}">
                        @csrf
                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">{{ __('messages.feedback.form_name') }} <span
                                            class="text-danger">*</span></label>
                                    <input type="text" name="name" class="form-control text-uppercase"
                                        value="{{ old('name') }}"
                                        placeholder="{{ __('messages.feedback.form_name') }}" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">{{ __('messages.feedback.form_email') }} <span
                                            class="text-danger">*</span></label>
                                    <input type="email" name="email" class="form-control"
                                        value="{{ old('email') }}"
                                        placeholder="{{ __('messages.feedback.form_email') }}" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">{{ __('messages.feedback.form_subject') }} <span
                                            class="text-danger">*</span></label>
                                    <input type="text" name="subject" class="form-control"
                                        value="{{ old('subject') }}"
                                        placeholder="{{ __('messages.feedback.form_subject') }}" required
                                        maxlength="200">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">{{ __('messages.feedback.form_priority') }} <span
                                            class="text-danger">*</span></label>
                                    <select id="feedback-priority" name="priority" class="form-control form-select"
                                        required>
                                        <option value="low" {{ old('priority') === 'low' ? 'selected' : '' }}>
                                            {{ __('messages.feedback.priority_low') }}</option>
                                        <option value="medium"
                                            {{ old('priority', 'medium') === 'medium' ? 'selected' : '' }}>
                                            {{ __('messages.feedback.priority_medium') }}</option>
                                        <option value="high" {{ old('priority') === 'high' ? 'selected' : '' }}>
                                            {{ __('messages.feedback.priority_high') }}</option>
                                        <option value="critical"
                                            {{ old('priority') === 'critical' ? 'selected' : '' }}>
                                            {{ __('messages.feedback.priority_critical') }}</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-group">
                                    <label class="form-label">{{ __('messages.feedback.form_description') }} <span
                                            class="text-danger">*</span></label>
                                    <textarea id="feedback-description" class="form-control message-textarea" name="description" rows="5"
                                        placeholder="{{ __('messages.feedback.form_description') }}">{{ old('description') }}</textarea>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-group">
                                    <label class="form-label">{{ __('messages.feedback.form_attachments') }}
                                        (Optional)</label>
                                    <div class="file-upload-zone" id="file-upload-zone">
                                        <input type="file" id="feedback-attachments" name="attachments[]" multiple
                                            accept=".jpg,.jpeg,.png,.gif,.pdf,.xls,.xlsx,.doc,.docx">
                                        <div class="upload-icon">
                                            <i class="bi bi-cloud-arrow-up"></i>
                                        </div>
                                        <div class="upload-text">
                                            {{ app()->getLocale() === 'id' ? 'Klik atau seret file ke sini' : 'Click or drag files here' }}
                                        </div>
                                        <div class="upload-hint">{{ __('messages.feedback.file_types') }}</div>
                                    </div>
                                    <div id="file-preview-grid" class="file-preview-grid"></div>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="loading">Loading</div>
                                <div class="error-message"></div>
                                <div class="sent-message">{{ __('messages.feedback.submit_success') }}</div>
                            </div>
                            <div class="col-12 text-center">
                                <button type="submit" class="submit-btn">
                                    <span>{{ __('messages.feedback.form_submit') }}</span>
                                    <i class="bi bi-arrow-right"></i>
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

