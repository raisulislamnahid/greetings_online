<?php
namespace App\Services;

use App\Models\Log;
use Illuminate\Support\Facades\Auth;

class Logger
{
    public static function logAction($action, $details = null)
    {
        Log::create([
            'user_id' => Auth::id(),
            'action' => $action,
            'ip_address' => request()->ip(),
            'details' => $details,
        ]);
    }
}
