<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="color-scheme" content="light dark">
    <title>{{ __('messages.feedback.confirmation_title') }}</title>
    <style>
        :root { color-scheme: light dark; }
        body { margin: 0; padding: 0; -webkit-font-smoothing: antialiased; }
        table { border-collapse: collapse; mso-table-lspace: 0pt; mso-table-rspace: 0pt; }
        img { border: 0; height: auto; line-height: 100%; outline: none; text-decoration: none; -ms-interpolation-mode: bicubic; }
        @media only screen and (max-width: 600px) {
            .wrapper { width: 100% !important; padding: 16px !important; }
            .card { padding: 28px 20px !important; border-radius: 16px !important; }
            .heading { font-size: 22px !important; line-height: 1.3 !important; }
            .subheading { font-size: 18px !important; }
            .body-text { font-size: 15px !important; line-height: 1.6 !important; }
            .info-box { padding: 16px !important; }
            .logo { max-width: 140px !important; }
            .btn { padding: 14px 28px !important; font-size: 15px !important; }
        }
    </style>
</head>
<body style="margin: 0; padding: 0; font-family: 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif; background-color: #f4f6f9;">
    <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%" style="background-color: #f4f6f9;">
        <tr>
            <td align="center" style="padding: 40px 20px;">
                <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%" style="max-width: 560px;" class="wrapper">
                    {{-- Logo --}}
                    <tr>
                        <td align="center" style="padding-bottom: 32px;">
                            <img src="{{ config('app.url') }}/assets/img/mockup-3.png" alt="{{ config('app.brand') }}" class="logo" style="max-width: 180px; height: auto; display: block;" />
                        </td>
                    </tr>
                    {{-- Main Card --}}
                    <tr>
                        <td class="card" style="background-color: #ffffff; border-radius: 20px; box-shadow: 0 4px 24px rgba(0,0,0,0.08); overflow: hidden;">
                            <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%">
                                {{-- Accent Bar --}}
                                <tr>
                                    <td style="height: 4px; background: linear-gradient(90deg, #2596be, #2ea8d4);"></td>
                                </tr>
                                {{-- Content --}}
                                <tr>
                                    <td style="padding: 36px 32px;">
                                        {{-- Greeting --}}
                                        <p style="margin: 0 0 8px; font-size: 14px; font-weight: 600; color: #2596be; text-transform: uppercase; letter-spacing: 0.08em;">
                                            {{ __('messages.feedback.confirmation_badge') }}
                                        </p>
                                        <h1 class="heading" style="margin: 0 0 20px; font-size: 26px; font-weight: 700; color: #1a1a1f; line-height: 1.3;">
                                            {{ __('messages.feedback.confirmation_greeting', ['name' => $senderName]) }}
                                        </h1>
                                        <p class="body-text" style="margin: 0 0 24px; font-size: 16px; line-height: 1.7; color: #4a4a52;">
                                            {{ __('messages.feedback.confirmation_message') }}
                                        </p>
                                        {{-- Info Box --}}
                                        <div class="info-box" style="padding: 20px; background-color: #f8fafc; border-radius: 12px; border: 1px solid #e8ecf0; margin-bottom: 28px;">
                                            <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%">
                                                <tr>
                                                    <td style="padding-bottom: 8px;">
                                                        <span style="font-size: 11px; font-weight: 600; color: #6b7280; text-transform: uppercase; letter-spacing: 0.5px;">{{ __('messages.feedback.ticket_number') }}</span>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td style="padding-bottom: 16px;">
                                                        <span style="font-size: 20px; font-weight: 700; color: #2596be;">#{{ $ticketNumber }}</span>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td style="padding-bottom: 8px;">
                                                        <span style="font-size: 11px; font-weight: 600; color: #6b7280; text-transform: uppercase; letter-spacing: 0.5px;">{{ __('messages.feedback.form_subject') }}</span>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>
                                                        <span style="font-size: 15px; font-weight: 500; color: #1a1a1f;">{{ $subjectLine }}</span>
                                                    </td>
                                                </tr>
                                            </table>
                                        </div>
                                        <p class="body-text" style="margin: 0 0 24px; font-size: 15px; line-height: 1.7; color: #4a4a52;">
                                            {{ __('messages.feedback.confirmation_closing') }}
                                        </p>
                                        {{-- CTA --}}
                                        <table role="presentation" cellspacing="0" cellpadding="0" border="0">
                                            <tr>
                                                <td>
                                                    <a href="mailto:{{ config('app.email') }}" class="btn" style="display: inline-block; padding: 14px 32px; background: linear-gradient(135deg, #2596be, #2ea8d4); color: #ffffff; font-size: 15px; font-weight: 600; text-decoration: none; border-radius: 12px; box-shadow: 0 4px 14px rgba(37,150,190,0.35);">
                                                        {{ __('messages.feedback.confirmation_cta') }}
                                                    </a>
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                    {{-- Footer --}}
                    <tr>
                        <td align="center" style="padding-top: 32px;">
                            <p style="margin: 0; font-size: 13px; color: #6b7280; line-height: 1.5;">
                                {{ config('app.brand') }}
                            </p>
                            <p style="margin: 6px 0 0; font-size: 12px; color: #9ca3af;">
                                {{ config('app.address') }}
                            </p>
                            <p style="margin: 4px 0 0; font-size: 12px;">
                                <a href="mailto:{{ config('app.email') }}" style="color: #2596be; text-decoration: none;">{{ config('app.email') }}</a>
                            </p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
