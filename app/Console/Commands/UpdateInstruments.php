<?php

namespace App\Console\Commands;

use App\Models\Instrument;
use GuzzleHttp\Client;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class UpdateInstruments extends Command
{
    protected $signature = 'update:instruments';
    protected $description = 'Update instruments in the database using GraphQL';

    public function handle()
    {
        $instruments = Instrument::pluck('symbol')->toArray();
        $httpClient = new Client();

        foreach ($instruments as $symbol) {

            try {
                $graphqlQuery = <<<GRAPHQL
                query Query(\$slug: String!, \$instrumentType: InstrumentType!) {
                    instrumentPage(slug: \$slug, instrumentType: \$instrumentType) {
                        priceOverview {
                            price,
                            deltaPrice,
                            deltaPricePercent
                        },
                        overview {
                            about {
                                name,
                                logo,
                                description
                            },
                            performanceHistory(scope: INDUSTRY, period: threeMonths) {
                                dayRange {
                                    low,
                                    high
                                },
                                fiftyTwoWeekRange {
                                    low,
                                    high
                                },
                                eps {
                                    value
                                },
                                dividendYield {
                                    value
                                },
                                nextEarningsDate,
                                open,
                                previousClose,
                            },
                            fundamentals {
                                marketCap {
                                    value,
                                },
                                revenue {
                                    value,
                                },
                                peRatio {
                                    value
                                }
                            }
                        },
                    },
                    instrumentsQuote(symbols: [\$slug]) {
                        volume,
                        averageVolume
                    }
                }
                GRAPHQL;

                $variables = [
                    'slug' => $symbol,
                    'instrumentType' => 'stock',
                ];

                $response = $httpClient->post('https://stocklytics.com/graphql', [
                    'json' => [
                        'query' => $graphqlQuery,
                        'variables' => $variables,
                    ],
                ]);

                $updatedData = json_decode($response->getBody(), true);

                if (!is_null($updatedData['data'])) {
                    // Map all columns from the GraphQL response
                    $instrumentData = [
                        //price Info
                        'price' => $updatedData['data']['instrumentPage']['priceOverview']['price'] ?? 0,
                        'delta_price' => $updatedData['data']['instrumentPage']['priceOverview']['deltaPrice']  ?? 0,
                        'deltaPricePercent' => $updatedData['data']['instrumentPage']['priceOverview']['deltaPricePercent']  ?? 0,
                        //Company Info
                        'icon' => $updatedData['data']['instrumentPage']['overview']['about']['logo'] ?? '',
                        'company_name' => $updatedData['data']['instrumentPage']['overview']['about']['name'] ?? '',
                        'description' => $updatedData['data']['instrumentPage']['overview']['about']['description'] ?? '',

                        //Volume Info
                        'volume' => $updatedData['data']['instrumentPage']['instrumentsQuote'][0]['volume'] ?? 0,
                        'average_volume' => $updatedData['data']['instrumentPage']['instrumentsQuote'][0]['averageVolume'] ?? 0,

                        //Fundamentals Info
                        'market_cap' => $updatedData['data']['instrumentPage']['overview']['fundamentals']['marketCap']['value'] ?? 0,
                        'revenue' => $updatedData['data']['instrumentPage']['overview']['fundamentals']['revenue']['value'] ?? 0,
                        'peRatio' => $updatedData['data']['instrumentPage']['overview']['fundamentals']['marketCap']['peRatio'] ?? 0,

                        //Performance History Info
                        'performance_history_high' => $updatedData['data']['instrumentPage']['overview']['performanceHistory']['dayRange']['high'] ?? 0,
                        'performance_history_low' => $updatedData['data']['instrumentPage']['overview']['performanceHistory']['dayRange']['low'] ?? 0,

                        'performance_history_open' => $updatedData['data']['instrumentPage']['overview']['performanceHistory']['open'] ?? 0,
                        'performance_history_previous_close' => $updatedData['data']['instrumentPage']['overview']['performanceHistory']['previousClose'] ?? 0,

                        '52_week_high' => $updatedData['data']['instrumentPage']['overview']['performanceHistory']['fiftyTwoWeekRange']['high'] ?? 0,
                        '52_week_low' => $updatedData['data']['instrumentPage']['overview']['performanceHistory']['fiftyTwoWeekRange']['low'] ?? 0,

                        'earnings_per_share_eps' => $updatedData['data']['instrumentPage']['overview']['performanceHistory']['eps']['value'] ?? 0,

                        'sector' => $updatedData['data']['instrumentPage']['overview']['fundamentals']['sector'] ?? '',
                        'date_updated' => now(),
                        'exchange' => $updatedData['data']['instrumentPage']['overview']['exchange'] ?? '',
                    ];

                    Instrument::where('symbol', $symbol)->update($instrumentData);
                }
            } catch (\Throwable $th) {
                //throw $th;
                Log::error($th->getMessage());
            }
        }
    }
}
