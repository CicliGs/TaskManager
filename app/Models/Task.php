<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\TaskStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

/**
 * Task aggregate root.
 *
 * @property-read string $status_label
 * @property int $id
 * @property string $title
 * @property string|null $description
 * @property string $status
 * @property Carbon $created_at
 * @property Carbon $updated_at
 */
class Task extends Model
{
    use HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'title',
        'description',
        'status',
    ];

    /** Human-readable status label accessor. */
    public function getStatusLabelAttribute(): string
    {
        return TaskStatus::labels()[$this->status] ?? $this->status;
    }
}
