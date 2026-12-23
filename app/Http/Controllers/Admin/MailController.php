<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MailTemplate;
use App\Models\MailLog;
use App\Models\User;
use App\Services\ZeptoMail;
use App\Support\Settings;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Crypt;

class MailController extends Controller
{
    public function index()
    {
        $templates = MailTemplate::latest('updated_at')->get();
        return view('admin.mail.index', compact('templates'));
    }

    public function create()
    {
        return view('admin.mail.form', ['template' => new MailTemplate(['is_active' => true])]);
    }

    public function store(Request $request)
    {
        $template = MailTemplate::create($this->validated($request));
        return redirect()->route('admin.mail.index')->with('status', 'Mail template created.');
    }

    public function edit(MailTemplate $template)
    {
        return view('admin.mail.form', compact('template'));
    }

    public function update(Request $request, MailTemplate $template)
    {
        $template->update($this->validated($request, $template));
        return redirect()->route('admin.mail.index')->with('status', 'Mail template updated.');
    }

    public function destroy(MailTemplate $template)
    {
        $template->delete();
        return back()->with('status', 'Mail template deleted.');
    }

    public function sendForm(Request $request)
    {
        $template = $request->query('template')
            ? MailTemplate::find($request->query('template'))
            : null;

        $customers = User::where('role', 'customer')->orderBy('name')->get(['id', 'name', 'email']);
        return view('admin.mail.send', compact('template', 'customers'));
    }

    public function logs(Request $request)
    {
        $query = MailLog::latest();
        if (in_array($request->query('status'), ['sending', 'sent', 'failed'], true)) {
            $query->where('status', $request->query('status'));
        }
        if ($event = trim((string) $request->query('event'))) {
            $query->where('event', $event);
        }
        if ($search = trim((string) $request->query('search'))) {
            $query->where(fn ($q) => $q->where('recipient_email', 'like', "%{$search}%")->orWhere('subject', 'like', "%{$search}%"));
        }
        $logs = $query->paginate(30)->withQueryString();
        $stats = [
            'sent' => MailLog::where('status', 'sent')->count(),
            'failed' => MailLog::where('status', 'failed')->count(),
            'sending' => MailLog::where('status', 'sending')->count(),
        ];
        return view('admin.mail.logs', compact('logs', 'stats'));
    }

    public function retry(MailLog $log)
    {
        abort_unless($log->status === 'failed', 422, 'Only failed emails can be retried.');
        if (! $log->encrypted_payload) {
            return back()->with('error', 'This log cannot be retried because its encrypted payload is unavailable.');
        }

        try {
            $payload = json_decode(Crypt::decryptString($log->encrypted_payload), true, 512, JSON_THROW_ON_ERROR);
        } catch (\Throwable $e) {
            return back()->with('error', 'The stored email payload could not be decrypted.');
        }

        $ok = ZeptoMail::send($payload['to'], $payload['name'], $payload['subject'], $payload['html'], $payload['template_slug'] ?? null, ($payload['event'] ?? 'manual') . '_retry');
        return back()->with($ok ? 'status' : 'error', $ok ? 'Email retry sent to ' . $payload['to'] : 'Email retry failed. Check the new delivery log for details.');
    }

    public function send(Request $request)
    {
        $data = $request->validate([
            'to' => ['required', 'email'],
            'name' => ['nullable', 'string', 'max:100'],
            'customer_id' => ['nullable', 'exists:users,id'],
            'subject' => ['required', 'string', 'max:200'],
            'body' => ['required', 'string', 'max:50000'],
            'template_id' => ['nullable', 'exists:mail_templates,id'],
        ]);

        if ($data['customer_id'] ?? null) {
            $customer = User::where('role', 'customer')->findOrFail($data['customer_id']);
            $data['to'] = $customer->email;
            $data['name'] = $customer->name;
        }

        $name = $data['name'] ?: Str::before($data['to'], '@');
        $body = str_replace(
            ['{{name}}', '{{email}}', '{{site_name}}'],
            [e($name), e($data['to']), e(Settings::get('site_name', 'GIO IPTV'))],
            $data['body']
        );

        $html = view('emails.custom', [
            'siteName' => Settings::get('site_name', 'GIO IPTV'),
            'body' => $body,
        ])->render();

        $template = ! empty($data['template_id']) ? MailTemplate::find($data['template_id']) : null;
        $ok = ZeptoMail::send($data['to'], $name, $data['subject'], $html, $template?->slug, 'manual');
        return back()->with($ok ? 'status' : 'error', $ok
            ? 'Email sent to ' . $data['to']
            : 'Email failed. Check the ZeptoMail settings and storage/logs/laravel.log.');
    }

    private function validated(Request $request, ?MailTemplate $template = null): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'slug' => ['required', 'string', 'max:120', 'alpha_dash', 'unique:mail_templates,slug,' . ($template?->id ?? 'NULL')],
            'subject' => ['required', 'string', 'max:200'],
            'body' => ['required', 'string', 'max:50000'],
        ]);
        $data['is_active'] = $request->boolean('is_active');
        return $data;
    }
}
