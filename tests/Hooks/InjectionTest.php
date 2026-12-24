<?php

use Illuminate\Container\Container;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Foundation\Auth\User;
use NimbusSage\LibrenmsDependencyExplorer\Hooks\DeviceOverview;
use NimbusSage\LibrenmsDependencyExplorer\Hooks\MenuEntry;
use NimbusSage\LibrenmsDependencyExplorer\Hooks\Settings;

/**
 * Call authorize() the way LibreNMS does: its own arguments by name, everything else by type
 * from the container, which only knows the signed-in user as Authenticatable.
 *
 * @param  array<string, mixed>  $settings
 */
function authorizeHook(object $hook, bool $admin, array $settings = []): bool
{
    $container = new Container();
    $container->instance(Authenticatable::class, new class ($admin) extends User {
        public function __construct(private readonly bool $admin = false)
        {
            parent::__construct();
        }

        public function can($abilities, $arguments = []): bool
        {
            return $this->admin && $abilities === 'admin';
        }
    });

    return $container->call([$hook, 'authorize'], [
        'device' => (object) ['device_id' => 1],
        'pluginName' => 'dependency-explorer',
        'settings' => $settings,
    ]);
}

it('asks the signed-in user before showing the settings page', function () {
    expect(authorizeHook(new Settings(), admin: true))->toBeTrue()
        ->and(authorizeHook(new Settings(), admin: false))->toBeFalse();
});

it('shows the menu entry to everyone', function () {
    expect(authorizeHook(new MenuEntry(), admin: false))->toBeTrue();
});

it('shows the device card unless the setting turns it off', function () {
    expect(authorizeHook(new DeviceOverview(), admin: false))->toBeTrue()
        ->and(authorizeHook(new DeviceOverview(), admin: false, settings: ['enable_device_card' => '0']))->toBeFalse();
});
