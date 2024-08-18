<?php

namespace App\Traits;

use App\Models\AuditTrail;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

trait Recorder
{
    protected static function recordModelAction(Model $model, string $action): AuditTrail
    {
        $user = Auth::user();
        $auditTrail = new AuditTrail([
            'user_id'    => $user->id,
            'ip_address' => request()->ip(),
            'event'      => $action,
        ]);
        $auditTrail->auditable()->associate($model);
        $auditTrail->save();
        return $auditTrail;
    }
}
