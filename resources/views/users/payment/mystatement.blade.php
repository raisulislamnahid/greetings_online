<!DOCTYPE html>
<html>
<head>
<meta http-equiv="content-type" content="text/html; charset=UTF-8">
    <title>Accounts Statement</title>
    <style>
        .main {
            width: 100%;
            height: auto;
            background-color: #ffffff;
            margin: 0 auto;
            /*border: 1px solid black;*/
        }
        
        .company_name {
            font-family: 'Lucida Calligraphy';
            font-size: 14px;
            text-align: center;
        }
        
        .content {
            width: 100%;
            height: auto;
            text-align: center;
            margin: 0 auto;
        }
        
        .centtr {
            margin-top: 20px;
            overflow: hidden;
            height: auto;
            width: 11in;
            padding: 10px;
            border: 2px solid;
        }
        
        table {
            table-layout: fixed;
        }
        
        td {
            word-wrap: break-word
        }
        
        div.com_name {
            font-family: Cambria, "Hoefler Text", "Liberation Serif", Times, "Times New Roman", serif;
            text-align: center;
        }
        
        .cas_span {
            font-family: Cambria, "Hoefler Text", "Liberation Serif", Times, "Times New Roman", serif;
            text-align: center;
            font-size: 19px;
        }
        
        .cname_text {
            font-family: Cambria, "Hoefler Text", "Liberation Serif", Times, "Times New Roman", serif;
            font-size: 2.5em;
            margin-bottom: -50;
        }
        
        h1 {
            font-family: Cambria, "Hoefler Text", "Liberation Serif", Times, "Times New Roman", serif;
            margin-bottom: -20;
        }
        
        .print-button {
            margin: 20px;
            padding: 10px 20px;
            background-color: #4CAF50;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
        }
        
        .print-button:hover {
            background-color: #45a049;
        }
        
        @media print {
            .print-button {
                display: none;
            }
        }
    </style>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script type="text/javascript">
        function printPage() {
            window.print();
        }
        
        $(document).ready(function() {
            // Calculate sums
            let invoiceSum = 0;
            let recSum = 0;
            let balanceSum = 0;
            
            $('tbody tr').each(function() {
                const invoiceAmount = parseFloat($(this).find('td:nth-child(4)').text()) || 0;
                const recAmount = parseFloat($(this).find('td:nth-child(5)').text()) || 0;
                const balance = parseFloat($(this).find('td:nth-child(6)').text()) || 0;
                
                invoiceSum += invoiceAmount;
                recSum += recAmount;
                balanceSum += balance;
            });
            
            // Update the total row
            $('table:last tr td:nth-child(4) b').text(invoiceSum.toFixed(2));
            $('table:last tr td:nth-child(5) b').text(recSum.toFixed(2));
            $('table:last tr td:nth-child(6) b').text(balanceSum.toFixed(2));
        });
    </script>
</head>
    
<body bgcolor="#FFFFFF">
    <center>
        <a href="{{ url('/customer/payment-history') }}" class="print-button" >Back</a> <button class="print-button" onclick="printPage()">Print Statement</button> 
        <div class="centtr">
                        <div style="text-align:center; margin-bottom:10px">
                <div>
                    <div class="com_name">
                        <div class="cname_text"><b>Dhaka Fiber Net Ltd.(Head Office)</b>
                        </div>House #89/2, West Panthapath, Haque Chamber, Suit # 10-A,B,C, Dhaka-1215.<br> Phone: 01866975621,01866975622, Url: www.dfnbd.net, E-mail: support@dfnbd.net                    </div><br>
                    <span class="cas_span"><b><u>Client Accountability Statement</u></b></span><br>
                    <span style="font-family:'Lucida Calligraphy'; font-size:15px;">
                                            </span>
                </div>
            </div>
            <hr>
            <div style="text-align:center; margin-bottom:10px">
                <div class="com_name">
                    <div class="cas_span"><b><u>Client Information</u></b>
                    </div>
                </div>
				@php
				$uid = rand(111111, 999999);
				$client_id = Session::get('client_id');
			
				// Generate cache keys
				$tokenCacheKey = 'bearer_token_' . $client_id;
				$userCacheKey = 'user_data_' . $client_id;
			
				// Step 1: Fetch Bearer Token (with caching)
				if (Cache::has($tokenCacheKey)) {
					// Retrieve the bearer token from the cache
					$bearerToken = Cache::get($tokenCacheKey);
				} else {
					// Fetch the bearer token from the API
					$tokenCurl = curl_init();
					curl_setopt_array($tokenCurl, [
						CURLOPT_URL => 'https://erp.dfnbd.net/API/getBearerToken',
						CURLOPT_RETURNTRANSFER => true,
						CURLOPT_POST => true,
						CURLOPT_HTTPHEADER => [
							'username: DHAKAFIBERNET',
							'password: D@1ha9KfB5eRm3',
						],
						CURLOPT_POSTFIELDS => [
							'app_key'    => '2je9aum2gscng80lpur07me6v2',
							'app_secret' => '35r36iil5nm6q5m9hiad4dv12hb1roj3qdj6pe6rostbf8p9rfc',
							'com_id'     => '1',
							'uid'        => $uid,
						],
					]);
			
					$tokenResponse = curl_exec($tokenCurl);
					if (curl_errno($tokenCurl)) {
						Log::error('CURL Error: ' . curl_error($tokenCurl));
						return back()->with('error', 'Failed to get Bearer Token.');
					}
					curl_close($tokenCurl);
			
					$tokenData = json_decode($tokenResponse, true);
					$bearerToken = $tokenData['data']['token'] ?? null;
			
					if (!$bearerToken) {
						Log::error('Bearer Token Error: ' . $tokenResponse);
						return back()->with('error', 'Invalid Bearer Token response.');
					}
			
					// Store the bearer token in the cache for 60 minutes (adjust as needed)
					Cache::put($tokenCacheKey, $bearerToken, 60);
				}
			
				// Step 2: Fetch User Data (with caching)
				if (Cache::has($userCacheKey)) {
					// Retrieve the user data from the cache
					$userData = Cache::get($userCacheKey);
				} else {
					// Fetch the user data from the API
					$userCurl = curl_init();
					curl_setopt_array($userCurl, [
						CURLOPT_URL => 'https://erp.dfnbd.net/API/get_client_info',
						CURLOPT_RETURNTRANSFER => true,
						CURLOPT_POST => true,
						CURLOPT_HTTPHEADER => [
							'Authorization: Bearer ' . $bearerToken,
						],
						CURLOPT_POSTFIELDS => [
							'uid'       => $uid,
							'client_id' => $client_id,
						],
					]);
			
					$userResponse = curl_exec($userCurl);
					if (curl_errno($userCurl)) {
						Log::error('CURL Error: ' . curl_error($userCurl));
						toast('Failed to authenticate user.', 'success');
						return back();
					}
					curl_close($userCurl);
			
					$userData = json_decode($userResponse, true);
			
					// Store the user data in the cache for 60 minutes (adjust as needed)
					Cache::put($userCacheKey, $userData, 60);
				}
			
				// dd($userData);
			@endphp
                <div align="center" class="com_name">
                <div align="center">
                    <table style="width: 80%; text-align: left;">
                        <tbody><tr>
                            <td style="width: 5rem">Name</td>
                            <td style="width: 10px;">:</td>
                            <td style="width: 380px;">
                                <strong>{{ $userData['data']['0']['name'] }}</strong>
                            </td>
                            <td width="50px"></td>
                            <td style="width: 7rem">PPPoE UserID</td>
                            <td style="width: 10px;">:</td>
                            <td style="width: 210px;">
                                {{ $userData['data']['0']['pop_1'] }}                            </td>
                        </tr>
                        <tr>
                            <td style="width: 5rem">Address</td>
                            <td style="width: 10px;">:</td>
                            <td style="width: 380px;">
								{{ $userData['data']['0']['apartment_no'] ?? 'N/A' }} {{  $userData['data']['0']['apartment_name_1'] ?? 'N/A' }} {{  $userData['data']['0']['area_1'] ?? 'N/A' }}                          </td>
                            <td width="50px"></td>
                            <td style="width: 7rem">IP Address</td>
                            <td style="width: 10px;">:</td>
                            <td>
                                {{ $userData['data']['0']['ip'] }}                         </td>
                        </tr>
                        <tr>
                            <td style="width: 5rem">Contact</td>
                            <td style="width: 10px;">:</td>
                            <td style="width: 380px;">
                                {{ $userData['data']['0']['mobile'] }}                            </td>
                            <td width="50px"></td>
                            <td style="width: 7rem">MAC Address</td>
                            <td style="width: 10px;">:</td>
                            <td>
                                {{ $userData['data']['0']['mac_1'] }} (Active)
                            </td>
                        </tr>
                    </tbody></table>
                    </div>
                </div>
            </div>
                        <hr>
            <div style="text-align:center; margin-bottom:10px">
                <div class="com_name">
                    <div class="cas_span"><b>Statement Table</b>
                    </div>
                </div>
            </div>


            <div style=" margin:0 auto; width:auto; height:auto; overflow:hidden;">
                <div class="main">
                    <div class="content">
                        <table cellspacing="1" cellpadding="1" style="font-size:11px;font-family:Verdana, Arial, Helvetica, sans-serif, 'Comic Sans MS'; width:100%; padding:2px;border:1px solid #C7E3C7;">
                            <thead>
                                <tr style="background-color:#C7E3C7;font-size:11px;">
                                    <th align="center" style="width: 15px;">SL</th>
                                    <th align="center" style="width: 25px;">Bill ID</th>
                                    <th align="center" style="width: 200px;">Description</th>
                                    <th align="center" style="width: 45px;">Invoice amount<br>(tk)</th>
                                    <th align="center" style="width: 45px;">Rec Amount<br>(tk)</th>
                                    <th align="center" style="width: 45px;">Balance<br>(tk)</th>
                                    <th align="center" style="width: 60px;">Remarks</th>
                                </tr>
                            </thead>
                        </table>
                        <table cellspacing="1" cellpadding="1" style="font-size:11px;font-family:Verdana, Arial, Helvetica, sans-serif, 'Comic Sans MS'; width:100%; padding:2px;border:1px solid #C7E3C7;">
                                                        <tbody>
                            @foreach ($statements as $statement)
                            <tr style="background-color:#EEEEFF;">
                                <td align="center" style="width: 15px;">
                                    1                                
                                </td>
                                <td align="center" style="width: 25px;">
                                    {{ $statement['order_id'] }}                                
                                </td>
                                <td align="left" style="width: 200px;">
                                    {{ $statement['description'] }}
                                    							
                                </td>
                                <td align="center" style="width: 45px;">
                                    {{ $statement['invoice_amount'] ?? '' }}
                                </td>
                                <td align="center" style="width: 45px;">
                                    {{ $statement['rec_amount'] ?? '' }}                                
                                </td>
                                <td align="center" style="width: 45px;">
                                    {{ $statement['balance'] }}
                                </td>
                                <td align="center" style="width: 60px;">
                                   {{ $statement['remark'] }}                                 
                                </td>
                            </tr>
                            @endforeach                            
                        </tbody></table>
                        <table style="font-size:11px;font-family:Verdana, Arial, Helvetica, sans-serif, 'Comic Sans MS'; width:100%; padding:0px;border:1px solid #C7E3C7;margin-bottom: 100px;">
                            <tbody><tr style="background-color:#03D9EB;">
                                <td align="center" style="width: 15px;"> </td>
                                <td align="center" style="width: 25px;"> </td>
                                <td align="right" style="width: 200px;"><b>Total = </b></td>
                                <td align="center" style="width: 45px;">
                                    <b>0.00</b> </td>
                                <td align="center" style="width: 45px;">
                                    <b>0.00</b>
                                </td>
                                <td align="center" style="width: 45px;">
                                    <b>0.00</b> </td>
                                <td align="center" style="width: 60px;"></td>
                                    
                            </tr>
                        </tbody></table>
                    </div>
                </div>
            </div>
        </div>
        "This is system generated statement and signature not required"
    </center>
</body></html>