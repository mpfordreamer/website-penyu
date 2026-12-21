<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AnalyticsController extends Controller
{
    public function index(Request $request)
    {
        $filters = $request->validate(['from' => 'nullable|date_format:Y-m-d', 'to' => 'nullable|date_format:Y-m-d|after_or_equal:from', 'locale' => 'nullable|in:en,id']);
        $zone = config('analytics.timezone');
        $today = CarbonImmutable::now($zone)->startOfDay();
        $from = isset($filters['from']) ? CarbonImmutable::parse($filters['from'], $zone) : $today->subDays(7);
        $to = isset($filters['to']) ? CarbonImmutable::parse($filters['to'], $zone) : $today->subDay();
        abort_unless($from <= $to && $to < $today && $from >= $today->subDays(90), 422, 'Pilih tanggal lengkap dalam 90 hari terakhir, sampai kemarin.');
        $start = $from->utc();
        $end = $to->addDay()->utc();
        $views = DB::table('page_views')->where('created_at', '>=', $start)->where('created_at', '<', $end);
        if (! empty($filters['locale'])) {
            $views->where('locale', $filters['locale']);
        }
        $clicks = DB::table('click_events as c')->join('page_views as v', 'v.id', '=', 'c.page_view_id')
            ->whereIn('v.id', (clone $views)->select('id'))->where('c.created_at', '>=', $start)->where('c.created_at', '<', $end);
        $viewCount = (clone $views)->count();
        $clickedViews = (clone $clicks)->distinct()->count('c.page_view_id');
        $summary = ['views' => $viewCount, 'clicks' => (clone $clicks)->count(), 'clicked_views' => $clickedViews, 'rate' => $viewCount ? round(100 * $clickedViews / $viewCount, 2) : null];
        $pages = (clone $views)->select('path', 'locale')->selectRaw('COUNT(*) AS views')->groupBy('path', 'locale')->orderByDesc('views')->paginate(20)->withQueryString();
        $pageClicks = (clone $clicks)->select('v.path', 'v.locale')->selectRaw('COUNT(*) AS clicks, COUNT(DISTINCT c.page_view_id) AS clicked_views')->groupBy('v.path', 'v.locale')->get()->keyBy(fn ($row) => $row->locale.' '.$row->path);
        $placements = (clone $clicks)->select('c.action', 'c.placement')->selectRaw('COUNT(*) AS clicks')->groupBy('c.action', 'c.placement')->orderByDesc('clicks')->get();
        $daily = [];
        $viewDaily = [];
        foreach ((clone $views)->select('created_at')->orderBy('created_at')->cursor() as $view) {
            $day = CarbonImmutable::parse($view->created_at, 'UTC')->setTimezone($zone)->toDateString();
            $viewDaily[$day] = ($viewDaily[$day] ?? 0) + 1;
        }
        $clickDaily = [];
        foreach ((clone $clicks)->select('c.created_at')->orderBy('c.created_at')->cursor() as $click) {
            $day = CarbonImmutable::parse($click->created_at, 'UTC')->setTimezone($zone)->toDateString();
            $clickDaily[$day] = ($clickDaily[$day] ?? 0) + 1;
        }
        for ($day = $from; $day <= $to; $day = $day->addDay()) {
            $daily[] = ['date' => $day->toDateString(), 'views' => $viewDaily[$day->toDateString()] ?? 0, 'clicks' => $clickDaily[$day->toDateString()] ?? 0];
        }

        return view('admin.analytics', compact('summary', 'pages', 'pageClicks', 'placements', 'daily', 'from', 'to'));
    }
}
