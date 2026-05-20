<?php

namespace App\Console\Commands;


use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use App\Models\Branch;

class BranchCron extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'branch:cron';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        \Log::info("Cron job executed at: " . now());

        $data = Http::get('https://erp.dfnbd.net/API/get_com_info/All/Enable/1/500');

        foreach($data['data'] as $branche){

            Branch::updateOrInsert([
                'erp_id'            => $branche['id'],
                'company_name'      => $branche['company_name'],
                'name'              => $branche['company_name'],
                'address'           => $branche['address'],
                'phone'             => $branche['mobile'],
                'email'             => $branche['email'],
                'lat'               => $branche['lat'],
                'lon'               => $branche['lon'],
            ]);

        }
    }
}
