<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\SiteVisit;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SiteAnalyticsController extends Controller
{
    protected array $ranges = ['7' => 'Last 7 days', '30' => 'Last 30 days', '90' => 'Last 90 days', '365' => 'Last 12 months'];
    protected array $types  = ['pages' => 'path', 'referrers' => 'referrer', 'browsers' => 'browser', 'os' => 'os', 'devices' => 'device', 'countries' => 'country'];

    protected function range(Request $request): array
    {
        $days = array_key_exists($request->get('range'), $this->ranges) ? (int) $request->get('range') : 30;

        return [$days, now()->subDays($days - 1)->startOfDay(), now()->endOfDay()];
    }

    public function index(Request $request)
    {
        $title = 'Site Analytics';
        $ranges = $this->ranges;
        [$days, $from, $to] = $this->range($request);
        $base = fn () => SiteVisit::whereBetween('created_at', [$from, $to]);

        $views    = $base()->count();
        $visitors = $base()->distinct('session_id')->count('session_id');

        $sessions = $base()
            ->select('session_id', DB::raw('COUNT(*) as hits'), DB::raw('MIN(created_at) as first_at'), DB::raw('MAX(created_at) as last_at'))
            ->groupBy('session_id')->get();

        $bounce = $sessions->count() ? round($sessions->where('hits', 1)->count() / $sessions->count() * 100, 1) : 0;
        $avgSec = (int) round($sessions->avg(fn ($s) => Carbon::parse($s->last_at)->diffInSeconds(Carbon::parse($s->first_at), true)) ?? 0);
        $avgTime = floor($avgSec / 60) . 'm ' . ($avgSec % 60) . 's';

        // Daily chart
        $daily = $base()
            ->select(DB::raw('DATE(created_at) as d'), DB::raw('COUNT(*) as views'), DB::raw('COUNT(DISTINCT session_id) as visitors'))
            ->groupBy('d')->get()->keyBy('d');

        $labels = $chartViews = $chartVisitors = [];
        for ($date = $from->copy(); $date <= $to; $date->addDay()) {
            $k = $date->toDateString();
            $labels[]        = $date->format('M d');
            $chartViews[]    = (int) ($daily[$k]->views ?? 0);
            $chartVisitors[] = (int) ($daily[$k]->visitors ?? 0);
        }

        $stats = [];
        foreach ($this->types as $key => $column) {
            $stats[$key] = $this->top($base(), $column, 5);
        }

        return view('backend.analytics.index', compact(
            'title', 'ranges', 'days', 'views', 'visitors', 'bounce', 'avgTime',
            'labels', 'chartViews', 'chartVisitors', 'stats'
        ));
    }

    public function all(Request $request, string $type)
    {
        abort_unless(isset($this->types[$type]), 404);
        [$days, $from, $to] = $this->range($request);

        $title = 'Site Analytics - ' . ucfirst($type);
        $ranges = $this->ranges;
        $items = $this->top(SiteVisit::whereBetween('created_at', [$from, $to]), $this->types[$type]);

        return view('backend.analytics.all', compact('title', 'ranges', 'days', 'type', 'items'));
    }

    protected function top($query, string $column, ?int $limit = null)
    {
        $total = (clone $query)->whereNotNull($column)->count();
        $q = $query->whereNotNull($column)->select($column . ' as label', DB::raw('COUNT(*) as total'))
            ->groupBy($column)->orderByDesc('total');
        if ($limit) $q->limit($limit);

        return $q->get()->map(function ($row) use ($total) {
            $row->percent = $total ? round($row->total / $total * 100, 1) : 0;
            return $row;
        });
    }
}
