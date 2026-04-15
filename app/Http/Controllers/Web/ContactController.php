<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Mail\ContactConfirmationMail;
use App\Mail\ContactFormMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\ValidationException;

class ContactController extends Controller
{
    public function submit(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email'],
            'phone' => ['nullable', 'string', 'max:50'],
            'subject' => ['required', 'string', 'max:255'],
            'message' => ['required', 'string', 'max:5000'],
        ], [
            'name.required' => __('validation.required', ['attribute' => __('messages.page_contact.form_name')]),
            'email.required' => __('validation.required', ['attribute' => __('messages.page_contact.form_email')]),
            'email.email' => __('validation.email'),
            'subject.required' => __('validation.required', ['attribute' => __('messages.page_contact.form_subject')]),
            'message.required' => __('validation.required', ['attribute' => __('messages.page_contact.form_message')]),
        ]);

        $recipients = config('mail.contact_to', [config('app.email')]);
        if (empty($recipients)) {
            $recipients = [config('app.email')];
        }

        $ccRecipients = [
            'hello@abifateknikindonesia.com',
            'admin@abifateknikindonesia.com',
            'heru@abifateknikindonesia.com',
            'ibansyah@abifateknikindonesia.com',
            'ishaq@abifateknikindonesia.com',
            'nugraha@abifateknikindonesia.com',
            'sales@abifateknikindonesia.com',
            'admin@abi-fa.net',
        ];
        $ccRecipients = array_values(array_unique(array_filter($ccRecipients)));

        try {
            Mail::to($recipients)->send(new ContactFormMail(
                senderName: $validated['name'],
                senderEmail: $validated['email'],
                senderPhone: $validated['phone'] ?? null,
                subjectLine: $validated['subject'],
                messageBody: $validated['message'],
                ccRecipients: $ccRecipients,
            ));

            // Send confirmation to sender (different design, formal message)
            Mail::to($validated['email'])->send(new ContactConfirmationMail(
                senderName: $validated['name'],
                subjectLine: $validated['subject'],
                ccRecipients: $ccRecipients,
            ));
        } catch (\Exception $e) {
            report($e);
            if ($request->ajax() || $request->wantsJson() || $request->header('X-Requested-With') === 'XMLHttpRequest') {
                return response(__('messages.page_contact.form_error'), 500);
            }
            throw ValidationException::withMessages(['message' => [__('messages.page_contact.form_error')]]);
        }

        if ($request->ajax() || $request->wantsJson() || $request->header('X-Requested-With') === 'XMLHttpRequest') {
            return response('OK', 200);
        }

        return back()->with('success', __('messages.page_contact.form_sent'));
    }
}
