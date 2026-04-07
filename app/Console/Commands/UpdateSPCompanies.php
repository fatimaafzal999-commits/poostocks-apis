<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use App\Models\Instrument;
use Carbon\Carbon;

class UpdateSPCompanies extends Command
{
    protected $signature = 'update:sp-companies';
    protected $description = 'Update S&P companies from RESTful API quarterly';

    public function handle()
    {
        $response = Http::get('https://www.wikitable2json.com/api/List_of_S%26P_500_companies?table=0&lang=en&cleanRef=false');
        $data = $response->json();

        foreach ($data[0] as $companyData) {
            $symbol = $companyData[0];

            $company = Instrument::updateOrCreate(
                ['symbol' => $symbol],
                [
                    'security' => $companyData[1] ?? '',
                    'gics_sector' => $companyData[2] ?? '',
                    'gics_sub_industry' => $companyData[3] ?? '',
                    'hq_location' => $companyData[4] ?? '',
                    'date_added' => $companyData[5] ?? '',
                    'cik' => $companyData[6] ?? '',
                    'founded' => $companyData[7] ?? '',
                    'date_updated' => Carbon::now(),
                    'type' => 'stocks',
                    //
                    'price' => 0,
                    'market_cap' => 0,
                    'volume' => 0,
                    '52_week_high' => 0,
                    '52_week_low' => 0,
                    'earnings_per_share_eps' => 0,
                ]
            );

            $this->info("Company {$symbol} updated/created successfully");
        }

        $this->info('Update completed.');
    }
}
