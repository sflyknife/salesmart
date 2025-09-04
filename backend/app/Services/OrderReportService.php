<?php

namespace App\Services;

use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class OrderReportService implements IReportService
{
    // 'sales.quantity-(montly,yearly,weekly)', 'sales.amount-(montly,yearly,weekly)',

    public function generateReport(string $reportType, ?string $dateStart, ?string $dateEnd, $sort = 'asc'): array
    {
        if ($dateStart !== $dateEnd) {
            $startTimestamp = Carbon::parse($dateStart)->timestamp;
            $endTimestamp   = Carbon::parse($dateEnd)->timestamp;
        } else {
            $startTimestamp = 0;
            $endTimestamp   = 0;
        }

        $sql = $this->getAggregateSQL($reportType, $startTimestamp, $endTimestamp);

        $sql .= match ($sort) {
            'asc'   => ' ORDER BY "label" ASC',
            'desc'  => ' ORDER BY "label" DESC',
            default => throw new \InvalidArgumentException('Invalid sort order'),
        };

        $sql .= ' LIMIT 100';
        logger()->debug('SQL: ', ['sql' => $sql]);

        $results = DB::select($sql);
        // Format labels
        $results = array_map(function ($result) use ($reportType) {
            $result->label = match ($reportType) {
                'sales.quantity-monthly' => Carbon::parse($result->label)->format('F Y'),
                'sales.quantity-yearly'  => Carbon::parse($result->label)->format('Y'),
                'sales.quantity-weekly'  => Carbon::parse($result->label)->format('d M Y'),
                'sales.amount-monthly'   => Carbon::parse($result->label)->format('F Y'),
                'sales.amount-yearly'    => Carbon::parse($result->label)->format('Y'),
                'sales.amount-weekly'    => Carbon::parse($result->label)->format('d M Y'),
                default                  => throw new \InvalidArgumentException('Invalid report type'),
            };
            return $result;
        }, $results);
        return $results;
    }

    protected function getAggregateSQL(string $type, int $startTimestamp, int $endTimestamp): string
    {
        $startDateTime = $startTimestamp ? date('Y-m-d H:i:s', $startTimestamp) : '';
        $endDateTime   = $endTimestamp ? date('Y-m-d H:i:s', $endTimestamp) : '';

        $dateColumn = match ($type) {
            'sales.quantity-monthly', 'sales.amount-monthly' => 'DATE_TRUNC(\'month\', o.created_at)',
            'sales.quantity-yearly', 'sales.amount-yearly' => 'DATE_TRUNC(\'year\', o.created_at)',
            'sales.quantity-weekly', 'sales.amount-weekly' => 'DATE_TRUNC(\'week\', o.created_at)',
            default => throw new \InvalidArgumentException('Invalid report type'),
        };

        $valueColumn = match ($type) {
            'sales.quantity-monthly', 'sales.quantity-yearly', 'sales.quantity-weekly' => 'COUNT(o.id)',
            'sales.amount-monthly', 'sales.amount-yearly', 'sales.amount-weekly' => 'SUM(o.item_total)',
            default => throw new \InvalidArgumentException('Invalid report type'),
        };

        $sql = <<<SQL
            SELECT
                $dateColumn as label,
                $valueColumn as "value"
            FROM orders o
            WHERE
                o.created_at >= '$startDateTime'
                AND o.created_at <= '$endDateTime'
            GROUP BY label
        SQL;

        return $sql;
    }

    /**
     * Get the series name for the report
     * @param string $type
     * @return string
     */
    public function getSeriesName(string $type): string
    {
        return match ($type) {
            'sales.quantity-monthly', 'sales.quantity-yearly', 'sales.quantity-weekly' => 'Quantity',
            'sales.amount-monthly', 'sales.amount-yearly', 'sales.amount-weekly' => 'Amount',
            default => throw new \InvalidArgumentException('Invalid report type'),
        };
    }

}
