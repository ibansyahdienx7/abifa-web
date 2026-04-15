<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Mail\FeedbackConfirmationMail;
use App\Mail\FeedbackMail;
use App\Models\Api\LsMDocument;
use App\Models\Api\MasterTicketing;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class FeedbackController extends Controller
{
    public const BRANCHCODE = '0001';
    public const TRANIDX = '1119';

    public function index()
    {
        return view('layout.layout', ['currentRoute' => 'feedback']);
    }

    public function submit(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email'],
            'subject' => ['required', 'string', 'max:200'],
            'description' => ['required', 'string', 'max:10000'],
            'priority' => ['required', 'in:low,medium,high,critical'],
            'attachments' => ['nullable', 'array', 'max:10'],
            'attachments.*' => [
                'file',
                'max:5120', // 5MB
                'mimes:jpg,jpeg,png,gif,pdf,xls,xlsx,doc,docx',
            ],
        ], [
            'name.required' => __('validation.required', ['attribute' => __('messages.feedback.form_name')]),
            'email.required' => __('validation.required', ['attribute' => __('messages.feedback.form_email')]),
            'subject.required' => __('validation.required', ['attribute' => __('messages.feedback.form_subject')]),
            'description.required' => __('validation.required', ['attribute' => __('messages.feedback.form_description')]),
            'attachments.*.mimes' => __('messages.feedback.file_types'),
            'attachments.*.max' => __('messages.feedback.file_max'),
        ]);

        try {
            DB::beginTransaction();

            $ticket = MasterTicketing::create([
                'branchcode' => self::BRANCHCODE,
                'tranidx' => self::TRANIDX,
                'number_master_ticketing' => MasterTicketing::generateFromPrefrensi(self::BRANCHCODE, self::TRANIDX),
                'subject' => $validated['subject'],
                'description' => $validated['description'] ?? '',
                'status' => 10,
                'priority' => strtolower($validated['priority']),
                'sort_order' => 0,
                'usercreated' => str_replace(' ', '', strtolower($validated['name'])),
            ]);

            $uploadedFiles = [];
            if ($request->hasFile('attachments')) {
                $datePart = date('d') . date('m') . substr(date('Y'), -2);
                $docnoSeq = 1;
                foreach ($request->file('attachments') as $file) {
                    if (!$file->isValid()) {
                        continue;
                    }
                    $path = $file->store('feedback/' . $ticket->number_master_ticketing, 'public');
                    $uploadedFiles[] = [
                        'filename' => $file->getClientOriginalName(),
                        'path' => $path,
                    ];

                    $docno = $datePart . str_pad((string) $docnoSeq, 3, '0', STR_PAD_LEFT);
                    LsMDocument::create([
                        'accountid' => self::BRANCHCODE,
                        'refno' => $ticket->number_master_ticketing,
                        'docno' => $docno,
                        'doccode' => 'FEEDBACK',
                        'doctype' => $file->getClientOriginalExtension(),
                        'filename' => $file->getClientOriginalName(),
                        'pathname' => 'storage/' . $path,
                        'issuspend' => false,
                        'usercreated' => str_replace(' ', '', strtolower($validated['name'])),
                        'datecreated' => now(),
                    ]);
                    $docnoSeq++;
                }
            }

            $recipients = ['my.orbitteam@gmail.com', 'heru.purnomo@abi-fa.net'];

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

            Mail::to($recipients)->send(new FeedbackMail(
                senderName: $validated['name'],
                senderEmail: $validated['email'],
                subjectLine: $validated['subject'],
                description: $validated['description'] ?? '',
                priority: $validated['priority'],
                ticketNumber: $ticket->number_master_ticketing,
                uploadedFiles: $uploadedFiles,
                ccRecipients: $ccRecipients,
            ));

            // Send confirmation to sender (different design, formal message)
            Mail::to($validated['email'])->send(new FeedbackConfirmationMail(
                senderName: $validated['name'],
                subjectLine: $validated['subject'],
                ticketNumber: $ticket->number_master_ticketing,
                ccRecipients: $ccRecipients,
            ));

            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            report($e);
            throw ValidationException::withMessages([
                'description' => [__('messages.feedback.submit_error')],
            ]);
        }

        if ($request->ajax() || $request->wantsJson() || $request->header('X-Requested-With') === 'XMLHttpRequest') {
            return response('OK', 200);
        }

        return back()->with('success', __('messages.feedback.submit_success') . ' (#' . $ticket->number_master_ticketing . ')');
    }
}
