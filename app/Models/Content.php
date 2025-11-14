<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

// Import Eloquent relationship classes.
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Content extends Model {
    // attributes

    public $timestamps = true;

    protected $fillable = [
        'type',
        'title',
        'description',
        'img',
        'likes',
        'comments',
        'owner_id',
        'group_id',
        'reply_to',
    ];

    // relations

    public function owner() : BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    

}
