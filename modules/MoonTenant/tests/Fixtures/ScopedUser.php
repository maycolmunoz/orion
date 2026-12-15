<?php

declare(strict_types=1);

namespace Modules\MoonTenant\Tests\Fixtures;

use Illuminate\Database\Eloquent\Model;
use Modules\MoonTenant\Traits\BelongsToTenant;

class ScopedUser extends Model
{
    use BelongsToTenant;

    protected $table = 'users';

    public $timestamps = false;

    protected $guarded = [];
}
