<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="color-scheme" content="light dark">
    <title>{{ config('app.brand') }} - {{ __('messages.testimonial.email_subject') }}</title>
    <style>
        @media (prefers-color-scheme: dark) {
            .email-bg { background-color: #0d0d0d !important; }
            .email-card { background-color: #1e1e1e !important; border-color: #333 !important; }
            .email-heading { color: #fff !important; }
            .email-text { color: #ccc !important; }
            .email-value-box { background-color: #2a2a2a !important; border-color: #404040 !important; }
            .email-value-text { color: #fff !important; }
            .email-star { color: #e59d02 !important; }
        }
        @media (max-width: 600px) {
            .email-container { padding: 16px !important; }
            .email-card { padding: 20px !important; }
        }
    </style>
</head>
<body style="margin: 0; padding: 0; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; background-color: #f5f5f5;">
    <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%" class="email-bg" style="background-color: #f5f5f5;">
        <tr>
            <td align="center" style="padding: 40px 20px;">
                <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%" style="max-width: 600px;" class="email-container">
                    <tr>
                        <td align="center" style="padding-bottom: 24px;">
                            <span style="padding: 12px 20px; background-color: #e59d02; border-radius: 10px; font-size: 16px; font-weight: 700; color: #1a1a1a;">{{ config('app.brand') }}</span>
                        </td>
                    </tr>
                    <tr>
                        <td class="email-card" style="background-color: #fff; border-radius: 16px; border: 1px solid #e8e8e8; padding: 32px;">
                            <h1 class="email-heading" style="margin: 0 0 24px; font-size: 22px; color: #1a1a1a;">{{ __('messages.testimonial.email_subject') }}</h1>
                            <table role="presentation" cellspacing="0" cellpadding="0" width="100%">
                                <tr>
                                    <td style="padding-bottom: 8px;"><span style="font-size: 12px; color: #888; text-transform: uppercase;">{{ __('messages.testimonial.name') }}</span></td>
                                </tr>
                                <tr>
                                    <td style="padding-bottom: 20px;"><span class="email-value-text" style="font-size: 16px; font-weight: 600; color: #1a1a1a;">{{ $testimonial->name }}</span></td>
                                </tr>
                                <tr>
                                    <td style="padding-bottom: 8px;"><span style="font-size: 12px; color: #888;">{{ __('messages.testimonial.email') }}</span></td>
                                </tr>
                                <tr>
                                    <td style="padding-bottom: 20px;"><a href="mailto:{{ $testimonial->email }}" style="color: #e59d02; text-decoration: none;">{{ $testimonial->email }}</a></td>
                                </tr>
                                @if($testimonial->company)
                                <tr>
                                    <td style="padding-bottom: 8px;"><span style="font-size: 12px; color: #888;">{{ __('messages.testimonial.company') }}</span></td>
                                </tr>
                                <tr>
                                    <td style="padding-bottom: 20px;"><span class="email-value-text" style="color: #1a1a1a;">{{ $testimonial->company }}</span></td>
                                </tr>
                                @endif
                                @if($testimonial->position)
                                <tr>
                                    <td style="padding-bottom: 8px;"><span style="font-size: 12px; color: #888;">{{ __('messages.testimonial.position') }}</span></td>
                                </tr>
                                <tr>
                                    <td style="padding-bottom: 20px;"><span class="email-value-text" style="color: #1a1a1a;">{{ $testimonial->position }}</span></td>
                                </tr>
                                @endif
                                <tr>
                                    <td style="padding-bottom: 8px;"><span style="font-size: 12px; color: #888;">{{ __('messages.testimonial.rating') }}</span></td>
                                </tr>
                                <tr>
                                    <td style="padding-bottom: 20px;">
                                        <span class="email-star" style="color: #e59d02; font-size: 18px;">
                                            @for($i = 1; $i <= 5; $i++)
                                                {{ $i <= $testimonial->rating ? '★' : '☆' }}
                                            @endfor
                                        </span>
                                        <span style="margin-left: 8px; color: #666;">({{ $testimonial->rating }}/5)</span>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="padding-bottom: 8px;"><span style="font-size: 12px; color: #888;">{{ __('messages.testimonial.message') }}</span></td>
                                </tr>
                                <tr>
                                    <td>
                                        <div class="email-value-box" style="padding: 16px; background-color: #f9f9f9; border-radius: 10px; border: 1px solid #eee;">
                                            <span class="email-value-text" style="font-size: 15px; line-height: 1.6; color: #1a1a1a; white-space: pre-wrap;">{{ $testimonial->message }}</span>
                                        </div>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                    <tr>
                        <td align="center" style="padding-top: 24px;">
                            <p style="margin: 0; font-size: 12px; color: #999;">{{ config('app.brand') }}</p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
