<?php

namespace App\Models;

use App\Enums\HttpMethod;
use App\Enums\MiddlewareType;
use Illuminate\Database\Eloquent\Model;

class ApiRoute extends Model
{
    protected $fillable = [
        'middleware',
        'service_group',
        'route_name',
        'controller_name',
        'method_name',
        'http_method',
        'is_active',
    ];

    protected $casts = [
        'middleware' => MiddlewareType::class,
        'http_method' => HttpMethod::class,
        'is_active' => 'boolean',
    ];
}
