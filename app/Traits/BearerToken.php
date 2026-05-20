<?php
namespace App\Traits;


use App\Models\SiteSetting;
use Illuminate\Support\Facades\Auth;

trait BearerToken
{
    /**
     * Get the Bearer Token from the external API.
     *
     * @param string $uid
     * @return string|null
     * @throws \Exception
     */
    public function getBearerToken(string $uid): ?string
    {
        $tokenCurl = curl_init();
        curl_setopt_array($tokenCurl, [
            CURLOPT_URL => 'https://dfnbd.net/API/getBearerToken',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_HTTPHEADER => [
                'username: DHAKAFIBERNET',
                'password: D@1ha9KfB5eRm3',
            ],
            CURLOPT_POSTFIELDS => [
                'app_key'       => '2je9aum2gscng80lpur07me6v2',
                'app_secret'    => '35r36iil5nm6q5m9hiad4dv12hb1roj3qdj6pe6rostbf8p9rfc',
                'com_id'        => '1',
                'uid'           => $uid
            ],
        ]);

        $tokenResponse = curl_exec($tokenCurl);

        if (curl_errno($tokenCurl)) {
            throw new \Exception('CURL Error: ' . curl_error($tokenCurl));
        }
        
        curl_close($tokenCurl);
        
        return $tokenResponse ?: null;
    }

}