<?php

namespace App\Models;

use App\Enums\TicketStatusEnum;
use App\Traits\HasFilter;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class Ticket extends Model implements HasMedia
{
    /** @use HasFactory<\Database\Factories\TicketFactory> */
    use HasFactory, InteractsWithMedia, HasFilter;

    protected $fillable = [
        'customer_id',
        'subject',
        'text',
        'status',
        'manager_responded_at',
    ];

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function scopePastDay(Builder $query): void
    {
        $query->where('created_at', '>=', Carbon::now()->subDay());
    }

    public function scopePastWeek(Builder $query): void
    {
        $query->where('created_at', '>=', Carbon::now()->subWeek());
    }

    public function scopePastMonth(Builder $query): void
    {
        $query->where('created_at', '>=', Carbon::now()->subMonth());
    }

    protected function casts(): array
    {
        return [
            'manager_responded_at' => 'datetime',
            'status' => TicketStatusEnum::class
        ];
    }
}
