<?php

namespace App\Services;

use App\Models\Shipment;

class EtaService
{
    /**
     * Evaluate ETA delay against expected SLA arrival and configured thresholds.
     */
    public function evaluateShipmentDelay(Shipment $shipment): Shipment
    {
        $thresholdHours = (int) config('cargotrace.delay_threshold_hours', 12);

        $expectedArrival = $shipment->expected_arrival;
        $estimatedArrival = $shipment->estimated_arrival;

        // Calculate variance in minutes; positive if estimated arrival is later than expected arrival
        $varianceMinutes = $expectedArrival->diffInMinutes($estimatedArrival, false);
        $rawDelayHours = round(max(0, $varianceMinutes / 60), 2);

        $isDelayed = $rawDelayHours > 0;
        $delaySeverity = null;
        $delayReason = null;

        if ($isDelayed) {
            // Severity classification rules
            if ($rawDelayHours <= 6.00) {
                $delaySeverity = 'LOW';
            } elseif ($rawDelayHours <= 24.00) {
                $delaySeverity = 'MEDIUM';
            } else {
                $delaySeverity = 'HIGH';
            }

            $exceedsThresholdNotice = $rawDelayHours >= $thresholdHours
                ? " (Exceeds platform threshold of {$thresholdHours}h)"
                : " (Within platform tolerance threshold of {$thresholdHours}h)";

            $customReason = trim((string) $shipment->delay_reason);
            $baseExplanation = "SLA variance of +{$rawDelayHours}h (Expected: {$expectedArrival->format('Y-m-d H:i')}, Current ETA: {$estimatedArrival->format('Y-m-d H:i')}) classified as {$delaySeverity} severity{$exceedsThresholdNotice}.";

            if ($customReason !== '' && ! str_contains($customReason, 'SLA variance of')) {
                $delayReason = "{$customReason} — {$baseExplanation}";
            } else {
                $delayReason = $baseExplanation;
            }
        }

        $shipment->is_delayed = $isDelayed;
        $shipment->delay_hours = $rawDelayHours;
        $shipment->delay_severity = $delaySeverity;
        $shipment->delay_reason = $delayReason;

        $shipment->save();

        return $shipment;
    }
}
