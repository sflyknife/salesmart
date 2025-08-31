<?php

namespace App\Services;

use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class CategoryReportService implements IReportService
{
    // 'category.sales-quantity', 'category.sale-amount',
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

    protected function getAggregateSQL(string $type, int $startTimestamp, int $endTimestamp): string
    {
        $startDateTime = $startTimestamp ? date('Y-m-d H:i:s', $startTimestamp) : '';
        $endDateTime   = $endTimestamp ? date('Y-m-d H:i:s', $endTimestamp) : '';

        return match ($type) {
            'category.sales-quantity' => $this->getSaleQuantitySQL($startDateTime, $endDateTime),
            'category.sale-amount'    => $this->getSaleAmountSQL($startDateTime, $endDateTime),
            default                   => throw new \InvalidArgumentException('Invalid report type'),
        };
    }

    protected function getSaleQuantitySQL(string $startDateTime, string $endDateTime): string
    {
        $dateRangeWhereClause = ($startDateTime && $endDateTime)
            ? "o.created_at >= '$startDateTime' AND o.created_at <= '$endDateTime'"
            : '';

        return <<<SQL
            SELECT
                c.title AS label,
                SUM(oi.quantity) AS value
            FROM
                orders o
                JOIN order_items oi ON o.id = oi.order_id
                JOIN products p ON oi.product_id = p.id
                JOIN category_product cp ON p.id = cp.product_id
                JOIN categories c ON cp.category_id = c.id
            WHERE
                $dateRangeWhereClause
            GROUP BY
                label
        SQL;
    }

    protected function getSaleAmountSQL(string $startDateTime, string $endDateTime): string
    {
        $dateRangeWhereClause = ($startDateTime && $endDateTime)
            ? "o.created_at >= '$startDateTime' AND o.created_at <= '$endDateTime'"
            : '';

        return <<<SQL
            SELECT
                c.title AS label,
                SUM(oi.quantity * COALESCE(oi.sale_price, p.price))
                AS value
            FROM
                orders o
                JOIN order_items oi ON o.id = oi.order_id
                JOIN products p ON oi.product_id = p.id
                JOIN category_product cp ON p.id = cp.product_id
                JOIN categories c ON cp.category_id = c.id
            WHERE
                $dateRangeWhereClause
            GROUP BY
                label
        SQL;
    }

    public function getSeriesName(string $type): string
    {
        return match ($type) {
            'category.sales-quantity' => 'Quantity',
            'category.sale-amount'    => 'Amount',
            default                   => throw new \InvalidArgumentException('Invalid report type'),
        };
    }
}
