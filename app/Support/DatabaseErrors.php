<?php

namespace App\Support;

use Illuminate\Database\QueryException;

/**
 * Turns a database error into a message a page can show.
 *
 * The rules live in schema/dbaProject.sql, so the database is the last word: this class only
 * translates the errors it raises into sentences the person using the form can act on.
 */
class DatabaseErrors
{
    public function message(QueryException $e): string
    {
        $code = $e->errorInfo[1] ?? null;
        $text = $e->errorInfo[2] ?? $e->getMessage();

        return match (true) {
            // 1644 = our SIGNAL messages from the triggers and procedures, so they are shown as written.
            $code === 1644 => $text,
            in_array($code, [3819, 4025]) => $this->checkMessage($text),
            in_array($code, [1451, 1217]) => $this->foreignKeyMessage($text),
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
     * ON DELETE RESTRICT: say which record is holding the row that can't be deleted.
     */
    private function foreignKeyMessage(string $text): string
    {
        return match (true) {
            str_contains($text, 'fk_assignment_vehicle'),
            str_contains($text, 'fk_service_vehicle') => "This vehicle has service records or assignments, so it can't be deleted. Set it to Inactive instead.",
            str_contains($text, 'fk_vehicle_driver'),
            str_contains($text, 'fk_assignment_driver') => "This driver still has a vehicle or assignments, so they can't be deleted. Set them to Inactive instead.",
            str_contains($text, 'fk_service_type') => "This maintenance type is used by existing services, so it can't be deleted.",
            default => "This record is used by other records, so it can't be deleted.",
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
}
