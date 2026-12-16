<?php

namespace App\Http\Controllers;

use App\Actions\SendInquiryNotification;
use App\Http\Requests\StoreInquiryRequest;
use App\Models\Experience;
use App\Models\Inquiry;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Throwable;

class InquiryController extends Controller
{
    public function create(Request $request)
    {
        $token = (string) Str::uuid();
        $tokens = array_filter($request->session()->get('inquiry_tokens', []), fn ($time) => $time > time() - config('penyu.submission_ttl_seconds'));
        $tokens[hash('sha256', $token)] = time();
        $request->session()->put('inquiry_tokens', array_slice($tokens, -10, null, true));

        return view('inquiries.create', [
            'experiences' => Experience::published()->get(), 'submissionToken' => $token,
            'acceptingInquiries' => Inquiry::accepting(),
        ]);
    }

    public function store(StoreInquiryRequest $request, SendInquiryNotification $notify)
    {
        $data = $request->validated();
        $hash = hash('sha256', $data['submission_token']);
        $owner = hash('sha256', $request->session()->getId());
        $payload = [];
        foreach (['name', 'email', 'phone', 'experience_id', 'preferred_date', 'party_size', 'group_type', 'message'] as $field) {
            $payload[$field] = $data[$field] ?? null;
        }
        $payload['experience_id'] = $payload['experience_id'] === null ? null : (int) $payload['experience_id'];
        $payload['party_size'] = (int) $payload['party_size'];
        $payload['privacy_version'] = config('penyu.privacy_version');
        $fingerprint = hash('sha256', json_encode($payload, JSON_THROW_ON_ERROR));
        $created = false;

        try {
            $inquiry = Inquiry::where('submission_hash', $hash)->first();
            if (! $inquiry) {
                $issued = $request->session()->get('inquiry_tokens', [])[$hash] ?? 0;
                abort_if($issued < time() - config('penyu.submission_ttl_seconds'), 419, __('site.errors.token_expired'));
                $record = array_merge($payload, [
                    'reference' => (string) Str::ulid(), 'submission_hash' => $hash,
                    'session_hash' => $owner, 'payload_fingerprint' => $fingerprint,
                    'locale' => app()->getLocale(), 'privacy_acknowledged_at' => now(),
                ]);
                try {
                    $inquiry = DB::transaction(fn () => Inquiry::create($record));
                    $created = true;
                } catch (UniqueConstraintViolationException $exception) {
                    $inquiry = Inquiry::where('submission_hash', $hash)->firstOrFail();
                }
            }
            abort_unless(hash_equals($inquiry->session_hash, $owner) && hash_equals($inquiry->payload_fingerprint, $fingerprint), 409, __('site.errors.token_conflict'));
        } catch (HttpException $exception) {
            throw $exception;
        } catch (Throwable $exception) {
            Log::warning('Inquiry storage failed', ['category' => get_class($exception)]);

            return back()->withErrors(['submission' => __('site.errors.save_failed')])->withInput($request->except(['submission_token', '_token']));
        }

        $request->session()->put('inquiry_receipt', $inquiry->id);
        if ($created) { $notify($inquiry); }

        return redirect()->route('inquiries.receipt', ['locale' => app()->getLocale()], 303);
    }

    public function receipt(Request $request)
    {
        $inquiry = Inquiry::find($request->session()->get('inquiry_receipt'));
        if (! $inquiry || ! hash_equals($inquiry->session_hash, hash('sha256', $request->session()->getId()))) {
            return redirect()->route('inquiries.create')->withErrors(['submission' => __('site.errors.receipt_expired')]);
        }

        return view('inquiries.receipt', compact('inquiry'));
    }
}
