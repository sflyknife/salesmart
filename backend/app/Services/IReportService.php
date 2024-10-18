<?php

namespace App\Services;

/**
 * Interface IReportService for the report service that generates reports.
 * @package App\Services
 */
interface IReportService
{
    /**
     * Generate a report by given the report type, date range, and sort order.
     * @param string $reportType Report type
     * @param string|null $dateStart Report start date
     * @param string|null $dateEnd Report end date
     * @param string $sort Sort order
     * @return array The report data
     */
    public function generateReport(
        string $reportType,
        string|null $dateStart,
        string|null $dateEnd,
        $sort = 'asc',
    ): array;

    /**
     * Get the series name for the report.
     * @param string $reportType The report type
     * @return string The series name
     */
    public function getSeriesName(
        string $reportType,
    ): string;
}
