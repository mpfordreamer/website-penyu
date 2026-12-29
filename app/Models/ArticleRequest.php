<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ArticleRequest extends Model
{
    use HasUuids;

    public const STAGES = ['' => 'Menunggu', 'plan' => 'Rencana', 'search' => 'Cari', 'read' => 'Baca sumber', 'write' => 'Tulis', 'translate' => 'Terjemah', 'review' => 'Tinjau', 'image' => 'Pilih foto', 'done' => 'Draf siap'];

    protected $fillable = ['topic', 'status', 'stage', 'error', 'generation', 'article_id', 'sent_at'];

    protected $attributes = ['status' => 'queued', 'stage' => ''];

    protected function casts(): array
    {
        return ['generation' => 'array', 'sent_at' => 'datetime'];
    }

    public function article(): BelongsTo
    {
        return $this->belongsTo(Article::class);
    }

    public function scopePending(Builder $query): void
    {
        $query->whereIn('status', ['queued', 'processing']);
    }

    // The finished draft still waits for a person, or something went wrong or is still running.
    public function needsAttention(): bool
    {
        return $this->status !== 'done' || ($this->article && $this->article->translations->doesntContain('status', 'published'));
    }
}
