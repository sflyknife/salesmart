<?php

declare(strict_types=1);

namespace App\GraphQL\Queries\Admin;

use App\Entities\AIPrompt;
use App\Models\User;
use App\Services\CategoryReportService;
use App\Services\CustomerReportService;
use App\Services\IAIServiceProvider;
use App\Services\IReportService;
use App\Services\OrderReportService;
use App\Services\ProductReportService;
use App\Services\RevenueReportService;
use Carbon\Carbon;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;

final readonly class ReportAI
{
    /** @param  array{}  $args */
    public function __invoke(null $_, array $args)
    {

        /** @var User $user */
        $user        = Auth::user();
        $promptInput = trim($args['prompt']);

        // Supported reports
        $supportedReports = [
            'revenue.monthly', 'revenue.yearly', 'revenue.quarterly', 'revenue.weekly',
            'customer.sales-quantity', 'customer.sale-amount',
            'sales.quantity-[monthly,yearly,weekly]', 'sales.amount-[monthly,yearly,weekly]',
            'product.sales-quantity', 'product.sale-amount', 'product.reviews',
            'category.sales-quantity', 'category.sale-amount',
        ];

        // Supported chart types
        $supportedChartType = ['line', 'bar', 'pie'];

        $prompt = "Try to extract the report type and chart type from the input: >>>
            $promptInput
        <<<";
        $prompt .= "If date or time is not mentioned in the input, set dateStart and dateEnd to null.\n";
        $prompt .= "The current date is " . date('Y-m-d') . ".\n";
        $prompt .= (' Supported reports: ' . implode(', ', $supportedReports) . '. Supported chart types: ' . implode(', ', $supportedChartType) . ".\n");
        $prompt .= 'Output a JSON string only with the format: {report: "report_type", chart: "chart_type", dateStart?: "YYYY-MM-DD HH:mm:ss", dateEnd?: "YYYY-MM-DD HH:mm:ss", reportName: string, sort: "asc"|"desc"}.' . "\n";
        $prompt .= 'If the input is not related to the supported reports, output an JSON string only with {error: string};';

        $promptId = sha1("{$user->id}:$prompt");

        $response = Cache::remember($promptId, now()->addMinutes(5), function () use ($promptId, $prompt) {
            /** @var IAIServiceProvider $service */
            $service = App::make(IAIServiceProvider::class);

            $aiPrompt = new AIPrompt(
                content: $prompt,
                background: 'The user wants to generate a report from the system.',
                maxTokens: 500,
            );

            return $service->getFastModelResults($aiPrompt);
        });

        $title      = 'Sorry, but we could not generate a report your inputs, please try to explain it in a different way.';
        $entries    = [];
        $error      = null;
        $chartType  = 'bar';
        $dateStart  = Carbon::now()->subYear(1)->format('Y-m-d H:i:s');
        $dateEnd    = Carbon::now()->format('Y-m-d H:i:s');
        $seriesName = 'Value';
        $reportType = null;

        logger('AI Report Response: ', ['response' => $response]);
        try {
            $obj = json_decode($response->content, true);
            if (isset($obj['error'])) {
                $error = $obj['error'];
                throw new \Exception($error);
            }
            if (empty($obj['report']) || empty($obj['chart'])) {
                $error = 'We could not understand the report type or chart type from your input.';
                throw new \Exception($error);
            }

            $reportType = $obj['report'];
            $dateStart  = $obj['dateStart'] ?? $dateStart;
            $dateEnd    = $obj['dateEnd']   ?? $dateEnd;
            $sortOrder  = $obj['sort']      ?? 'asc';
            $chartType  = $obj['chart'];

            $title = $obj['reportName'] ?? 'Report';

            /** @var IReportService */
            $service = match ($reportType) {
                'product.sales-quantity', 'product.sale-amount', 'product.reviews' => App::make(ProductReportService::class),
                'customer.sales-quantity', 'customer.sale-amount' => App::make(CustomerReportService::class),
                'revenue.monthly', 'revenue.yearly', 'revenue.quarterly', 'revenue.weekly' => App::make(RevenueReportService::class),
                'category.sales-quantity', 'category.sale-amount' => App::make(CategoryReportService::class),
                default => str_starts_with($reportType, 'sales.') ? App::make(OrderReportService::class) : null,
            };

            if (!$service) {
                $error = 'The report type is not supported.';
                throw new \Exception($error);
            }

            $entries    = $service->generateReport($reportType, $dateStart, $dateEnd, $sortOrder);
            $seriesName = $service->getSeriesName($reportType);

        } catch (\Exception $e) {
            logger('AI Report Response Error: ', ['error' => $e->getMessage()]);
        }

        logger('AI Report Result: ', ['title' => $title, 'entries' => $entries, 'error' => $error]);

        return [
            'id'             => sha1($promptInput),
            'entries'        => $entries,
            'title'          => $title,
            'error'          => $error,
            'chartType'      => $chartType ?: 'Error',
            'reportType'     => $reportType ?: 'Error',
            'seriesName'     => $seriesName,
            'startTimestamp' => Carbon::parse($dateStart)->timestamp * 1000,
            'endTimestamp'   => Carbon::parse($dateEnd)->timestamp   * 1000,
        ];
    }
}
