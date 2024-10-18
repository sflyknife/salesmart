<?php

namespace App\Services;

use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class ProductReportService implements IReportService
{
    /**
     * @inheritDoc
     */
    public function generateReport(string $reportType, string|null $dateStart, string|null $dateEnd, $sort = 'asc'): array
    {
        if ($dateStart !== $dateEnd) {
            $startTimestamp = Carbon::parse($dateStart)->timestamp;
            $endTimestamp = Carbon::parse($dateEnd)->timestamp;
        } else {
            $startTimestamp = 0;
            $endTimestamp = 0;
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
     */
    protected function getAggregateSQL(string $type, int $startTimestamp, int $endTimestamp): string
    {
        $startDateTime = $startTimestamp ? date('Y-m-d H:i:s', $startTimestamp) : '';
        $endDateTime = $endTimestamp ? date('Y-m-d H:i:s', $endTimestamp) : '';

        return match ($type) {
            'product.sales-quantity' => $this->getSaleQuantitySQL($startDateTime, $endDateTime),
            'product.sale-amount'    => $this->getSaleAmountSQL($startDateTime, $endDateTime),
            'product.reviews'        => $this->getReviewsSQL($startDateTime, $endDateTime),
            default                  => throw new \InvalidArgumentException('Invalid report type'),
        };
    }

    /**
     * Get the SQL query for product sales quantity
     */
    protected function getSaleQuantitySQL(string $startDateTime, string $endDateTime): string
    {
        $dateRangeWhereClause = ($startDateTime && $endDateTime)
            ? "o.created_at >= '$startDateTime' AND o.created_at <= '$endDateTime'"
                : '1=1'
        ;

        return <<<SQL
            SELECT
                p.id as product_id,
                p.title as label,
                SUM(oi.quantity) AS "value"
            FROM
                orders o
                JOIN order_items oi ON o.id = oi.order_id
                JOIN products p ON oi.product_id = p.id
            WHERE
                $dateRangeWhereClause
                AND p.deleted_at IS NULL
            GROUP BY
                p.id, p.title
        SQL;
    }

    /**
     * Get the SQL query for product sales amount
     */
    protected function getSaleAmountSQL(string $startDateTime, string $endDateTime): string
    {
        $dateRangeWhereClause = ($startDateTime && $endDateTime)
            ? "o.created_at >= '$startDateTime' AND o.created_at <= '$endDateTime'"
                : '1=1'
        ;
        return <<<SQL
            SELECT
                p.id as product_id,
                p.title as label,
                SUM(oi.quantity * COALESCE(p.sale_price, p.price)) AS "value"
            FROM
                orders o
                JOIN order_items oi ON o.id = oi.order_id
                JOIN products p ON oi.product_id = p.id
            WHERE
                $dateRangeWhereClause
                AND p.deleted_at IS NULL
            GROUP BY
                p.id, p.title
        SQL;
    }

    /**
     * Get the SQL query for product reviews
     */
    protected function getReviewsSQL(string $startDateTime, string $endDateTime): string
    {
        /// Aggregate from product_reviews
        $dateRangeWhereClause = ($startDateTime && $endDateTime)
            ? "pr.created_at >= '$startDateTime' AND pr.created_at <= '$endDateTime'"
                : '1=1'
        ;
        return <<<SQL
            SELECT
                p.id as product_id,
                p.title as label,
                avg(rating) as "value"
            FROM
                product_reviews pr
                JOIN products p ON pr.product_id = p.id
            WHERE
                $dateRangeWhereClause
                AND p.deleted_at IS NULL
            GROUP BY
                p.id, p.title
        SQL;
    }

    /**
     * @inheritDoc
     */
    public function getSeriesName(string $reportType): string
    {
        return match ($reportType) {
            'product.sales-quantity' => 'Sales Quantity',
            'product.sale-amount'    => 'Sale Amount',
            'product.reviews'        => 'Average Rating',
            default                  => throw new \InvalidArgumentException('Invalid report type'),
        };
    }
}
