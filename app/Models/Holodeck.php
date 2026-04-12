<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Holodeck model.
 *
 * @property string $type
 * @property string|null $serial_no
 * @property int $sw_version
 * @property string $config
 */
class Holodeck extends Model
{
    use HasFactory;

    protected $primaryKey = 'serial_no';

    public $incrementing = false;

    protected $keyType = 'string';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'type',
        'serial_no',
        'sw_version',
    ];

    /**
     * Get the derived config attribute.
     *
     * Returns: type:sw_version
     */
    public function getConfigAttribute(): string
    {
        return "{$this->type}:{$this->sw_version}";
    }
    public function starships()
    {
        return $this->hasMany(Starship::class, 'holodeck_id', 'serial_no');
    }
}
