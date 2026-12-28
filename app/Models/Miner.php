<?php

namespace App\Models;

use App\Events\MinerUpdated;
use App\Jobs\CreateMinerCabinet;
use App\Service\MiningPool;
use Brick\Math\Exception\DivisionByZeroException;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\ModelNotFoundException;
// NDA: hierarchy implementation omitted.

class Miner extends Model
{
    use HasFactory;

    private $company;

    protected $fillable = [
        'user_id',
    ];

    // NDA: qualification and compensation accessors omitted.
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function powers()
    {
        return $this->hasMany(Power::class);
    }

    // NDA: hierarchy and compensation accessors omitted.

}
