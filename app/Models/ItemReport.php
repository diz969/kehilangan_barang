<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
class ItemReport extends Model {
    protected $fillable = ['user_id','report_type','category_id','item_name','description','color','brand','location','event_date','storage_place','contact','photo_path','status','verified_at'];
    protected function casts(): array { return ['event_date'=>'date','verified_at'=>'datetime']; }
    public function user(): BelongsTo { return $this->belongsTo(User::class); }
    public function category(): BelongsTo { return $this->belongsTo(Category::class); }
    public function photos(): HasMany { return $this->hasMany(ItemPhoto::class); }
    public function claims(): HasMany { return $this->hasMany(Claim::class); }
    public function photoUrl(): string {
        $path = $this->photos->first()?->path ?? $this->photo_path;
        return $path ? asset('storage/'.$path) : asset('images/no-photo.png');
    }
}
