<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\DTO\TaskFiltersData;
use App\Enums\TaskStatus;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Validate query parameters for task list filters.
 */
class IndexTaskRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'search' => ['nullable', 'string', 'max:255'],
            'status' => ['nullable', Rule::in(TaskStatus::values())],
        ];
    }

    /**
     * Build a typed DTO from validated query filters.
     */
    public function toDto(): TaskFiltersData
    {
        return TaskFiltersData::fromArray($this->validated());
    }
}
