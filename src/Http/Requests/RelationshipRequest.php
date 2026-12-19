<?php

namespace NimbusSage\LibrenmsDependencyExplorer\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

final class RelationshipRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('admin') ?? false;
    }

    /**
     * @return array<string, list<string>>
     */
    public function rules(): array
    {
        return [
            'action' => ['required', 'in:add,remove'],
            'parent_id' => ['required', 'integer', 'exists:devices,device_id'],
            'child_id' => ['required', 'integer', 'exists:devices,device_id'],
        ];
    }
}
