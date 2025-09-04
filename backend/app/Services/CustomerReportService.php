<?php

namespace App\Services;

use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class CustomerReportService implements IReportService
{
    /**
     * @inheritDoc
     */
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
            'asc'   => ' ORDER BY "value" ASC',
            'desc'  => ' ORDER BY "value" DESC',
            default => throw new \InvalidArgumentException('Invalid sort order'),
        };

        $sql .= ' LIMIT 10';
        logger()->debug('SQL: ', ['sql' => $sql]);

        $results = DB::select($sql);
        return $results;
    }


    /**
     * Get the SQL query for the aggregate report
     * @param string $type
     * @param int $startTimestamp
     * @param int $endTimestamp
     * @return string The SQL query
     */
    protected function getAggregateSQL(string $type, int $startTimestamp, int $endTimestamp): string
    {
        $startDateTime = $startTimestamp ? date('Y-m-d H:i:s', $startTimestamp) : '';
        $endDateTime   = $endTimestamp ? date('Y-m-d H:i:s', $endTimestamp) : '';

        // Supported types: 'customer.sales-quantity', 'customer.sale-amount'
        return match ($type) {
            'customer.sales-quantity' => $this->getSaleQuantitySQL($startDateTime, $endDateTime),
            'customer.sale-amount'    => $this->getSaleAmountSQL($startDateTime, $endDateTime),
            default                   => throw new \InvalidArgumentException('Invalid report type'),
        };
    }

    /**
     * Get the SQL query for customer sales quantity
     * @param string $startDateTime
     * @param string $endDateTime
     * @return string The SQL query
     */
    protected function getSaleQuantitySQL(string $startDateTime, string $endDateTime): string
    {
        $dateRangeWhereClause = ($startDateTime && $endDateTime)
            ? "o.created_at >= '$startDateTime' AND o.created_at <= '$endDateTime'"
            : '';

        return <<<SQL
            SELECT
                c.id,
                CONCAT(c.first_name, ' ', c.last_name) AS label,
                COUNT(o.id) AS value
            FROM
                users c
            JOIN
                orders o ON c.id = o.user_id
            WHERE
                $dateRangeWhereClause
            GROUP BY
                c.id, label
        SQL;
    }

    /**
     * Get the SQL query for customer sales amount
     * @param string $startDateTime
     * @param string $endDateTime
     * @return string The SQL query
     */
    protected function getSaleAmountSQL(string $startDateTime, string $endDateTime): string
    {
        $dateRangeWhereClause = ($startDateTime && $endDateTime)
            ? "o.created_at >= '$startDateTime' AND o.created_at <= '$endDateTime'"
            : '';

        return <<<SQL
            SELECT
                c.id,
                CONCAT(c.first_name, ' ', c.last_name) AS label,
                SUM(o.grand_total) AS value
            FROM
                users c
            JOIN
                orders o ON c.id = o.user_id
            WHERE
                $dateRangeWhereClause
            GROUP BY
                c.id, label
        SQL;
    }

    /**
     * @inheritDoc
     */
    public function getSeriesName(string $reportType): string
    {
        return match ($reportType) {
            'customer.sales-quantity' => 'Purchases',
            'customer.sale-amount'    => 'Spent',
            default                   => throw new \InvalidArgumentException('Invalid report type'),
        };
    }

}
