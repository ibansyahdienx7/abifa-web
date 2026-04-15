<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Mail\TestimonialNotificationMail;
use App\Models\Testimonial;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\ValidationException;

class TestimonialController extends Controller
{
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email'],
            'company' => ['nullable', 'string', 'max:255'],
            'position' => ['nullable', 'string', 'max:255'],
            'rating' => ['required', 'numeric', 'min:0.5', 'max:5', 'in:0.5,1,1.5,2,2.5,3,3.5,4,4.5,5'],
            'message' => ['required', 'string', 'max:2000'],
        ], [
            'name.required' => __('validation.required', ['attribute' => __('messages.testimonial.name')]),
            'email.required' => __('validation.required', ['attribute' => __('messages.testimonial.email')]),
            'rating.required' => __('validation.required', ['attribute' => __('messages.testimonial.rating')]),
            'message.required' => __('validation.required', ['attribute' => __('messages.testimonial.message')]),
        ]);
        } catch (ValidationException $e) {
            if ($request->ajax() || $request->wantsJson() || $request->header('X-Requested-With') === 'XMLHttpRequest') {
                $msg = collect($e->errors())->flatten()->first();
                return response($msg, 422);
            }
            throw $e;
        }

        $testimonial = Testimonial::create([
            ...$validated,
            'status' => 'pending',
        ]);

        $recipients = config('mail.contact_to', [config('app.email')]);
        if (empty($recipients)) {
            $recipients = [config('app.email')];
        }

        try {
            Mail::to($recipients)->send(new TestimonialNotificationMail($testimonial));
        } catch (\Exception $e) {
            report($e);
        }

        if ($request->ajax() || $request->wantsJson() || $request->header('X-Requested-With') === 'XMLHttpRequest') {
            return response('OK', 200);
        }

        return back()->with('success', __('messages.testimonial.submitted'));
    }
}
