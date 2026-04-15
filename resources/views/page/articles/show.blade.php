@php
    $article = $article ?? null;
    if (!$article) return;
    $asideArticles = $asideArticles ?? collect();
    $articleCategories = $articleCategories ?? collect();
    $articleComments = $articleComments ?? collect();
    $locale = str_replace('_', '-', app()->getLocale());
    $user = auth()->user();
    $isAdmin = $user && (string) ($user->rolecode ?? '') === '0001';
    $likedKey = 'liked_articles.' . ($article->id ?? '');
    $likeCacheKey = 'liked_articles.' . session()->getId() . '.' . ($article->id ?? '');
    $likedAlready = (bool) cache()->get($likeCacheKey, session()->get($likedKey, false));
@endphp
<div class="page-title" data-aos="fade-up">
    <div class="container">
        <!-- Category and title -->
        <span class="article-detail-category d-inline-block mb-2">{{ $article->category->name }}</span>
        <h1 class="mb-2">{{ $article->title }}</h1>
        <p class="mb-0 text-white-50"><time datetime="{{ $article->published_at?->toIso8601String() }}">{{ __('messages.articles_page.published_on') }} {{ $article->published_at?->translatedFormat('d F Y') }}</time></p>

        <!-- Back to list -->
        <nav aria-label="breadcrumb" class="article-breadcrumb mt-3">
            <a href="{{ route('articles') }}" class="article-back-btn">
                <i class="bi bi-arrow-left" aria-hidden="true"></i>
                <span>{{ __('messages.articles_page.back_to_list') }}</span>
            </a>
        </nav>
    </div>
</div>

<section class="article-detail section" aria-label="{{ $article->title }}">
    <div class="container">
        <div class="row g-4 g-lg-5">
            <article class="col-lg-8" itemscope itemtype="https://schema.org/BlogPosting">
                <meta itemprop="headline" content="{{ $article->title }}">
                <meta itemprop="datePublished" content="{{ $article->published_at?->toIso8601String() }}">
                <meta itemprop="dateModified" content="{{ $article->updated_at?->toIso8601String() }}">
                @if($article->attachments->isNotEmpty())
                    @if($article->attachments->count() > 1)
                        <div class="article-detail-gallery swiper init-swiper mb-4" data-aos="fade-up">
                            <script type="application/json" class="swiper-config">
                            {"loop": true, "speed": 500, "autoplay": {"delay": 4000}, "slidesPerView": 1, "spaceBetween": 0, "pagination": {"el": ".article-detail-gallery-pagination", "clickable": true}, "navigation": {"nextEl": ".article-detail-gallery .swiper-button-next", "prevEl": ".article-detail-gallery .swiper-button-prev"}}
                            </script>
                            <div class="swiper-wrapper">
                                @foreach($article->attachments as $att)
                                    <div class="swiper-slide">
                                        <img src="{{ Str::startsWith($att->path, 'http') || Str::startsWith($att->path, 'assets/') ? asset($att->path) : asset('storage/' . $att->path) }}" alt="{{ $att->original_name ?? $article->title }}" class="article-detail-img rounded">
                                    </div>
                                @endforeach
                            </div>
                            <div class="swiper-pagination article-detail-gallery-pagination"></div>
                            <div class="swiper-button-prev"></div>
                            <div class="swiper-button-next"></div>
                        </div>
                    @else
                        <div class="article-detail-hero mb-4" data-aos="fade-up">
                            <img src="{{ Str::startsWith($article->attachments->first()->path, 'http') || Str::startsWith($article->attachments->first()->path, 'assets/') ? asset($article->attachments->first()->path) : asset('storage/' . $article->attachments->first()->path) }}" alt="{{ $article->title }}" class="article-detail-img rounded">
                        </div>
                    @endif
                @endif
                <div class="article-detail-body page-card-surface-alt rounded p-4 p-lg-5" data-aos="fade-up" data-aos-delay="100">
                    @if($article->excerpt)
                        <p class="article-detail-excerpt lead text-white">{{ $article->excerpt }}</p>
                    @endif
                    <div class="article-detail-content-wrap" data-readmore>
                        <div class="article-detail-content article-detail-content--collapsed" id="article-body-content">
                            {!! $articleBodyHtml ?? nl2br(e($article->body ?? '')) !!}
                        </div>
                        <div class="article-detail-readmore-overlay" aria-hidden="true"></div>
                        <button type="button" class="article-detail-readmore-btn" data-readmore-trigger aria-expanded="false">
                            <span class="article-detail-readmore-text">{{ __('messages.articles_page.read_more') }}</span>
                            <i class="bi bi-chevron-down article-detail-readmore-icon" aria-hidden="true"></i>
                        </button>
                    </div>
                    @include('page.articles.partials.share', [
                        'shareUrl' => url()->current(),
                        'shareTitle' => $article->title,
                        'shareText' => Str::limit($article->excerpt ?? $article->title, 160),
                    ])

                    <div class="mt-4 p-3 p-lg-4 rounded-3" style="background: rgba(255,255,255,0.04); border: 1px solid rgba(255,255,255,0.08);">
                        <div class="d-flex flex-column flex-sm-row align-items-start align-items-sm-center justify-content-between gap-3">
                            <div class="d-flex flex-wrap align-items-center gap-2">
                                <span class="badge rounded-pill text-bg-dark" style="background: rgba(255,255,255,0.06) !important; border: 1px solid rgba(255,255,255,0.10);">
                                    <i class="bi bi-hand-thumbs-up" aria-hidden="true"></i>
                                    {{ (int) ($article->likes_count ?? 0) }}
                                    <span class="ms-1">{{ $locale === 'en' ? 'Likes' : 'Suka' }}</span>
                                </span>
                                <span class="badge rounded-pill text-bg-dark" style="background: rgba(255,255,255,0.06) !important; border: 1px solid rgba(255,255,255,0.10);">
                                    <i class="bi bi-chat-left-text" aria-hidden="true"></i>
                                    {{ $articleComments->count() }}
                                    <span class="ms-1">{{ $locale === 'en' ? 'Comments' : 'Komentar' }}</span>
                                </span>
                            </div>

                            <div class="d-flex flex-wrap align-items-center gap-2">
                                @if($user)
                                    <div class="d-flex align-items-center gap-2 text-white-50">
                                        <i class="bi bi-person-circle" aria-hidden="true"></i>
                                        <span>{{ $user->name }}</span>
                                        @if($isAdmin)
                                            <span class="badge rounded-pill text-bg-info">{{ $locale === 'en' ? 'Admin' : 'Admin' }}</span>
                                        @endif
                                    </div>
                                    <form method="POST" action="{{ route('logout') }}" class="m-0">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-outline-secondary">
                                            <i class="bi bi-box-arrow-right" aria-hidden="true"></i>
                                            <span class="ms-1">{{ $locale === 'en' ? 'Logout' : 'Keluar' }}</span>
                                        </button>
                                    </form>
                                @else
                                    <button type="button" class="btn btn-sm btn-info d-flex align-items-center gap-2" data-bs-toggle="modal" data-bs-target="#authModal">
                                        <i class="bi bi-box-arrow-in-right" aria-hidden="true"></i>
                                        <span>{{ $locale === 'en' ? 'Login' : 'Masuk' }}</span>
                                    </button>
                                @endif
                                <form method="POST" action="{{ route('articles.like', $article) }}" class="m-0">
                                    @csrf
                                    <button type="submit" class="btn btn-sm px-3 {{ $likedAlready ? 'btn-success' : 'btn-outline-info' }}" {{ $likedAlready ? 'disabled' : '' }}>
                                        <i class="bi {{ $likedAlready ? 'bi-hand-thumbs-up-fill' : 'bi-hand-thumbs-up' }}" aria-hidden="true"></i>
                                        <span class="ms-1">{{ $likedAlready ? ($locale === 'en' ? 'Liked' : 'Sudah suka') : ($locale === 'en' ? 'Like' : 'Suka') }}</span>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>

                    <div class="mt-4 p-3 p-lg-4 rounded-3" style="background: rgba(255,255,255,0.03); border: 1px solid rgba(255,255,255,0.06);">
                        <h4 class="text-white mb-3" style="font-size: 1.05rem">{{ $locale === 'en' ? 'Leave a comment' : 'Tulis komentar' }}</h4>
                        <form method="POST" action="{{ route('articles.comment', $article) }}">
                            @csrf
                            <div class="row g-3">
                                <div class="col-12 col-md-5">
                                    <label class="form-label text-white-50 mb-1">{{ $locale === 'en' ? 'Name (optional)' : 'Nama (opsional)' }}</label>
                                    <input id="comment-author-name" type="text" name="author_name" value="{{ old('is_anonymous') ? ($locale === 'en' ? 'Anonymous' : 'Anonim') : old('author_name') }}" class="form-control @error('author_name') is-invalid @enderror" maxlength="80" placeholder="{{ $locale === 'en' ? 'Anonymous' : 'Anonim' }}" {{ old('is_anonymous') ? 'readonly' : '' }}>
                                    @error('author_name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <div class="form-check mt-2">
                                        <input class="form-check-input" type="checkbox" value="1" id="comment-anonymous" name="is_anonymous" {{ old('is_anonymous') ? 'checked' : '' }}>
                                        <label class="form-check-label text-white-50" for="comment-anonymous">{{ $locale === 'en' ? 'Post as Anonymous' : 'Kirim sebagai Anonim' }}</label>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <label class="form-label text-white-50 mb-1">{{ $locale === 'en' ? 'Comment' : 'Komentar' }}</label>
                                    <textarea name="body" class="form-control @error('body') is-invalid @enderror" rows="4" maxlength="2000" required placeholder="{{ $locale === 'en' ? 'Write your comment...' : 'Tulis komentar...' }}">{{ old('body') }}</textarea>
                                    @error('body')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-12 d-flex flex-column flex-sm-row align-items-stretch align-items-sm-center justify-content-between gap-2">
                                    <small class="text-white-50">{{ $locale === 'en' ? 'Your comment will be displayed publicly.' : 'Komentar kamu akan tampil secara publik.' }}</small>
                                    <button type="submit" class="btn btn-info px-4">
                                        <i class="bi bi-send" aria-hidden="true"></i>
                                        <span class="ms-1">{{ $locale === 'en' ? 'Send' : 'Kirim' }}</span>
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>

                    @if($articleComments->isNotEmpty())
                        <div class="mt-4">
                            @foreach($articleComments as $c)
                                @php
                                    $name = $locale === 'en' ? ($c->author_name_en ?: $c->author_name) : $c->author_name;
                                    $text = $locale === 'en' ? ($c->body_en ?: $c->body) : $c->body;
                                    $date = $c->created_at ? $c->created_at->translatedFormat('d M Y') : '';
                                    $commentUser = $c->user ?? null;
                                    $commentIsAdmin = $commentUser && (string) ($commentUser->rolecode ?? '') === '0001';
                                @endphp
                                <div class="mb-3 p-3 p-lg-4 rounded-3" style="background: rgba(255,255,255,0.03); border: 1px solid rgba(255,255,255,0.06);">
                                    <div class="d-flex gap-3">
                                        @if($commentUser && !empty($commentUser->profile_image))
                                            <img src="{{ $commentUser->profile_image }}" alt="{{ $name }}" class="flex-shrink-0 rounded-circle" style="width: 40px; height: 40px; object-fit: cover; border: 2px solid rgba(37,150,190,0.25);">
                                        @else
                                            <div class="flex-shrink-0 rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px; background: rgba(37,150,190,0.18); border: 1px solid rgba(37,150,190,0.25);">
                                                <i class="bi bi-person" aria-hidden="true" style="color: rgba(37,150,190,0.95);"></i>
                                            </div>
                                        @endif
                                        <div class="flex-grow-1">
                                            <div class="d-flex flex-column flex-sm-row align-items-start align-items-sm-center justify-content-between gap-1">
                                                <div class="d-flex flex-wrap align-items-center gap-2">
                                                    <strong class="text-white">{{ $name }}</strong>
                                                    @if($commentIsAdmin)
                                                        <span class="badge rounded-pill text-bg-info">{{ $locale === 'en' ? 'Admin' : 'Admin' }}</span>
                                                    @endif
                                                </div>
                                                @if($date)
                                                    <span class="text-white-50" style="font-size: .9rem">{{ $date }}</span>
                                                @endif
                                            </div>
                                            <div class="text-white-50 mt-2" style="white-space: pre-line;">{{ $text }}</div>

                                            <div class="mt-3">
                                                <button type="button" class="btn btn-sm btn-outline-light" data-bs-toggle="collapse" data-bs-target="#reply-box-{{ $c->id }}" aria-expanded="false" aria-controls="reply-box-{{ $c->id }}">
                                                    <i class="bi bi-reply" aria-hidden="true"></i>
                                                    <span class="ms-1">{{ $locale === 'en' ? 'Reply' : 'Balas' }}</span>
                                                </button>
                                            </div>

                                            <div class="collapse mt-3" id="reply-box-{{ $c->id }}">
                                                <div class="p-3 rounded-3" style="background: rgba(255,255,255,0.04); border: 1px solid rgba(255,255,255,0.06);">
                                                    <form method="POST" action="{{ route('articles.comment.reply', [$article, $c]) }}">
                                                        @csrf
                                                        <div class="row g-3">
                                                            @if($user)
                                                                <div class="col-12">
                                                                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
                                                                        <div class="text-white-50">
                                                                            {{ $locale === 'en' ? 'Logged in as' : 'Login sebagai' }}
                                                                            <strong class="text-white">{{ $user->name }}</strong>
                                                                            @if($isAdmin)
                                                                                <span class="badge rounded-pill text-bg-info ms-2">{{ $locale === 'en' ? 'Admin' : 'Admin' }}</span>
                                                                            @endif
                                                                        </div>
                                                                        <span class="text-white-50" style="font-size: .9rem">{{ $locale === 'en' ? 'You can reply as logged-in user.' : 'Kamu bisa membalas sebagai user yang login.' }}</span>
                                                                    </div>
                                                                </div>
                                                                @if($isAdmin)
                                                                    <!-- Admin: auto-fill name, can edit if needed -->
                                                                    <div class="col-lg-12">
                                                                        <label class="form-label text-white-50 mb-1">{{ $locale === 'en' ? 'Your Name' : 'Nama Kamu' }}</label>
                                                                        <input id="reply-author-name-{{ $c->id }}" type="text" name="author_name" class="form-control @error('reply_author_name') is-invalid @enderror" maxlength="80" value="{{ old('reply_author_name', $user->name) }}" placeholder="{{ $locale === 'en' ? 'Your name' : 'Nama kamu' }}">
                                                                        @error('reply_author_name')
                                                                            <div class="invalid-feedback">{{ $message }}</div>
                                                                        @enderror
                                                                        <div class="form-check mt-2">
                                                                            <input class="form-check-input" type="checkbox" value="1" id="reply-anonymous-{{ $c->id }}" name="is_anonymous" {{ old('reply_anonymous') ? 'checked' : '' }}>
                                                                            <label class="form-check-label text-white-50" for="reply-anonymous-{{ $c->id }}">{{ $locale === 'en' ? 'Post as Anonymous' : 'Kirim sebagai Anonim' }}</label>
                                                                        </div>
                                                                    </div>
                                                                @else
                                                                    <!-- Regular user: must enter name -->
                                                                    <div class="col-lg-12">
                                                                        <label class="form-label text-white-50 mb-1">{{ $locale === 'en' ? 'Your Name (required)' : 'Nama Kamu (wajib)' }}</label>
                                                                        <input id="reply-author-name-{{ $c->id }}" type="text" name="author_name" class="form-control @error('reply_author_name') is-invalid @enderror" maxlength="80" required value="{{ old('reply_author_name') }}" placeholder="{{ $locale === 'en' ? 'Your name' : 'Nama kamu' }}">
                                                                        @error('reply_author_name')
                                                                            <div class="invalid-feedback">{{ $message }}</div>
                                                                        @enderror
                                                                        <div class="form-check mt-2">
                                                                            <input class="form-check-input" type="checkbox" value="1" id="reply-anonymous-{{ $c->id }}" name="is_anonymous" {{ old('reply_anonymous') ? 'checked' : '' }}>
                                                                            <label class="form-check-label text-white-50" for="reply-anonymous-{{ $c->id }}">{{ $locale === 'en' ? 'Post as Anonymous' : 'Kirim sebagai Anonim' }}</label>
                                                                        </div>
                                                                    </div>
                                                                @endif
                                                            @else
                                                                <!-- Guest: must enter name -->
                                                                <div class="col-lg-12">
                                                                    <label class="form-label text-white-50 mb-1">{{ $locale === 'en' ? 'Name (required)' : 'Nama (wajib)' }}</label>
                                                                    <input id="reply-author-name-{{ $c->id }}" type="text" name="author_name" class="form-control @error('reply_author_name') is-invalid @enderror" maxlength="80" required value="{{ old('reply_author_name') }}" placeholder="{{ $locale === 'en' ? 'Your name' : 'Nama kamu' }}">
                                                                    @error('reply_author_name')
                                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                                        @enderror
                                                                    <div class="form-check mt-2">
                                                                        <input class="form-check-input" type="checkbox" value="1" id="reply-anonymous-{{ $c->id }}" name="is_anonymous" {{ old('reply_anonymous') ? 'checked' : '' }}>
                                                                        <label class="form-check-label text-white-50" for="reply-anonymous-{{ $c->id }}">{{ $locale === 'en' ? 'Post as Anonymous' : 'Kirim sebagai Anonim' }}</label>
                                                                    </div>
                                                                </div>
                                                            @endif
                                                            <div class="col-lg-12">
                                                                <label class="form-label text-white-50 mb-1">{{ $locale === 'en' ? 'Reply' : 'Balasan' }}</label>
                                                                <textarea name="body" class="form-control" rows="3" maxlength="2000" required placeholder="{{ $locale === 'en' ? 'Write a reply...' : 'Tulis balasan...' }}"></textarea>
                                                            </div>
                                                            <div class="col-12 d-flex justify-content-end">
                                                                <button type="submit" class="btn btn-info btn-sm px-3">
                                                                    <i class="bi bi-send" aria-hidden="true"></i>
                                                                    <span class="ms-1">{{ $locale === 'en' ? 'Reply' : 'Balas' }}</span>
                                                                </button>
                                                            </div>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>

                                            @if(isset($c->replies) && $c->replies->isNotEmpty())
                                                <div class="mt-3 ms-0 ms-sm-4">
                                                    @foreach($c->replies as $r)
                                                        @php
                                                            $rName = $locale === 'en' ? ($r->author_name_en ?: $r->author_name) : $r->author_name;
                                                            $rText = $locale === 'en' ? ($r->body_en ?: $r->body) : $r->body;
                                                            $rDate = $r->created_at ? $r->created_at->translatedFormat('d M Y') : '';
                                                            $rUser = $r->user ?? null;
                                                            $rIsAdmin = $rUser && (string) ($rUser->rolecode ?? '') === '0001';
                                                        @endphp
                                                        <div class="mb-2 p-3 rounded-3" style="background: rgba(255,255,255,0.02); border: 1px solid rgba(255,255,255,0.05);">
                                                            <div class="d-flex flex-column flex-sm-row align-items-start align-items-sm-center justify-content-between gap-1">
                                                                <div class="d-flex flex-wrap align-items-center gap-2">
                                                                    @if($rUser && !empty($rUser->profile_image))
                                                                        <img src="{{ $rUser->profile_image }}" alt="{{ $rName }}" class="rounded-circle" style="width: 32px; height: 32px; object-fit: cover; border: 2px solid rgba(255,255,255,0.1);">
                                                                    @else
                                                                        <div class="rounded-circle d-flex align-items-center justify-content-center" style="width: 32px; height: 32px; background: rgba(255,255,255,0.1); border: 2px solid rgba(255,255,255,0.2);">
                                                                            <i class="bi bi-person text-white-50" style="font-size: 14px;"></i>
                                                                        </div>
                                                                    @endif
                                                                    <strong class="text-white">{{ $rName }}</strong>
                                                                    @if($rIsAdmin)
                                                                        <span class="badge rounded-pill text-bg-info">{{ $locale === 'en' ? 'Admin' : 'Admin' }}</span>
                                                                    @endif
                                                                </div>
                                                                @if($rDate)
                                                                    <span class="text-white-50" style="font-size: .85rem">{{ $rDate }}</span>
                                                                @endif
                                                            </div>
                                                            <div class="text-white-50 mt-2" style="white-space: pre-line;">{{ $rText }}</div>
                                                        </div>
                                                    @endforeach
                                                </div>
                                            @endif
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                    @endif
                </div>
            </article>

            <script>
            (function() {
                // Handle main comment anonymous checkbox
                var anon = document.getElementById('comment-anonymous');
                var nameInput = document.getElementById('comment-author-name');
                if (anon && nameInput) {
                    function sync() {
                        var checked = !!anon.checked;
                        if (checked) {
                            nameInput.value = {{ $locale === 'en' ? json_encode('Anonymous') : json_encode('Anonim') }};
                            nameInput.readOnly = true;
                            nameInput.removeAttribute('required');
                            nameInput.classList.add('opacity-75');
                        } else {
                            nameInput.readOnly = false;
                            nameInput.setAttribute('required', 'required');
                            nameInput.classList.remove('opacity-75');
                            if (nameInput.value === {{ $locale === 'en' ? json_encode('Anonymous') : json_encode('Anonim') }}) {
                                nameInput.value = '';
                            }
                        }
                    }
                    anon.addEventListener('change', sync);
                    sync();
                }

                // Handle reply anonymous checkboxes
                var replyCheckboxes = document.querySelectorAll('[id^="reply-anonymous-"]');
                replyCheckboxes.forEach(function(checkbox) {
                    var commentId = checkbox.id.replace('reply-anonymous-', '');
                    var replyNameInput = document.getElementById('reply-author-name-' + commentId);

                    if (replyNameInput) {
                        function syncReply() {
                            var checked = !!checkbox.checked;
                            if (checked) {
                                replyNameInput.value = {{ $locale === 'en' ? json_encode('Anonymous') : json_encode('Anonim') }};
                                replyNameInput.readOnly = true;
                                replyNameInput.removeAttribute('required');
                                replyNameInput.classList.add('opacity-75');
                            } else {
                                replyNameInput.readOnly = false;
                                replyNameInput.setAttribute('required', 'required');
                                replyNameInput.classList.remove('opacity-75');
                                if (replyNameInput.value === {{ $locale === 'en' ? json_encode('Anonymous') : json_encode('Anonim') }}) {
                                    replyNameInput.value = '';
                                }
                            }
                        }
                        checkbox.addEventListener('change', syncReply);
                        syncReply();
                    }
                });

            })();
            </script>

            @if(session('success'))
                <div class="alert alert-success mb-3" style="background: rgba(34,197,94,0.12); border-color: rgba(34,197,94,0.25); color: rgba(248,250,252,0.95);">
                    <i class="bi bi-check-circle" aria-hidden="true"></i>
                    <span class="ms-2">{{ session('success') }}</span>
                </div>
            @endif

            <div class="modal fade" id="authModal" tabindex="-1" aria-labelledby="authModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered modal-md">
                    <div class="modal-content" style="background: #0f172a; border: 1px solid rgba(255,255,255,0.10);">
                        <div class="modal-header" style="border-bottom: 1px solid rgba(255,255,255,0.08);">
                            <h5 class="modal-title text-white" id="authModalLabel">{{ $locale === 'en' ? 'Login' : 'Login' }}</h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            @if($errors->has('login'))
                                <div class="alert alert-danger" style="background: rgba(239,68,68,0.12); border-color: rgba(239,68,68,0.25); color: rgba(248,250,252,0.95);">
                                    {{ $errors->first('login') }}
                                </div>
                            @endif
                            <div class="mb-3 text-white-50">
                                {{ $locale === 'en' ? 'Login with your registered account. Admin users (rolecode: 0001) get special access to reply features.' : 'Login dengan akun terdaftar Anda. ' }}
                            </div>

                            <a class="btn btn-outline-light w-100 d-flex align-items-center justify-content-center gap-2" href="{{ route('auth.google.redirect') }}">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 48 48" aria-hidden="true">
                                    <path fill="#FFC107" d="M43.611 20.083H42V20H24v8h11.303C33.803 32.91 29.27 36 24 36c-6.627 0-12-5.373-12-12s5.373-12 12-12c3.059 0 5.842 1.154 7.957 3.043l5.657-5.657C34.52 6.053 29.493 4 24 4 12.955 4 4 12.955 4 24s8.955 20 20 20 20-8.955 20-20c0-1.341-.138-2.65-.389-3.917z"/>
                                    <path fill="#FF3D00" d="M6.306 14.691l6.571 4.819C14.655 15.108 18.961 12 24 12c3.059 0 5.842 1.154 7.957 3.043l5.657-5.657C34.52 6.053 29.493 4 24 4c-7.682 0-14.35 4.326-17.694 10.691z"/>
                                    <path fill="#4CAF50" d="M24 44c5.166 0 9.86-1.977 13.409-5.197l-6.19-5.238C29.154 35.091 26.715 36 24 36c-5.247 0-9.768-3.068-11.287-7.451l-6.52 5.025C9.505 39.556 16.227 44 24 44z"/>
                                    <path fill="#1976D2" d="M43.611 20.083H42V20H24v8h11.303c-.721 2.043-2.038 3.787-3.784 5.065l.002-.001 6.19 5.238C36.971 39.205 44 34 44 24c0-1.341-.138-2.65-.389-3.917z"/>
                                </svg>
                                <span>{{ $locale === 'en' ? 'Login with Google' : 'Login dengan Google' }}</span>
                            </a>

                            <div class="d-flex align-items-center gap-3 my-4">
                                <div class="flex-grow-1" style="height:1px; background: rgba(255,255,255,0.10);"></div>
                                <div class="text-white-50" style="font-size:.9rem">{{ $locale === 'en' ? 'or' : 'atau' }}</div>
                                <div class="flex-grow-1" style="height:1px; background: rgba(255,255,255,0.10);"></div>
                            </div>

                            <form method="POST" action="{{ route('auth.modal_login') }}" id="loginForm">
                                @csrf
                                <input type="hidden" name="redirect" value="{{ url()->current() }}">

                                <div class="mb-4">
                                    <label class="form-label text-white-50 d-flex align-items-center gap-2">
                                        <i class="bi bi-person"></i>
                                        {{ $locale === 'en' ? 'Username or Email' : 'Username atau Email' }}
                                    </label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-dark border-secondary">
                                            <i class="bi bi-envelope text-white-50"></i>
                                        </span>
                                        <input type="text"
                                               name="login"
                                               class="form-control bg-dark border-secondary text-white"
                                               style="border-left: none;"
                                               required
                                               autocomplete="username"
                                               value="{{ old('login') }}"
                                               placeholder="{{ $locale === 'en' ? 'Enter username or email' : 'Masukkan username atau email' }}"
                                               id="loginInput">
                                    </div>
                                    @error('login')
                                        <div class="invalid-feedback d-block mt-1">
                                            <i class="bi bi-exclamation-triangle me-1"></i>
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>

                                <div class="mb-4">
                                    <label class="form-label text-white-50 d-flex align-items-center gap-2">
                                        <i class="bi bi-lock"></i>
                                        {{ $locale === 'en' ? 'Password' : 'Password' }}
                                    </label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-dark border-secondary">
                                            <i class="bi bi-shield-lock text-white-50"></i>
                                        </span>
                                        <input type="password"
                                               name="password"
                                               class="form-control bg-dark border-secondary text-white"
                                               style="border-left: none; border-right: none;"
                                               required
                                               autocomplete="current-password"
                                               placeholder="{{ $locale === 'en' ? 'Enter password' : 'Masukkan password' }}"
                                               id="passwordInput">
                                        <button type="button"
                                                class="btn btn-outline-secondary bg-dark border-secondary"
                                                style="border-left: none;"
                                                id="togglePassword"
                                                title="{{ $locale === 'en' ? 'Show password' : 'Tampilkan password' }}">
                                            <i class="bi bi-eye text-white-50" id="toggleIcon"></i>
                                        </button>
                                    </div>
                                    <div class="mt-2">
                                        <div class="password-strength-meter d-none" id="strengthMeter">
                                            <div class="d-flex justify-content-between mb-1">
                                                <small class="text-white-50">{{ $locale === 'en' ? 'Password Strength' : 'Kekuatan Password' }}</small>
                                                <small class="text-white-50" id="strengthText"></small>
                                            </div>
                                            <div class="progress" style="height: 4px;">
                                                <div class="progress-bar" id="strengthBar" style="transition: width 0.3s ease;"></div>
                                            </div>
                                        </div>
                                    </div>
                                    @error('password')
                                        <div class="invalid-feedback d-block mt-1">
                                            <i class="bi bi-exclamation-triangle me-1"></i>
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>

                                <div class="d-grid gap-2">
                                    <button type="submit"
                                            class="btn btn-info btn-lg d-flex align-items-center justify-content-center gap-2"
                                            id="loginBtn">
                                        <i class="bi bi-box-arrow-in-right"></i>
                                        <span>{{ $locale === 'en' ? 'Login' : 'Login' }}</span>
                                    </button>
                                </div>
                            </form>

                            <style>
                                .input-group .form-control:focus {
                                    background-color: rgba(255, 255, 255, 0.05);
                                    border-color: #2596be;
                                    box-shadow: 0 0 0 0.2rem rgba(37, 150, 190, 0.25);
                                    color: white;
                                }

                                .input-group-text:focus,
                                .btn-outline-secondary:focus {
                                    border-color: #2596be;
                                    box-shadow: 0 0 0 0.2rem rgba(37, 150, 190, 0.25);
                                }

                                .btn-outline-secondary:hover {
                                    background-color: rgba(255, 255, 255, 0.1);
                                    border-color: #2596be;
                                }

                                .progress-bar {
                                    transition: width 0.3s ease, background-color 0.3s ease;
                                }

                                .progress-bar.weak {
                                    background-color: #dc3545;
                                }

                                .progress-bar.medium {
                                    background-color: #ffc107;
                                }

                                .progress-bar.strong {
                                    background-color: #28a745;
                                }

                                .btn-info:hover {
                                    background-color: #1a7fa0;
                                    border-color: #1a7fa0;
                                    transform: translateY(-1px);
                                    box-shadow: 0 4px 8px rgba(37, 150, 190, 0.3);
                                }

                                .form-control::placeholder {
                                    color: rgba(255, 255, 255, 0.5);
                                }
                            </style>

                            <script>
                            (function() {
                                const togglePassword = document.getElementById('togglePassword');
                                const passwordInput = document.getElementById('passwordInput');
                                const toggleIcon = document.getElementById('toggleIcon');
                                const loginInput = document.getElementById('loginInput');
                                const loginBtn = document.getElementById('loginBtn');
                                const strengthMeter = document.getElementById('strengthMeter');
                                const strengthBar = document.getElementById('strengthBar');
                                const strengthText = document.getElementById('strengthText');

                                // Toggle password visibility
                                togglePassword.addEventListener('click', function() {
                                    const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
                                    passwordInput.setAttribute('type', type);

                                    if (type === 'text') {
                                        toggleIcon.classList.remove('bi-eye');
                                        toggleIcon.classList.add('bi-eye-slash');
                                        togglePassword.setAttribute('title', '{{ $locale === 'en' ? 'Hide password' : 'Sembunyikan password' }}');
                                    } else {
                                        toggleIcon.classList.remove('bi-eye-slash');
                                        toggleIcon.classList.add('bi-eye');
                                        togglePassword.setAttribute('title', '{{ $locale === 'en' ? 'Show password' : 'Tampilkan password' }}');
                                    }
                                });

                                // Password strength checker
                                function checkPasswordStrength(password) {
                                    let strength = 0;
                                    let feedback = '';

                                    if (password.length >= 8) strength++;
                                    if (password.length >= 12) strength++;
                                    if (/[a-z]/.test(password) && /[A-Z]/.test(password)) strength++;
                                    if (/[0-9]/.test(password)) strength++;
                                    if (/[^a-zA-Z0-9]/.test(password)) strength++;

                                    if (strength <= 2) {
                                        feedback = '{{ $locale === 'en' ? 'Weak' : 'Lemah' }}';
                                        strengthBar.className = 'progress-bar weak';
                                    } else if (strength <= 3) {
                                        feedback = '{{ $locale === 'en' ? 'Medium' : 'Sedang' }}';
                                        strengthBar.className = 'progress-bar medium';
                                    } else {
                                        feedback = '{{ $locale === 'en' ? 'Strong' : 'Kuat' }}';
                                        strengthBar.className = 'progress-bar strong';
                                    }

                                    return { strength: (strength / 5) * 100, feedback };
                                }

                                passwordInput.addEventListener('input', function() {
                                    const password = this.value;

                                    if (password.length > 0) {
                                        strengthMeter.classList.remove('d-none');
                                        const result = checkPasswordStrength(password);
                                        strengthBar.style.width = result.strength + '%';
                                        strengthText.textContent = result.feedback;
                                    } else {
                                        strengthMeter.classList.add('d-none');
                                    }
                                });

                                // Form validation
                                loginInput.addEventListener('input', function() {
                                    this.classList.remove('is-invalid');
                                });

                                passwordInput.addEventListener('input', function() {
                                    this.classList.remove('is-invalid');
                                });

                                // Loading state on submit
                                loginBtn.addEventListener('click', function() {
                                    const form = document.getElementById('loginForm');
                                    const isValid = form.checkValidity();

                                    if (!isValid) {
                                        form.reportValidity();
                                        return;
                                    }

                                    // Show loading state
                                    this.disabled = true;
                                    this.innerHTML = `
                                        <span class="spinner-border spinner-border-sm me-2" role="status"></span>
                                        <span>{{ $locale === 'en' ? 'Logging in...' : 'Sedang login...' }}</span>
                                    `;

                                    // Submit form
                                    form.submit();
                                });
                            })();
                            </script>
                        </div>
                    </div>
                </div>
            </div>

            @if($errors->has('login'))
                <script>
                document.addEventListener('DOMContentLoaded', function () {
                    if (typeof bootstrap === 'undefined') return;
                    var el = document.getElementById('authModal');
                    if (!el) return;
                    (new bootstrap.Modal(el)).show();
                });
                </script>
            @endif

            <aside class="col-lg-4 articles-aside" data-aos="fade-left" data-aos-delay="150">
                <div class="articles-aside-sticky" id="articles-aside-realtime">
                    @if($articleCategories->isNotEmpty())
                        <div class="articles-aside-block mb-4" id="aside-categories-block">
                            <h4 class="articles-aside-title">{{ __('messages.articles_page.aside_categories') }}</h4>
                            <ul class="articles-aside-categories list-unstyled mb-0" id="aside-categories-list">
                                @foreach($articleCategories as $cat)
                                    <li><a href="{{ route('articles') }}?category={{ $cat->slug }}" class="articles-aside-category-link">{{ $cat->name }} <span class="count">({{ $cat->articles_count ?? 0 }})</span></a></li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    @if($asideArticles->isNotEmpty())
                        <div class="articles-aside-block articles-aside-block--bordered" id="aside-articles-block">
                            <h4 class="articles-aside-title">{{ __('messages.articles_page.aside_other_articles') }}</h4>
                            <ul class="articles-aside-list list-unstyled mb-0" id="aside-articles-list">
                                @foreach($asideArticles as $item)
                                    @php
                                        $itemUrl = route('articles.show', $item);
                                        $itemDate = $item->published_at instanceof \Carbon\Carbon
                                            ? $item->published_at->translatedFormat('d M Y')
                                            : (is_string($item->published_at ?? null) ? $item->published_at : '');
                                    @endphp
                                    <li class="articles-aside-list-item">
                                        <a href="{{ $itemUrl }}" class="articles-aside-list-link">{{ Str::limit($item->title, 55) }}</a>
                                        @if($itemDate)<span class="articles-aside-list-date">{{ $itemDate }}</span>@endif
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                </div>
                @if($articleCategories->isNotEmpty() || $asideArticles->isNotEmpty())
                @php
                    $asideCategoriesData = $articleCategories->map(function ($c) {
                        return ['name' => $c->name, 'slug' => $c->slug, 'count' => $c->articles_count ?? 0];
                    })->values()->all();
                    $asideArticlesData = $asideArticles->map(function ($item) {
                        $itemUrl = route('articles.show', $item);
                        $itemDate = $item->published_at instanceof \Carbon\Carbon
                            ? $item->published_at->translatedFormat('d M Y')
                            : (is_string($item->published_at ?? null) ? $item->published_at : '');
                        return ['title' => Str::limit($item->title, 55), 'url' => $itemUrl, 'date' => $itemDate];
                    })->values()->all();
                @endphp
                <script>
                (function() {
                    var categoriesData = @json($asideCategoriesData);
                    var articlesData = @json($asideArticlesData);
                    var articlesUrl = @json(route('articles'));
                    var categoriesLabel = @json(__('messages.articles_page.aside_categories'));
                    var otherArticlesLabel = @json(__('messages.articles_page.aside_other_articles'));

                    function shuffleArray(arr) {
                        var a = arr.slice();
                        for (var i = a.length - 1; i > 0; i--) {
                            var j = Math.floor(Math.random() * (i + 1));
                            var t = a[i]; a[i] = a[j]; a[j] = t;
                        }
                        return a;
                    }

                    function renderCategories() {
                        var list = document.getElementById('aside-categories-list');
                        if (!list || !categoriesData.length) return;
                        var shuffled = shuffleArray(categoriesData);
                        list.innerHTML = shuffled.map(function(c) {
                            return '<li><a href="' + articlesUrl + '?category=' + encodeURIComponent(c.slug) + '" class="articles-aside-category-link">' + escapeHtml(c.name) + ' <span class="count">(' + c.count + ')</span></a></li>';
                        }).join('');
                    }

                    function renderArticles() {
                        var list = document.getElementById('aside-articles-list');
                        if (!list || !articlesData.length) return;
                        var shuffled = shuffleArray(articlesData);
                        list.innerHTML = shuffled.map(function(a) {
                            var datePart = a.date ? '<span class="articles-aside-list-date">' + escapeHtml(a.date) + '</span>' : '';
                            return '<li class="articles-aside-list-item"><a href="' + escapeHtml(a.url) + '" class="articles-aside-list-link">' + escapeHtml(a.title) + '</a>' + datePart + '</li>';
                        }).join('');
                    }

                    function escapeHtml(s) {
                        if (!s) return '';
                        var div = document.createElement('div');
                        div.textContent = s;
                        return div.innerHTML;
                    }

                    function refreshAside() {
                        renderCategories();
                        renderArticles();
                    }

                    refreshAside();
                    setInterval(refreshAside, 60000);
                })();
                </script>
                @endif
            </aside>
        </div>
    </div>
</section>

<script>
(function() {
    var wrap = document.querySelector('[data-readmore]');
    if (!wrap) return;
    var content = document.getElementById('article-body-content');
    var overlay = wrap.querySelector('.article-detail-readmore-overlay');
    var btn = wrap.querySelector('[data-readmore-trigger]');
    var textSpan = wrap.querySelector('.article-detail-readmore-text');
    if (!content || !btn) return;
    var collapsedHeight = 280;
    var expanded = false;
    function checkHeight() {
        content.style.maxHeight = '';
        var full = content.scrollHeight;
        if (full <= collapsedHeight) {
            wrap.classList.add('article-detail-content-wrap--short');
            content.style.maxHeight = 'none';
            if (overlay) overlay.style.display = 'none';
            btn.style.display = 'none';
            return;
        }
        wrap.classList.remove('article-detail-content-wrap--short');
        if (overlay) overlay.style.display = '';
        btn.style.display = '';
        content.style.maxHeight = expanded ? 'none' : collapsedHeight + 'px';
    }
    btn.addEventListener('click', function() {
        expanded = !expanded;
        wrap.classList.toggle('article-detail-content-wrap--expanded', expanded);
        content.style.maxHeight = expanded ? 'none' : collapsedHeight + 'px';
        btn.setAttribute('aria-expanded', expanded ? 'true' : 'false');
        textSpan.textContent = expanded ? {!! json_encode(__('messages.articles_page.read_less')) !!} : {!! json_encode(__('messages.articles_page.read_more')) !!};
    });
    checkHeight();
    if (typeof window.ResizeObserver !== 'undefined') {
        var ro = new ResizeObserver(checkHeight);
        ro.observe(content);
    }
})();
</script>
@include('page.client')
