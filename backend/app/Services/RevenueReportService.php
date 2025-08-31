<?php

namespace App\Services;

use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class RevenueReportService implements IReportService
{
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
                'revenue.monthly'   => Carbon::parse($result->label)->format('F Y'),
                'revenue.yearly'    => Carbon::parse($result->label)->format('Y'),
                'revenue.quarterly' => Carbon::parse($result->label)->format('F Y'),
                'revenue.weekly'    => Carbon::parse($result->label)->format('d M Y'),
                default             => throw new \InvalidArgumentException('Invalid report type'),
            };
            return $result;
        }, $results);
        return $results;
    }

    protected function getAggregateSQL(string $type, int $startTimestamp, int $endTimestamp): string
    {
        $startDateTime = $startTimestamp ? date('Y-m-d H:i:s', $startTimestamp) : '';
        $endDateTime   = $endTimestamp ? date('Y-m-d H:i:s', $endTimestamp) : '';

        return match ($type) {
            'revenue.monthly'   => $this->getMonthlyRevenueSQL($startDateTime, $endDateTime),
            'revenue.yearly'    => $this->getYearlyRevenueSQL($startDateTime, $endDateTime),
            'revenue.quarterly' => $this->getQuarterlyRevenueSQL($startDateTime, $endDateTime),
            'revenue.weekly'    => $this->getWeeklyRevenueSQL($startDateTime, $endDateTime),
            default             => throw new \InvalidArgumentException('Invalid report type'),
        };
    }

    /**
     * Get the SQL query for monthly revenue
     */
    protected function getMonthlyRevenueSQL(string $startDateTime, string $endDateTime): string
    {
        $dateRangeWhereClause = ($startDateTime && $endDateTime)
            ? "o.created_at >= '$startDateTime' AND o.created_at <= '$endDateTime'"
            : '';

        return "SELECT
                    DATE_TRUNC('month', o.created_at) AS label,
                    SUM(o.item_total) AS value
                FROM orders o
                WHERE $dateRangeWhereClause
                GROUP BY label";

    }

    /**
     * Get the SQL query for yearly revenue
     */
    protected function getYearlyRevenueSQL(string $startDateTime, string $endDateTime): string
    {
        $dateRangeWhereClause = ($startDateTime && $endDateTime)
            ? "o.created_at >= '$startDateTime' AND o.created_at <= '$endDateTime'"
            : '';

        return "SELECT
                    DATE_TRUNC('year', o.created_at) AS label,
                    SUM(o.item_total) AS value
                FROM orders o
                WHERE $dateRangeWhereClause
                GROUP BY label";
    }

    /**
     * Get the SQL query for quarterly revenue
     */
    protected function getQuarterlyRevenueSQL(string $startDateTime, string $endDateTime): string
    {
        $dateRangeWhereClause = ($startDateTime && $endDateTime)
            ? "o.created_at >= '$startDateTime' AND o.created_at <= '$endDateTime'"
            : '';

        return "SELECT
                    DATE_TRUNC('quarter', o.created_at) AS label,
                    SUM(o.item_total) AS value
                FROM orders o
                WHERE $dateRangeWhereClause
                GROUP BY label";
    }

    /**
     * Get the SQL query for weekly revenue
     */
    protected function getWeeklyRevenueSQL(string $startDateTime, string $endDateTime): string
    {
        $dateRangeWhereClause = ($startDateTime && $endDateTime)
            ? "o.created_at >= '$startDateTime' AND o.created_at <= '$endDateTime'"
            : '';

        return "SELECT
                    DATE_TRUNC('week', o.created_at) AS label,
                    SUM(o.item_total) AS value
                FROM orders o
                WHERE $dateRangeWhereClause
                GROUP BY label";
    }


    public function getSeriesName(string $reportType): string
    {
        return match ($reportType) {
            'revenue.monthly'   => 'Monthly Revenue',
            'revenue.yearly'    => 'Yearly Revenue',
            'revenue.quarterly' => 'Quarterly Revenue',
            'revenue.weekly'    => 'Weekly Revenue',
            default             => throw new \InvalidArgumentException('Invalid report type'),
        };
    }

}
