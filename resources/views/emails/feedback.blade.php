<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="color-scheme" content="light dark">
    <title>{{ config('app.brand') }} - Feedback #{{ $ticketNumber }}</title>
    <style>
        :root { color-scheme: light dark; }
        @media (prefers-color-scheme: dark) {
            .email-bg { background-color: #0a0a0c !important; }
            .email-card { background-color: #141418 !important; border: 1px solid #2a2a30 !important; }
            .email-heading { color: #ffffff !important; }
            .email-text { color: #e8e8ec !important; }
            .email-label { color: #999999 !important; }
            .email-value-box { background-color: #1a1a20 !important; border: 1px solid #2a2a30 !important; }
            .email-value-text { color: #ffffff !important; }
            .email-accent { background: linear-gradient(135deg, #2596be, #1e7a9a) !important; color: #ffffff !important; }
            .email-priority { border-color: #2596be !important; }
            .email-footer { color: #888888 !important; }
        }
        @media only screen and (max-width: 600px) {
            .email-container { width: 100% !important; padding: 16px !important; }
            .email-card { padding: 24px 20px !important; }
            .email-heading { font-size: 22px !important; }
            .email-logo { max-width: 160px !important; }
        }
    </style>
</head>
<body style="margin: 0; padding: 0; font-family: 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif; background-color: #0a0a0c; -webkit-font-smoothing: antialiased;">
    <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%" class="email-bg" style="background-color: #0a0a0c;">
        <tr>
            <td align="center" style="padding: 40px 20px;">
                <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%" style="max-width: 600px;" class="email-container">
                    {{-- Logo Header --}}
                    <tr>
                        <td align="center" style="padding-bottom: 32px;">
                            <img src="{{ config('app.url') }}/assets/img/mockup-3.png" alt="{{ config('app.brand') }}" class="email-logo" style="max-width: 200px; height: auto; display: block;" />
                        </td>
                    </tr>
                    {{-- Card --}}
                    <tr>
                        <td class="email-card" style="background-color: #141418; border-radius: 16px; border: 1px solid rgba(255,255,255,0.08); box-shadow: 0 8px 32px rgba(0,0,0,0.3); overflow: hidden;">
                            <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%">
                                {{-- Card Header --}}
                                <tr>
                                    <td style="padding: 28px 32px; border-bottom: 1px solid rgba(255,255,255,0.08);">
                                        <div class="email-accent" style="display: inline-block; padding: 6px 14px; background: linear-gradient(135deg, #2596be, #1e7a9a); color: #fff; font-size: 11px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.1em; border-radius: 8px; margin-bottom: 12px;">
                                            {{ __('messages.feedback.email_badge') }}
                                        </div>
                                        <h1 class="email-heading" style="margin: 0 0 4px; font-size: 24px; font-weight: 700; color: #ffffff; line-height: 1.3;">
                                            {{ $subjectLine }}
                                        </h1>
                                        <p class="email-text" style="margin: 0; font-size: 14px; color: #999;">
                                            {{ __('messages.feedback.ticket_number') }}: <strong style="color: #2596be;">#{{ $ticketNumber }}</strong>
                                        </p>
                                    </td>
                                </tr>
                                {{-- Card Body --}}
                                <tr>
                                    <td style="padding: 28px 32px;">
                                        <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%">
                                            <tr>
                                                <td style="padding-bottom: 6px;">
                                                    <span class="email-label" style="font-size: 11px; font-weight: 600; color: #888; text-transform: uppercase; letter-spacing: 0.5px;">{{ __('messages.feedback.form_name') }}</span>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style="padding-bottom: 20px;">
                                                    <div class="email-value-box" style="padding: 14px 16px; background-color: #1a1a20; border-radius: 10px; border: 1px solid rgba(255,255,255,0.06);">
                                                        <span class="email-value-text" style="font-size: 15px; color: #fff; font-weight: 500;">{{ $senderName }}</span>
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style="padding-bottom: 6px;">
                                                    <span class="email-label" style="font-size: 11px; font-weight: 600; color: #888; text-transform: uppercase; letter-spacing: 0.5px;">{{ __('messages.feedback.form_email') }}</span>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style="padding-bottom: 20px;">
                                                    <a href="mailto:{{ $senderEmail }}" style="color: #2596be; text-decoration: none; font-size: 15px; font-weight: 500;">{{ $senderEmail }}</a>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style="padding-bottom: 6px;">
                                                    <span class="email-label" style="font-size: 11px; font-weight: 600; color: #888; text-transform: uppercase; letter-spacing: 0.5px;">{{ __('messages.feedback.form_priority') }}</span>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style="padding-bottom: 20px;">
                                                    <span class="email-priority" style="display: inline-block; padding: 6px 12px; border: 1px solid #2596be; border-radius: 8px; font-size: 13px; font-weight: 600; color: #2596be; text-transform: capitalize;">{{ $priority }}</span>
                                                </td>
                                            </tr>
                                            @if($description)
                                            <tr>
                                                <td style="padding-bottom: 6px;">
                                                    <span class="email-label" style="font-size: 11px; font-weight: 600; color: #888; text-transform: uppercase; letter-spacing: 0.5px;">{{ __('messages.feedback.form_description') }}</span>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style="padding-bottom: 20px;">
                                                    <div class="email-value-box" style="padding: 16px; background-color: #1a1a20; border-radius: 10px; border: 1px solid rgba(255,255,255,0.06); white-space: pre-wrap; font-size: 14px; line-height: 1.6; color: #e8e8ec;">{{ $description }}</div>
                                                </td>
                                            </tr>
                                            @endif
                                            @if(count($uploadedFiles) > 0)
                                            <tr>
                                                <td style="padding-bottom: 6px;">
                                                    <span class="email-label" style="font-size: 11px; font-weight: 600; color: #888; text-transform: uppercase; letter-spacing: 0.5px;">{{ __('messages.feedback.attachments') }}</span>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>
                                                    <div style="padding: 12px 16px; background-color: #1a1a20; border-radius: 10px; border: 1px solid rgba(255,255,255,0.06);">
                                                        @foreach($uploadedFiles as $att)
                                                        <p style="margin: 0 0 4px; font-size: 13px; color: #e8e8ec;">• {{ $att['filename'] }}</p>
                                                        @endforeach
                                                    </div>
                                                </td>
                                            </tr>
                                            @endif
                                        </table>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                    {{-- Footer --}}
                    <tr>
                        <td align="center" style="padding-top: 32px;">
                            <p class="email-footer" style="margin: 0; font-size: 12px; color: #666; line-height: 1.5;">
                                {{ config('app.brand') }} · {{ config('app.address') }}
                            </p>
                            <p style="margin: 6px 0 0; font-size: 12px;">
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
