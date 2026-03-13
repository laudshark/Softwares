<?php

namespace App\Support;

use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use PDO;

class SqliteCompatibility
{
    public static function isSqlite(): bool
    {
        try {
            return DB::connection()->getDriverName() === 'sqlite';
        } catch (\Throwable $e) {
            return false;
        }
    }

    public static function registerFunctions(): void
    {
        if (! self::isSqlite()) {
            return;
        }

        $pdo = DB::connection()->getPdo();
        if (! $pdo instanceof PDO || ! method_exists($pdo, 'sqliteCreateFunction')) {
            return;
        }

        self::registerFunction($pdo, 'IF', function ($condition, $truthyValue, $falsyValue = null) {
            return self::isTruthy($condition) ? $truthyValue : $falsyValue;
        }, 3);

        self::registerFunction($pdo, 'CONCAT', function (...$parts) {
            return implode('', array_map(function ($part) {
                return $part === null ? '' : (string) $part;
            }, $parts));
        }, -1);

        self::registerFunction($pdo, 'DATE_FORMAT', function ($value, $format) {
            return self::formatDate($value, $format);
        }, 2);

        self::registerFunction($pdo, 'DATEDIFF', function ($left, $right) {
            return self::dateDiff($left, $right);
        }, 2);

        self::registerFunction($pdo, 'CURDATE', function () {
            return Carbon::today()->toDateString();
        }, 0);

        self::registerFunction($pdo, 'NOW', function () {
            return Carbon::now()->format('Y-m-d H:i:s');
        }, 0);

        self::registerFunction($pdo, 'FIND_IN_SET', function ($needle, $haystack) {
            return self::findInSet($needle, $haystack);
        }, 2);

        self::registerFunction($pdo, 'FIELD', function ($needle, ...$haystack) {
            return self::field($needle, $haystack);
        }, -1);
    }

    public static function applyOverduePaymentFilter(
        $query,
        string $transactionDateColumn = 'transactions.transaction_date',
        string $payTermTypeColumn = 'transactions.pay_term_type',
        string $payTermNumberColumn = 'transactions.pay_term_number'
    ): void {
        if (self::isSqlite()) {
            $dueDateExpression = self::overduePaymentDateExpression(
                $transactionDateColumn,
                $payTermTypeColumn,
                $payTermNumberColumn
            );

            $query->whereRaw(
                "({$dueDateExpression}) IS NOT NULL AND date({$dueDateExpression}) < date(?)",
                [Carbon::today()->toDateString()]
            );

            return;
        }

        $query->whereRaw(
            "IF({$payTermTypeColumn}='days', DATE_ADD({$transactionDateColumn}, INTERVAL {$payTermNumberColumn} DAY) < CURDATE(), DATE_ADD({$transactionDateColumn}, INTERVAL {$payTermNumberColumn} MONTH) < CURDATE())"
        );
    }

    public static function overduePaymentDateExpression(
        string $transactionDateColumn = 'transactions.transaction_date',
        string $payTermTypeColumn = 'transactions.pay_term_type',
        string $payTermNumberColumn = 'transactions.pay_term_number'
    ): string {
        if (! self::isSqlite()) {
            return "DATE_ADD({$transactionDateColumn}, INTERVAL {$payTermNumberColumn} DAY)";
        }

        return "CASE
            WHEN {$payTermTypeColumn} = 'days' AND {$payTermNumberColumn} IS NOT NULL
                THEN date({$transactionDateColumn}, '+' || CAST({$payTermNumberColumn} AS TEXT) || ' day')
            WHEN {$payTermTypeColumn} IS NOT NULL AND {$payTermNumberColumn} IS NOT NULL
                THEN date({$transactionDateColumn}, '+' || CAST({$payTermNumberColumn} AS TEXT) || ' month')
            ELSE NULL
        END";
    }

    private static function registerFunction(PDO $pdo, string $name, callable $callback, int $argumentCount): void
    {
        $pdo->sqliteCreateFunction($name, $callback, $argumentCount);
    }

    private static function isTruthy($value): bool
    {
        if (is_bool($value)) {
            return $value;
        }

        if ($value === null) {
            return false;
        }

        if (is_numeric($value)) {
            return (float) $value !== 0.0;
        }

        $normalized = strtolower(trim((string) $value));

        return $normalized !== '' && $normalized !== '0' && $normalized !== 'false' && $normalized !== 'null';
    }

    private static function formatDate($value, $format): ?string
    {
        if ($value === null || $format === null || $value === '') {
            return null;
        }

        try {
            $date = Carbon::parse((string) $value);
        } catch (\Throwable $e) {
            return null;
        }

        $phpFormat = strtr((string) $format, [
            '%r' => 'h:i:s A',
            '%T' => 'H:i:s',
            '%M' => 'F',
            '%b' => 'M',
            '%W' => 'l',
            '%a' => 'D',
            '%Y' => 'Y',
            '%y' => 'y',
            '%m' => 'm',
            '%c' => 'n',
            '%d' => 'd',
            '%e' => 'j',
            '%H' => 'H',
            '%h' => 'h',
            '%i' => 'i',
            '%s' => 's',
            '%S' => 's',
            '%p' => 'A',
            '%%' => '%',
        ]);

        return $date->format($phpFormat);
    }

    private static function dateDiff($left, $right): ?int
    {
        if ($left === null || $right === null || $left === '' || $right === '') {
            return null;
        }

        try {
            $leftDate = Carbon::parse((string) $left)->startOfDay();
            $rightDate = Carbon::parse((string) $right)->startOfDay();
        } catch (\Throwable $e) {
            return null;
        }

        return $rightDate->diffInDays($leftDate, false);
    }

    private static function findInSet($needle, $haystack): int
    {
        if ($haystack === null || $haystack === '') {
            return 0;
        }

        $values = explode(',', (string) $haystack);
        foreach ($values as $index => $value) {
            if (trim($value) === (string) $needle) {
                return $index + 1;
            }
        }

        return 0;
    }

    private static function field($needle, array $haystack): int
    {
        foreach ($haystack as $index => $value) {
            if ((string) $value === (string) $needle) {
                return $index + 1;
            }
        }

        return 0;
    }
}
