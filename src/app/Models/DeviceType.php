<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\Pivot;

/**
 * @property int $id
 * @property string $brand
 * @property string $model
 * @property string $type_name
 *
 * @property-read Pivot|null $pivot
 * @method static DeviceType create(array $attributes = [])
 */
class DeviceType extends Model
{
    protected $fillable = [
        'brand',
        'model',
        'type_name',
    ];

    public function contracts(): BelongsToMany
	{
		return $this->belongsToMany(Contract::class, 'contract_device')
					->withPivot('id', 'serial_number')
					->withTimestamps();
	}
}
