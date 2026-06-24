<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * @method static ApiLog create(array $attributes = [])
 */
class ApiLog extends Model
{
    const null UPDATED_AT = null;

    protected $fillable = [
        'method',
        'url',
        'ip_address',
        'request_payload',
        'response_payload',
        'status_code',
    ];
}
