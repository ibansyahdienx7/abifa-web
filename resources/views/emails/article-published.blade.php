<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ __('messages.articles_page.new_article_subject', ['title' => $article->title]) }}</title>
    <style>
        body { margin: 0; padding: 0; font-family: 'Segoe UI', Roboto, Arial, sans-serif; background-color: #f4f6f9; }
        table { border-collapse: collapse; width: 100%; }
        .wrapper { max-width: 560px; margin: 0 auto; padding: 40px 20px; }
        .card { background: #fff; border-radius: 20px; box-shadow: 0 4px 24px rgba(0,0,0,0.08); overflow: hidden; }
        .accent-bar { height: 4px; background: linear-gradient(90deg, #2596be, #2ea8d4); }
        .content { padding: 32px; }
        .badge { font-size: 12px; font-weight: 600; color: #2596be; text-transform: uppercase; letter-spacing: 0.08em; margin-bottom: 8px; }
        .title { font-size: 22px; font-weight: 700; color: #1a1a1f; margin: 0 0 12px; line-height: 1.3; }
        .excerpt { font-size: 15px; color: #4a4a52; line-height: 1.6; margin: 0 0 24px; }
        .btn { display: inline-block; padding: 14px 28px; background: linear-gradient(135deg, #2596be, #2ea8d4); color: #fff !important; font-size: 15px; font-weight: 600; text-decoration: none; border-radius: 12px; }
        .footer { text-align: center; padding-top: 24px; font-size: 13px; color: #6b7280; }
    </style>
</head>
<body>
    <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%" style="background-color: #f4f6f9;">
        <tr>
            <td class="wrapper">
                <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%" class="card">
                    <tr><td class="accent-bar"></td></tr>
                    <tr>
                        <td class="content">
                            <p class="badge">{{ config('app.brand') }} — {{ __('messages.articles_page.title') }}</p>
                            <h1 class="title">{{ $article->title }}</h1>
                            @if($article->excerpt)
                                <p class="excerpt">{{ Str::limit($article->excerpt, 200) }}</p>
                            @endif
                            <a href="{{ route('articles.show', $article) }}" class="btn">{{ __('messages.articles_page.read_more') }}</a>
                        </td>
                    </tr>
                </table>
                <p class="footer">{{ config('app.brand') }}</p>
            </td>
        </tr>
    </table>
</body>
</html>
