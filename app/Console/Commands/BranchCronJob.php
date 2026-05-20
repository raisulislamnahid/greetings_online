<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use App\Models\Branch;

class BranchCronJob extends Command
{
    protected $signature = 'app:branch-cron-job';
    protected $description = 'Sync branches from ERP API';

    public function handle()
    {
      
        $response = Http::get('https://erp.dfnbd.net/API/get_com_info/All/Enable/1/500');

        if ($response->successful()) {
            $data = $response->json();

            if (!isset($data['data']) || empty($data['data'])) {
                return;
            }

            

            foreach ($data['data'] as $branche) {
                Branch::updateOrInsert(
                    ['erp_id' => $branche['id']],
                    [
                        'company_name' => $branche['company_name'],
                        'name'         => $branche['company_name'],
                        'address'      => $branche['address'],
                        'phone'        => $branche['mobile'] ?? null,
                        'email'        => $branche['email'] ?? null,
                        'lat'          => $branche['lat'] ?? null,
                        'lon'          => $branche['lon'] ?? null,
                    ]
                );
            }

           
        } else {
            
        }
    }
}
