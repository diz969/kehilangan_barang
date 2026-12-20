<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
class Claim extends Model {
    protected $fillable = ['user_id','proof_description','proof_path','status','officer_note'];
    public function itemReport(): BelongsTo { return $this->belongsTo(ItemReport::class); }
    public function user(): BelongsTo { return $this->belongsTo(User::class); }
}
