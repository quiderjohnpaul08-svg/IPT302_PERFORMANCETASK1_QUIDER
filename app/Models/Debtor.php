<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Debtor extends Model
{
    protected $fillable = [
        'fname',
        'lname',
        'barangay',
        'town',
        'province',
        'email',
        'cell_no',
        'reference',
        'reference_no',
        'occupation',
        'credit_limit',
    ];

    public function loans(): HasMany
    {
        return $this->hasMany(Loan::class);
    }
}
