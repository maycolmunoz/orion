<?php

declare(strict_types=1);

namespace Modules\MoonTenant\Models;

use Illuminate\Database\Eloquent\Model;

class Tenant extends Model
{
    protected $fillable = ['name'];
}
