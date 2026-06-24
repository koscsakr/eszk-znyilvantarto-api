<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

/**
 * @property int $id
 * @property-read Collection|DeviceType[] $deviceTypes
 * @method static Contract create(array $attributes = [])
 */
class Contract extends Model
{
    protected $fillable = [
        'contract_number',
        'title',
        'client_name',
        'signed_at',
    ];

    protected $casts = [
        'signed_at' => 'date',
    ];

	public function deviceTypes(): BelongsToMany
	{
		return $this->belongsToMany(DeviceType::class, 'contract_device')
					->withPivot('id', 'serial_number')
					->withTimestamps();
	}
}
