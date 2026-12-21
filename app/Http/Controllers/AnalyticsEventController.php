<?php

namespace App\Http\Controllers;

use App\Support\Analytics;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class AnalyticsEventController extends Controller
{
    public function store(Request $request)
    {
        abort_unless(config('analytics.enabled'), 404);
        abort_unless($request->header('Origin') === $request->getSchemeAndHttpHost() && $request->isJson(), 403);
        $data = $request->validate([
            'context' => 'required|string|max:4096', 'view_id' => 'required|uuid', 'event_id' => 'required|uuid',
            'action' => ['required', Rule::in(['page_view', 'reservation_clicked', 'whatsapp_clicked'])],
            'placement' => ['nullable', Rule::in(Analytics::PLACEMENTS)],
        ]);
        try {
            $context = json_decode(Crypt::decryptString($data['context']), true, flags: JSON_THROW_ON_ERROR);
        } catch (\Throwable) {
            abort(422, 'Konteks halaman tidak valid.');
        }
        abort_unless(($context['expires'] ?? 0) >= now()->timestamp && in_array($context['locale'] ?? null, ['en', 'id'], true) && is_string($context['path'] ?? null), 422);
        if ($data['action'] !== 'page_view') {
            abort_unless(! empty($data['placement']), 422);
            abort_unless($data['action'] === 'whatsapp_clicked' ? in_array($data['placement'], ['floating_chat', 'contact'], true) : in_array($data['placement'], ['header_desktop', 'header_mobile', 'hero', 'closing', 'article'], true), 422);
        }
        DB::transaction(function () use ($context, $data): void {
            DB::table('page_views')->insertOrIgnore(['id' => $data['view_id'], 'path' => $context['path'], 'locale' => $context['locale'], 'created_at' => now()]);
            $view = DB::table('page_views')->where('id', $data['view_id'])->first();
            abort_unless($view && $view->path === $context['path'] && $view->locale === $context['locale'], 422);
            if ($data['action'] !== 'page_view') {
                DB::table('click_events')->insertOrIgnore(['id' => $data['event_id'], 'page_view_id' => $data['view_id'], 'action' => $data['action'], 'placement' => $data['placement'], 'created_at' => now()]);
            }
        });

        return response()->noContent();
    }
}
