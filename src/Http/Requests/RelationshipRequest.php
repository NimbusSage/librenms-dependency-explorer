<?php

namespace NimbusSage\LibrenmsDependencyExplorer\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use LibreNMS\Interfaces\Plugins\PluginManagerInterface;
use NimbusSage\LibrenmsDependencyExplorer\DependencyExplorerServiceProvider;
use NimbusSage\LibrenmsDependencyExplorer\Settings\SettingsData;

final class RelationshipRequest extends FormRequest
{
    public function authorize(): bool
    {
        if (! ($this->user()?->can('admin') ?? false)) {
            return false;
        }

        $settings = SettingsData::fromArray(
            app(PluginManagerInterface::class)->getSettings(DependencyExplorerServiceProvider::PLUGIN_NAME),
            (array) config('dependency-explorer', []),
        );

        return $settings->allowEdits;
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
