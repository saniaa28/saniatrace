<?php

namespace App\Http\Controllers;

use App\Models\Carrier;
use App\Models\Shipment;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    /**
     * Display the operational SLA & exception summary report.
     */
    public function index(Request $request): View
    {
        $data = $this->buildReportData($request);

        return view('reports.index', $data);
    }

    /**
     * Export the filtered report as a downloadable CSV.
     */
    public function export(Request $request): StreamedResponse
    {
        $data = $this->buildReportData($request);

        $filename = 'saniatrace-sla-report-' . now()->format('Y-m-d-His') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0',
        ];

        return response()->stream(function () use ($data) {
            $handle = fopen('php://output', 'w');
            fputs($handle, "\xEF\xBB\xBF"); // UTF-8 BOM

            // Section 1: Executive KPI Summary
            fputcsv($handle, ['SANIATRACE OPERATIONAL SLA & EXCEPTION REPORT']);
            fputcsv($handle, ['Generated At', now()->format('Y-m-d H:i:s') . ' UTC']);
            fputcsv($handle, ['Date Range', ($data['dateFrom'] ?? 'All Time') . ' to ' . ($data['dateTo'] ?? 'All Time')]);
            fputcsv($handle, []);

            fputcsv($handle, ['EXECUTIVE SLA METRICS']);
            fputcsv($handle, ['Metric', 'Value']);
            fputcsv($handle, ['Total Shipments', (string) $data['totalShipments']]);
            fputcsv($handle, ['On-Time Deliveries', (string) $data['onTimeShipments']]);
            fputcsv($handle, ['Delayed Shipments', (string) $data['delayedShipments']]);
            fputcsv($handle, ['On-Time Delivery Rate (%)', $data['onTimeRate'] . '%']);
            fputcsv($handle, ['Total Exceptions Logged', (string) $data['totalExceptions']]);
            fputcsv($handle, ['Active Incident Exceptions', (string) $data['activeExceptions']]);
            fputcsv($handle, []);

            // Section 2: Carrier Performance
            fputcsv($handle, ['CARRIER PERFORMANCE BREAKDOWN']);
            fputcsv($handle, ['Carrier Name', 'Carrier Code', 'Total Shipments', 'On-Time', 'Delayed', 'Avg Delay (Hours)', 'On-Time Rate (%)']);
            foreach ($data['carrierPerformance'] as $cp) {
                fputcsv($handle, [
                    $cp['name'],
                    $cp['code'],
                    (string) $cp['total'],
                    (string) $cp['on_time'],
                    (string) $cp['delayed'],
                    (string) $cp['avg_delay_hours'],
                    $cp['reliability_rate'] . '%',
                ]);
            }
            fputcsv($handle, []);

            // Section 3: Exception Frequencies
            fputcsv($handle, ['EXCEPTION FREQUENCY BY TYPE']);
            fputcsv($handle, ['Exception Type', 'Total Occurrences', 'Open', 'Investigating', 'Resolved']);
            foreach ($data['exceptionStats'] as $type => $ex) {
                fputcsv($handle, [
                    $type,
                    (string) $ex['total'],
                    (string) $ex['open'],
                    (string) $ex['investigating'],
                    (string) $ex['resolved'],
                ]);
            }

            fclose($handle);
        }, 200, $headers);
    }

    /**
     * Compute scoped report metrics.
     *
     * @return array<string, mixed>
     */
    protected function buildReportData(Request $request): array
    {
        $user = $request->user();

        $query = Shipment::with(['carrier', 'exceptions', 'originLocation', 'destinationLocation']);

        if ($user->role === User::ROLE_CUSTOMER) {
            $query->where('customer_id', $user->id);
        }

        $dateFrom = $request->input('date_from');
        $dateTo = $request->input('date_to');

        if ($dateFrom) {
            $query->whereDate('created_at', '>=', $dateFrom);
        }
        if ($dateTo) {
            $query->whereDate('created_at', '<=', $dateTo);
        }

        $shipments = $query->get();

        $totalShipments = $shipments->count();
        $delayedShipments = $shipments->where('is_delayed', true)->count();
        $onTimeShipments = $totalShipments - $delayedShipments;
        $onTimeRate = $totalShipments > 0 ? round(($onTimeShipments / $totalShipments) * 100, 1) : 100.0;

        // Carrier performance breakdown
        $carriers = Carrier::all();
        $carrierPerformance = [];

        foreach ($carriers as $carrier) {
            $carrierShipments = $shipments->where('carrier_id', $carrier->id);
            $cTotal = $carrierShipments->count();

            if ($cTotal === 0 && $user->role === User::ROLE_CUSTOMER) {
                continue;
            }

            $cDelayed = $carrierShipments->where('is_delayed', true)->count();
            $cOnTime = $cTotal - $cDelayed;
            $cRate = $cTotal > 0 ? round(($cOnTime / $cTotal) * 100, 1) : 100.0;
            $avgDelay = $cDelayed > 0 ? round((float) $carrierShipments->where('is_delayed', true)->avg('delay_hours'), 1) : 0.0;

            $carrierPerformance[] = [
                'name' => $carrier->name,
                'code' => $carrier->code,
                'total' => $cTotal,
                'on_time' => $cOnTime,
                'delayed' => $cDelayed,
                'avg_delay_hours' => $avgDelay,
                'reliability_rate' => $cRate,
            ];
        }

        // Exception frequency
        $allExceptions = $shipments->flatMap->exceptions;
        $totalExceptions = $allExceptions->count();
        $activeExceptions = $allExceptions->whereIn('status', ['OPEN', 'INVESTIGATING'])->count();

        $exceptionStats = [];
        foreach ($allExceptions->groupBy('type') as $type => $group) {
            $exceptionStats[$type] = [
                'total' => $group->count(),
                'open' => $group->where('status', 'OPEN')->count(),
                'investigating' => $group->where('status', 'INVESTIGATING')->count(),
                'resolved' => $group->where('status', 'RESOLVED')->count(),
            ];
        }

        return [
            'totalShipments' => $totalShipments,
            'delayedShipments' => $delayedShipments,
            'onTimeShipments' => $onTimeShipments,
            'onTimeRate' => $onTimeRate,
            'totalExceptions' => $totalExceptions,
            'activeExceptions' => $activeExceptions,
            'carrierPerformance' => $carrierPerformance,
            'exceptionStats' => $exceptionStats,
            'dateFrom' => $dateFrom,
            'dateTo' => $dateTo,
            'primaryKpiName' => config('cargotrace.primary_kpi', 'On-Time Delivery Rate'),
        ];
    }
}
