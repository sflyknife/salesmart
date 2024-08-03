<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Class Address
 * @package App\Models
 * @property string address1
 * @property string address2
 * @property string city
 * @property string suburb
 * @property string region
 * @property string phone
 * @property string postcode
 * @property integer user_id
 *
 * @property User user
 */
class Address extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = [
        'address1',
        'address2',
        'city',
        'suburb',
        'region',
        'phone',
        'postcode',
        'user_id',
    ];
}
