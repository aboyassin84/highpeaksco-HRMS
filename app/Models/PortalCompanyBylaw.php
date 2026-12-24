<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PortalCompanyBylaw extends Model
{
    protected $table = 'portal_company_bylaws';

    protected $guarded = [];

    public function updater()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}
