<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property int $created_by
 * @property int $client_id
 * @property int $service_id
 * @property string $entered_at
 * @property string $started_at
 * @property string|null $finished_at
 * @property int $unbillable_minutes
 * @property string|null $invoiced_at
 * @property string|null $paid_at
 * @property string|null $notes
 * @property string|null $deleted_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Client $client
 * @property-read \App\Models\User $createdBy
 * @property-read \App\Models\Service $service
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Timesheet newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Timesheet newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Timesheet query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Timesheet whereClientId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Timesheet whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Timesheet whereCreatedBy($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Timesheet whereDeletedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Timesheet whereEnteredAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Timesheet whereFinishedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Timesheet whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Timesheet whereInvoicedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Timesheet whereNotes($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Timesheet wherePaidAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Timesheet whereServiceId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Timesheet whereStartedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Timesheet whereUnbillableMinutes($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Timesheet whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class Timesheet extends Model
{
    //
    public function client()
    {
        return $this->belongsTo(Client::class, 'client_id');
    }

    public function service()
    {
        return $this->belongsTo(Service::class, 'service_id');
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
