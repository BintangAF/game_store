<?php

namespace App\Support;

use Illuminate\Database\QueryException;

class ForeignKeyConstraint
{
    public static function causedBy(QueryException $exception): bool
    {
        $sqlState = (string) ($exception->errorInfo[0] ?? $exception->getCode());
        $driverCode = (int) ($exception->errorInfo[1] ?? 0);
        $message = strtolower($exception->getMessage());

        return $sqlState === '23503'
            || in_array($driverCode, [547, 787, 1451], strict: true)
            || str_contains($message, 'foreign key constraint');
    }
}
