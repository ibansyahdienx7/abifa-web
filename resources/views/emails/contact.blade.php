<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="color-scheme" content="light dark">
    <meta name="supported-color-schemes" content="light dark">
    <title>{{ config('app.brand') }} - {{ __('messages.contact.form_title') }}</title>
    <!--[if mso]>
    <noscript>
        <xml>
            <o:OfficeDocumentSettings>
                <o:PixelsPerInch>96</o:PixelsPerInch>
            </o:OfficeDocumentSettings>
        </xml>
    </noscript>
    <![endif]-->
    <style>
        :root { color-scheme: light dark; }
        /* Dark mode: solid colors for visibility in both themes */
        @media (prefers-color-scheme: dark) {
            .email-bg { background-color: #0d0d0d !important; }
            .email-card { background-color: #1e1e1e !important; border: 1px solid #333333 !important; }
            .email-heading { color: #ffffff !important; }
            .email-text { color: #cccccc !important; }
            .email-label { color: #999999 !important; }
            .email-value-box { background-color: #2a2a2a !important; border: 1px solid #404040 !important; }
            .email-value-text { color: #ffffff !important; }
            .email-accent-bg { background-color: #e59d02 !important; }
            .email-accent-text { color: #1a1a1a !important; }
            .email-footer { color: #888888 !important; }
            .email-link { color: #e59d02 !important; }
        }
        @media only screen and (max-width: 600px) {
            .email-container { width: 100% !important; padding: 16px !important; }
            .email-card { padding: 24px 20px !important; }
            .email-heading { font-size: 22px !important; }
            .email-label { font-size: 11px !important; }
            .email-value-box { padding: 12px 14px !important; }
            .email-value-text { font-size: 14px !important; }
        }
    </style>
</head>
<body style="margin: 0; padding: 0; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif; background-color: #f5f5f5; -webkit-font-smoothing: antialiased;">
    <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%" class="email-bg" style="background-color: #f5f5f5;">
        <tr>
            <td align="center" style="padding: 40px 20px;">
                <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%" style="max-width: 600px;" class="email-container">
                    {{-- Header --}}
                    <tr>
                        <td align="center" style="padding-bottom: 32px;">
                            <table role="presentation" cellspacing="0" cellpadding="0" border="0" align="center">
                                <tr>
                                    <td class="email-accent-bg" style="padding: 16px 24px; background-color: #e59d02; border-radius: 12px;">
                                        <span class="email-accent-text" style="font-size: 18px; font-weight: 700; color: #1a1a1a;">{{ config('app.brand') }}</span>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                    {{-- Card --}}
                    <tr>
                        <td class="email-card" style="background-color: #ffffff; border-radius: 16px; border: 1px solid #e8e8e8; box-shadow: 0 4px 24px rgba(0,0,0,0.06); overflow: hidden;">
                            <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%">
                                {{-- Card Header --}}
                                <tr>
                                    <td style="padding: 32px 32px 24px; border-bottom: 1px solid #eee;">
                                        <h1 class="email-heading" style="margin: 0; font-size: 24px; font-weight: 700; color: #1a1a1a; line-height: 1.3;">
                                            {{ __('messages.contact.form_title') }}
                                        </h1>
                                        <p class="email-text" style="margin: 8px 0 0; font-size: 14px; color: #555555; line-height: 1.5;">
                                            {{ __('messages.contact.form_desc') }}
                                        </p>
                                    </td>
                                </tr>
                                {{-- Card Body --}}
                                <tr>
                                    <td style="padding: 28px 32px 32px;">
                                        <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%">
                                            {{-- Name --}}
                                            <tr>
                                                <td style="padding-bottom: 6px;">
                                                    <span class="email-label" style="font-size: 12px; font-weight: 600; color: #888888; text-transform: uppercase; letter-spacing: 0.5px;">{{ __('messages.page_contact.form_name') }}</span>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style="padding-bottom: 20px;">
                                                    <div class="email-value-box" style="padding: 14px 16px; background-color: #f9f9f9; border-radius: 10px; border: 1px solid #eee;">
                                                        <span class="email-value-text" style="font-size: 15px; color: #1a1a1a; font-weight: 500;">{{ $senderName }}</span>
                                                    </div>
                                                </td>
                                            </tr>
                                            {{-- Email --}}
                                            <tr>
                                                <td style="padding-bottom: 6px;">
                                                    <span class="email-label" style="font-size: 12px; font-weight: 600; color: #888888; text-transform: uppercase; letter-spacing: 0.5px;">{{ __('messages.page_contact.form_email') }}</span>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style="padding-bottom: 20px;">
                                                    <a href="mailto:{{ $senderEmail }}" class="email-link" style="color: #e59d02; text-decoration: none; font-size: 15px; font-weight: 500;">{{ $senderEmail }}</a>
                                                </td>
                                            </tr>
                                            @if($senderPhone)
                                            {{-- Phone --}}
                                            <tr>
                                                <td style="padding-bottom: 6px;">
                                                    <span class="email-label" style="font-size: 12px; font-weight: 600; color: #888888; text-transform: uppercase; letter-spacing: 0.5px;">{{ __('messages.page_contact.form_phone') }}</span>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style="padding-bottom: 20px;">
                                                    <a href="tel:{{ $senderPhone }}" class="email-value-text" style="color: #1a1a1a; text-decoration: none; font-size: 15px; font-weight: 500;">{{ $senderPhone }}</a>
                                                </td>
                                            </tr>
                                            @endif
                                            {{-- Subject --}}
                                            <tr>
                                                <td style="padding-bottom: 6px;">
                                                    <span class="email-label" style="font-size: 12px; font-weight: 600; color: #888888; text-transform: uppercase; letter-spacing: 0.5px;">{{ __('messages.page_contact.form_subject') }}</span>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style="padding-bottom: 20px;">
                                                    <div class="email-value-box" style="padding: 14px 16px; background-color: #f9f9f9; border-radius: 10px; border: 1px solid #eee;">
                                                        <span class="email-value-text" style="font-size: 15px; color: #1a1a1a; font-weight: 500;">{{ $subjectLine }}</span>
                                                    </div>
                                                </td>
                                            </tr>
                                            {{-- Message --}}
                                            <tr>
                                                <td style="padding-bottom: 6px;">
                                                    <span class="email-label" style="font-size: 12px; font-weight: 600; color: #888888; text-transform: uppercase; letter-spacing: 0.5px;">{{ __('messages.page_contact.form_message') }}</span>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>
                                                    <div class="email-value-box email-value-text" style="padding: 16px; background-color: #f9f9f9; border-radius: 10px; border: 1px solid #eee; font-size: 15px; line-height: 1.6; color: #1a1a1a;">{!! $messageBody !!}</div>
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
                            <p class="email-footer" style="margin: 0; font-size: 12px; color: #999999; line-height: 1.5;">
                                {{ config('app.brand') }} · {{ config('app.address') }}
                            </p>
                            <p style="margin: 4px 0 0; font-size: 12px;">
                                <a href="mailto:{{ config('app.email') }}" class="email-link" style="color: #e59d02; text-decoration: none;">{{ config('app.email') }}</a>
                            </p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
