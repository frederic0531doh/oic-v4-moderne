<?php

namespace App\Models;

use App\Enums\FormType;
use App\Enums\SubmissionStatus;
use Database\Factories\FormSubmissionFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

/**
 * Demande reçue par un formulaire public. « data » contient les champs validés,
 * « attachments » les pièces jointes stockées sur le disque privé (local).
 */
#[Fillable(['type', 'reference', 'status', 'name', 'email', 'phone', 'subject', 'data', 'attachments', 'admin_note', 'handled_by', 'handled_at'])]
class FormSubmission extends Model
{
    /** @use HasFactory<FormSubmissionFactory> */
    use HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'type' => FormType::class,
            'status' => SubmissionStatus::class,
            'data' => 'array',
            'attachments' => 'array',
            'handled_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::deleted(function (self $submission): void {
            foreach ($submission->attachments ?? [] as $attachment) {
                Storage::disk('local')->delete($attachment['path']);
            }
        });
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function handler(): BelongsTo
    {
        return $this->belongsTo(User::class, 'handled_by');
    }

    /**
     * @param  Builder<self>  $query
     */
    public function scopeUnhandled(Builder $query): void
    {
        $query->where('status', SubmissionStatus::Received);
    }

    /**
     * Enregistre une demande avec un numéro de référence unique (TCK-2026-00001…).
     *
     * @param  array<string, mixed>  $attributes
     */
    public static function record(FormType $type, array $attributes): self
    {
        return DB::transaction(function () use ($type, $attributes): self {
            $prefix = $type->prefix().'-'.now()->year.'-';
            $last = self::query()->where('reference', 'like', $prefix.'%')->lockForUpdate()->max('reference');
            $number = $last ? ((int) substr($last, strlen($prefix))) + 1 : 1;

            return self::create([
                ...$attributes,
                'type' => $type,
                'status' => SubmissionStatus::Received,
                'reference' => $prefix.str_pad((string) $number, 5, '0', STR_PAD_LEFT),
            ]);
        });
    }
}
