<?php

namespace NimbusSage\LibrenmsDependencyExplorer\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use NimbusSage\LibrenmsDependencyExplorer\Graph\GraphFilters;

final class GraphDataRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * @return array<string, list<string>>
     */
    public function rules(): array
    {
        return [
            'poller_group' => ['nullable', 'integer', 'min:0'],
            'location_id' => ['nullable', 'integer', 'min:0'],
            'status' => ['nullable', 'in:all,up,down'],
            'include_ignored' => ['nullable', 'boolean'],
        ];
    }

    public function filters(): GraphFilters
    {
        return GraphFilters::fromArray($this->validated());
    }
}
