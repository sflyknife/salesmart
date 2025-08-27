<?php

namespace App\Traits;

use App\Models\AuditTrail;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

trait Recorder
{
    protected static function recordModelAction(Model $model, string $action, ?array $extraFields = null): AuditTrail
    {
        $user       = Auth::user();
        $auditTrail = new AuditTrail([
            'user_id'    => $user->id,
            'ip_address' => request()->ip(),
            'event'      => $action,
        ]);
        if ($extraFields) {
            $auditTrail->fill($extraFields);
        }
        $auditTrail->auditable()->associate($model);
        $auditTrail->save();
        return $auditTrail;
    }
}
