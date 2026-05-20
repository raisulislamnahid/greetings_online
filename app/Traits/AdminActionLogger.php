<?php

namespace App\Traits;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

trait AdminActionLogger
{
    /**
     * Log admin actions.
     *
     * @param string $action
     * @param string $details
     * @param array $extraData
     * @return void
     */
    public function logAdminAction(string $action, string $details, array $extraData = [])
    {
        $admin = Auth::guard('admin')->user();

        if ($admin) {
            $logData = [
                'admin_id'    => $admin->id,
                'admin_name'  => $admin->first_name . ' ' . $admin->last_name,
                'action'      => $action,
                'ip_address'  => \Request::ip(),
                'details'     => $details,
                'created_at'  => now(),
            ];

            $logData = array_merge($logData, $extraData);

            \App\Models\Log::insert($logData);
        }
    }
}
