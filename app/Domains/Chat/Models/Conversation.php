<?php

namespace App\Domains\Chat\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use App\Domains\Shared\Models\BaseModel;
use App\Domains\Auth\Models\User;
use App\Domains\Auth\Models\User;
use App\Domains\Chat\Models\DirectMessage;class Conversation extends BaseModel
{
    use HasFactory;
    

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'conversations';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = ['user_one_id', 'user_two_id', 'user_id'];
    

    /**
     * Get the User that owns this record.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
    /**
     * Get the directmessages for this record.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function directMessages(): HasMany
    {
        return $this->hasMany(DirectMessage::class);
    }
}