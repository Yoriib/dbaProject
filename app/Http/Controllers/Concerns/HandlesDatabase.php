<?php

namespace App\Http\Controllers\Concerns;

use Illuminate\Database\QueryException;

trait HandlesDatabase
{
    /**
     * Turn a database error into a message the page can show.
     * 1644 = our SIGNAL messages from the triggers and procedures, so they are shown as written.
     */
    protected function dbErrorMessage(QueryException $e): string
    {
        $code = $e->errorInfo[1] ?? null;
        $text = $e->errorInfo[2] ?? $e->getMessage();

        return match (true) {
            $code === 1644 => $text,
            in_array($code, [3819, 4025]) => $this->checkMessage($text),
            in_array($code, [1451, 1217]) => "This record is used by other records, so it can't be deleted.",
            $code === 1062 => $this->duplicateMessage($text),
            $code === 1048 => 'A required field was left empty.',
            $code === 1452 => "That record points to something that doesn't exist.",
            default => $text,
        };
    }

    /**
     * CHECK constraint failures: say which rule was broken.
     */
    private function checkMessage(string $text): string
    {
        return match (true) {
            str_contains($text, 'chk_end_mileage') => "The end mileage can't be lower than the start mileage.",
            str_contains($text, 'chk_completed_needs_end_date') => 'A completed service needs an end date.',
            str_contains($text, 'chk_completed_needs_end') => 'A completed assignment needs an end mileage.',
            str_contains($text, 'chk_service_dates') => "The end date can't be before the start date.",
            str_contains($text, 'chk_fuel_capacity') => 'Fuel capacity must be above zero.',
            str_contains($text, 'chk_service_cost'),
            str_contains($text, 'chk_fuel_cost'),
            str_contains($text, 'chk_vehicle_totals') => "Costs and mileage can't be negative.",
            default => 'That breaks a data rule: ' . $text,
        };
    }

    /**
     * UNIQUE failures: the vehicle's driver and the maintenance type name have their own messages.
     */
    private function duplicateMessage(string $text): string
    {
        return match (true) {
            str_contains($text, 'uq_vehicle_driver') => 'That driver already has a vehicle. A driver can only have one.',
            str_contains($text, 'uq_maintenance_name') => 'A maintenance type with that name already exists.',
            default => 'That ID already exists.',
        };
    }

    /**
     * Next 3-character ID such as D51 or A51. Returns '' once the two digits run out.
     */
    protected function nextId(string $model, string $column, string $prefix): string
    {
        $last = $model::orderByDesc($column)->value($column);
        $number = $last === null ? 1 : ((int) substr($last, strlen($prefix))) + 1;

        return $number > 99 ? '' : sprintf('%s%02d', $prefix, $number);
    }
}
