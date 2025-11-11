<?php

namespace Modules\Client\App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
// use Modules\Client\Database\Factories\ClientFactory;

class Client extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $table = 'clients';
    protected $fillable = [
        'name',
        'email',
        'phone',
        'address',
    ];

    // protected static function newFactory(): ClientFactory
    // {
    //     // return ClientFactory::new();
    // }
}
