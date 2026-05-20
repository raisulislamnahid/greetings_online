<?php

namespace App\Http\Controllers\Customer;
use Illuminate\Pagination\LengthAwarePaginator;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Cache;
use Log;
use Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Http;
use Devfaysal\BangladeshGeocode\Models\Division;
use Devfaysal\BangladeshGeocode\Models\District;
use Devfaysal\BangladeshGeocode\Models\Upazila;

class TicketController extends Controller
{
    

    public function ticketes(Request $request)
    {
        $uid = rand(111111, 999999);
        $client_id = $request->session()->get('client_id');
    
        // Generate cache keys
        $tokenCacheKey = 'ticketes_bearer_token_' . $client_id;
        $ticketsCacheKey = 'tickets_data_' . $client_id;
    

        if (Cache::has($tokenCacheKey)) {

            $bearerToken = Cache::get($tokenCacheKey);
        } else {

            
    

            // Cache::put($tokenCacheKey, $bearerToken, 60);
        }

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
    // Fetch the tickets data from the API
            $ticketsCurl = curl_init();
            curl_setopt_array($ticketsCurl, [
                CURLOPT_URL => 'https://erp.dfnbd.net/API/get_client_complains',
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
    
            $ticketsResponse = curl_exec($ticketsCurl);

            if (curl_errno($ticketsCurl)) {
                throw new \Exception('CURL Error: ' . curl_error($ticketsCurl));
            }
            curl_close($ticketsCurl);
    
            $ticketsData = collect(json_decode($ticketsResponse, true));
            // dd($ticketsData);
            $tickets = $ticketsData['data'] ?? [];
        // Step 2: Fetch Tickets Data (with caching)
        if (Cache::has($ticketsCacheKey)) {
            // Retrieve the tickets data from the cache
            $tickets = Cache::get($ticketsCacheKey);
        } else {
            
    
            //Cache::put($ticketsCacheKey, $tickets, 60);
        }
    
        // Paginate the tickets data
        $currentPage = LengthAwarePaginator::resolveCurrentPage();
        $perPage = 10;
        $currentItems = array_slice($tickets, ($currentPage - 1) * $perPage, $perPage);
        $paginatedData = new LengthAwarePaginator($currentItems, count($tickets), $perPage, $currentPage, [
            'path' => LengthAwarePaginator::resolveCurrentPath(),
        ]);
    
        $lastUnratedTicket = null;
        foreach ($tickets as $ticket) {
            if ($ticket['status'] === 'Solved') {
                $rateResponse = $this->checkTicketRating($bearerToken, $uid, $ticket['id'], $client_id);
                if (!$rateResponse['hasRating']) {
                    $lastUnratedTicket = $ticket;
                    break;
                }
            }
        }

        return view('users.tickets.tickets', [
            'tickets' => $paginatedData,
            'lastUnratedTicket' => $lastUnratedTicket
        ]);
    }  
    private function checkTicketRating($bearerToken, $uid, $ticketId, $clientId): array
    {
        $rateCurl = curl_init();
        curl_setopt_array($rateCurl, [
            CURLOPT_URL => 'https://erp.dfnbd.net/API/get_ticket_rating',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_HTTPHEADER => [
                'Authorization: Bearer ' . $bearerToken,
            ],
            CURLOPT_POSTFIELDS => [
                'uid'       => $uid,
                'ticket_id' => $ticketId,
                'user_id'    => $clientId
            ],
        ]);
    
        $rateResponse = curl_exec($rateCurl);

        if (curl_errno($rateCurl)) {
            throw new \Exception('CURL Error: '
                . curl_error($rateCurl));
        }
        curl_close($rateCurl);
        $rateData =  json_decode($rateResponse, true);

        // if ($rateCurl->failed()) {
        //     return ['hasRating' => false];
        // }

        $data = json_decode($rateResponse, true);
        return [
            'hasRating' => !empty($data['data'][0]['rating'])
        ];
    }
    public function ticketCreate(Request $request){
        $uid = rand(111111, 999999);
        $client_id = $request->session()->get('client_id');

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

        $complainCurl = curl_init();
        curl_setopt_array($complainCurl, [
            CURLOPT_URL => 'https://erp.dfnbd.net/API/get_complain_list',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_HTTPHEADER => [
                'Authorization: Bearer ' . $bearerToken,
            ],
            CURLOPT_POSTFIELDS => [
                'uid'       => $uid,
                'com_id' => 1,
            ],
        ]);
    
        $complainResponse = curl_exec($complainCurl);

        if (curl_errno($complainCurl)) {
            throw new \Exception('CURL Error: ' . curl_error($complainCurl));
        }
        curl_close($complainCurl);
        $districts = District::get();
        $complainData = json_decode($complainResponse, true);

        return view('users.tickets.ticketCreate',compact('complainData','districts'));
    }

    public function ticketView(Request $request,$id){
        $uid = rand(111111, 999999);
        $client_id = $request->session()->get('client_id');
        //dd($client_id);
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

        $ticketsCurl = curl_init();
        curl_setopt_array($ticketsCurl, [
            CURLOPT_URL => 'https://erp.dfnbd.net/API/get_client_complains',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_HTTPHEADER => [
                'Authorization: Bearer ' . $bearerToken,
            ],
            CURLOPT_POSTFIELDS => [
                'uid'       => $uid,
                'client_id' => $client_id,
                'id' => $id,
            ],
        ]);
    
        $ticketsResponse = curl_exec($ticketsCurl);

        if (curl_errno($ticketsCurl)) {
            throw new \Exception('CURL Error: ' . curl_error($ticketsCurl));
        }
        curl_close($ticketsCurl);

        $ticketsData =  json_decode($ticketsResponse, true);
        //dd($ticketsData);

        $replyCurl = curl_init();
        curl_setopt_array($replyCurl, [
            CURLOPT_URL => 'https://erp.dfnbd.net/API/get_notes_by_client_id',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_HTTPHEADER => [
                'Authorization: Bearer ' . $bearerToken,
            ],
            CURLOPT_POSTFIELDS => [
                'uid'       => $uid,
                'ticket_id' => $id
            ],
        ]);
    
        $replyResponse = curl_exec($replyCurl);

        if (curl_errno($replyCurl)) {
            throw new \Exception('CURL Error: ' . curl_error($replyCurl));
        }
        curl_close($replyCurl);

        $replyData =  json_decode($replyResponse, true);
        
        $rateCurl = curl_init();
        curl_setopt_array($rateCurl, [
            CURLOPT_URL => 'https://erp.dfnbd.net/API/get_ticket_rating',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_HTTPHEADER => [
                'Authorization: Bearer ' . $bearerToken,
            ],
            CURLOPT_POSTFIELDS => [
                'uid'       => $uid,
                'ticket_id' => $id,
                'user_id'    => $client_id
            ],
        ]);
    
        $rateResponse = curl_exec($rateCurl);

        if (curl_errno($rateCurl)) {
            throw new \Exception('CURL Error: '
                . curl_error($rateCurl));
        }
        curl_close($rateCurl);
        $rateData =  json_decode($rateResponse, true);
        
        $hasRating = !empty($rateData['data'][0]['rating']);

        return view('users.tickets.viewticket',compact('ticketsData','replyData','rateData','hasRating'));
    }

    public function ticketAdd(Request $request){
        $uid = rand(111111, 999999);
        $client_id = $request->session()->get('client_id');
        $com_id = $request->session()->get('com_id');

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

        $complainCurl = curl_init();
        curl_setopt_array($complainCurl, [
            CURLOPT_URL => 'https://erp.dfnbd.net/API/add_complain_action',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_HTTPHEADER => [
                'Authorization: Bearer ' . $bearerToken,
            ],
            CURLOPT_POSTFIELDS => [
                'uid'                       => $uid,
                'client_id'                 => $client_id,
                'msisdn'                    => $request->msisdn,
                'complaints_details'        => $request->subject,
                'complaints_details_oth'    => $request->description,
                'com_id'                    => $com_id ?? 1,
                'seen'                      => 0
            ],
        ]);
    
        $complainResponse = curl_exec($complainCurl);

        if (curl_errno($complainCurl)) {
            throw new \Exception('CURL Error: ' . curl_error($complainCurl));
        }
        curl_close($complainCurl);
        toast('Your Support Ticket generated successfully ' , 'success');
        return redirect()->route('user.ticketes');

    }

    public function replyTicket(Request $request, $id){
        // echo $id;
        $uid = rand(111111, 999999);
        $client_id = $request->session()->get('client_id');
        $tokenCurl = curl_init();
        if($request->hasFile('attachment')){
            $file = $request->file('attachment');
            $filename = time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('assets/images/attachment/'), $filename);
        }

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

        $replyCurl = curl_init();
        curl_setopt_array($replyCurl, [
            CURLOPT_URL => 'https://erp.dfnbd.net/API/ticket_replay_action',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_HTTPHEADER => [
                'Authorization: Bearer ' . $bearerToken,
            ],
            CURLOPT_POSTFIELDS => [
                'uid'       => $uid,
                'ticket_id' => $id,
                'ip_address' => $request->ip_address,
                'seen' => 0,
                'browser' => $request->browser,
                'device_type' => $request->os,
                'note'     => $request->note,
                'user_id' => $client_id,
                'notify_client' => 1,
                'noted_by_type' => 1,
                'file_name' => $request->hasFile('attachment') ? 'https://dfninternet.com/assets/images/attachment/' . $filename : null,
            ],
        ]);
    
        $replyResponse = curl_exec($replyCurl);

        if (curl_errno($replyCurl)) {
            throw new \Exception('CURL Error: ' . curl_error($replyCurl));
        }
        curl_close($replyCurl);
        $replyData =  json_decode($replyResponse, true);
        //dd($replyData);
            toast('Your reply has been sent successfully' , 'success');
            return redirect()->route('user.ticketView',$request->id);
        // if ($replyData['status'] == 1) {
        //     toast('Your reply has been sent successfully' , 'success');
        //     return redirect()->route('user.ticketView',$request->id);
        // }else{
        //     toast('Something went wrong' , 'error');
        //     return redirect()->route('user.ticketView',$request->id);
        // }


    }


    public function closeTicket(Request $request, $id){
        $uid = rand(111111, 999999);
        $client_id = $request->session()->get('client_id');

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
        $closeCurl = curl_init();
        curl_setopt_array($closeCurl, [
            CURLOPT_URL => 'https://erp.dfnbd.net/API/close_ticket',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_HTTPHEADER => [
                'Authorization: Bearer ' . $bearerToken,
            ],
            CURLOPT_POSTFIELDS => [
                'uid'       => $uid,
                'ticket_id' => $id,
                'solve_by'   => $client_id
            ],
        ]);
        $closeResponse = curl_exec($closeCurl);
        if (curl_errno($closeCurl)) {
            throw new \Exception('CURL Error: ' . curl_error($closeCurl));
        }
        curl_close($closeCurl);
        $closeData =  json_decode($closeResponse, true);
        // dd($closeData);
        // toast('Your ticket has been closed successfully' , 'success');
        return redirect()->route('user.ticketView', $id)->with([
                'show_review' => true,
                'success' => 'Your ticket has been closed successfully'
            ]);
        // if ($closeData['status'] == 1) {
        //     toast('Your ticket has been closed successfully' , 'success');
        //     return redirect()->route('user.ticketes');
        // }else{
        //     toast('Something went wrong' , 'error');
        //     return redirect()->route('user.ticketes');
        // }
    }


    public function reopenTicket(Request $request, $id){
        $uid = rand(111111, 999999);
        $client_id = $request->session()->get('client_id');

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
        $reopenCurl = curl_init();
        curl_setopt_array($reopenCurl, [
            CURLOPT_URL => 'https://erp.dfnbd.net/API/reopen_ticket',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_HTTPHEADER => [
                'Authorization: Bearer ' . $bearerToken,
            ],
            CURLOPT_POSTFIELDS => [
                'uid'       => $uid,
                'ticket_id' => $id,
                'solve_by'   => $client_id
            ],
        ]);
        $reopenResponse = curl_exec($reopenCurl);
        if (curl_errno($reopenCurl)) {
            throw new \Exception('CURL Error: ' . curl_error($reopenCurl));
        }
        curl_close($reopenCurl);
        $reopenData =  json_decode($reopenResponse, true);
        // dd($reopenData);
            Session::put([

            'client_id' => $request->session()->get('client_id')
        ]);
        toast('Your ticket has been reopened successfully' , 'success');
        return redirect()->route('user.ticketView',$request->id)->with([
            'replyForm' => true,
            'success' => 'Your ticket has been reopened successfully'
        ]);
    }


    public function rateTicket(Request $request, $id){
        $uid = rand(111111, 999999);
        $client_id = $request->session()->get('client_id');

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

        $rateCurl = curl_init();
        curl_setopt_array($rateCurl, [
            CURLOPT_URL => 'https://erp.dfnbd.net/API/ticket_rating_action',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_HTTPHEADER => [
                'Authorization: Bearer ' . $bearerToken,
            ],
            CURLOPT_POSTFIELDS => [
                'uid'       => $uid,
                'ticket_id' => $id,
                'user_id' => $client_id,
                'rating'    => $request->rating,
                'note'   => $request->note
            ],
        ]);
    
        $rateResponse = curl_exec($rateCurl);

        if (curl_errno($rateCurl)) {
            throw new \Exception('CURL Error: '
                . curl_error($rateCurl));
        }
        curl_close($rateCurl);
        $rateData =  json_decode($rateResponse, true);
        toast('Your rating has been submitted successfully' , 'success');
        return redirect()->route('user.ticketView',$request->id);

        // dd($rateData);
        // if ($rateData['status'] == 1) {
        //     toast('Your rating has been submitted successfully' , 'success');
        //     return redirect()->route('user.ticketView',$request->id);
        // } else {
        //     toast('Something went wrong' , 'error');
        //     return redirect()->route('user.ticketView',$request->id);
        // }


    }

public function fetchTicketData(Request $request)
{
    $ticketId = $request->input('ticket_id');
    $uid = rand(111111, 999999);
    $client_id = $request->session()->get('client_id');

    // 1. Get Bearer Token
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
        Log::error('CURL Error (Token): ' . curl_error($tokenCurl));
        return response()->json(['error' => 'Failed to get Bearer Token.'], 500);
    }
    curl_close($tokenCurl);

    $tokenData = json_decode($tokenResponse, true);
    $bearerToken = $tokenData['data']['token'] ?? null;

    if (!$bearerToken) {
        Log::error('Bearer Token Error: ' . $tokenResponse);
        return response()->json(['error' => 'Invalid Bearer Token response.'], 500);
    }

    // 2. Get Reply Data
    $replyCurl = curl_init();
    curl_setopt_array($replyCurl, [
        CURLOPT_URL => 'https://erp.dfnbd.net/API/get_notes_by_client_id',
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST => true,
        CURLOPT_HTTPHEADER => [
            'Authorization: Bearer ' . $bearerToken,
        ],
        CURLOPT_POSTFIELDS => [
            'uid'       => $uid,
            'ticket_id' => $ticketId,
        ],
    ]);

    $replyResponse = curl_exec($replyCurl);
    if (curl_errno($replyCurl)) {
        Log::error('CURL Error (Reply): ' . curl_error($replyCurl));
        return response()->json(['error' => 'Failed to fetch replies.'], 500);
    }
    curl_close($replyCurl);

    $replyData = json_decode($replyResponse, true);

    // 3. Build Agent Map
    $agentMap = [];
    if (!empty($replyData['data'])) {
        $agentIds = collect($replyData['data'])
            ->where('noted_by_type', '0')
            ->pluck('note_by')
            ->values()
            ->all();

        foreach ($agentIds as $empId) {
            $empCurl = curl_init();
            curl_setopt_array($empCurl, [
                CURLOPT_URL => 'https://erp.dfnbd.net/API/get_employee_info_by_id',
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_POST => true,
                CURLOPT_HTTPHEADER => ['Authorization: Bearer ' . $bearerToken],
                CURLOPT_POSTFIELDS => [
                    'uid'    => $uid,
                    'emp_id' => $empId,
                ],
            ]);

            $empResponse = curl_exec($empCurl);
            if (curl_errno($empCurl)) {
                Log::warning('CURL Error (Agent Fetch): ' . curl_error($empCurl));
                $agentMap[$empId] = 'Support Agent';
            } else {
                $empData = json_decode($empResponse, true);
                $agentMap[$empId] = $empData['data']['0']['full_name'] ?? 'Support Agent';
            }

            curl_close($empCurl);
        }
    }

    // 4. Return JSON
    return response()->json([
        'replyData' => $replyData,
        'agentMap'  => $agentMap,
        'userName'  => Auth::user()->name,
    ]);
}







}
