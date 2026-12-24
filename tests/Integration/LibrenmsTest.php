<?php

namespace NimbusSage\LibrenmsDependencyExplorer\Tests\Integration;

use App\Facades\LibrenmsConfig;
use App\Models\Device;
use App\Models\Plugin;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\DB;
use LibreNMS\Interfaces\Plugins\Hooks\DeviceOverviewHook;
use LibreNMS\Interfaces\Plugins\Hooks\MenuEntryHook;
use LibreNMS\Interfaces\Plugins\Hooks\SettingsHook;
use LibreNMS\Interfaces\Plugins\PluginManagerInterface;
use LibreNMS\Tests\TestCase;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\TestWith;
use Spatie\Permission\Models\Role;

/**
 * Runs inside a LibreNMS checkout that has this plugin installed: its real models, gates, container and
 * migrated schema. The CI job "librenms" shows the setup.
 */
final class LibrenmsTest extends TestCase
{
    use DatabaseTransactions;

    private const PLUGIN = 'dependency-explorer';

    private Device $parent;

    private Device $child;

    protected function setUp(): void
    {
        parent::setUp();

        // LibreNMS otherwise logs a failing hook and disables the plugin instead of failing the page.
        LibrenmsConfig::set('plugins.show_errors', true);
        Role::findOrCreate('admin');
        Role::findOrCreate('user');

        $this->parent = Device::factory()->create(['hostname' => 'parent.example.net', 'status' => 1, 'ignore' => 0]);
        $this->child = Device::factory()->create(['hostname' => 'child.example.net', 'status' => 0, 'ignore' => 1]);
        DB::table('device_relationships')->insert([
            'parent_device_id' => $this->parent->device_id,
            'child_device_id' => $this->child->device_id,
        ]);
    }

    public function testDataEndpointReadsTheRealSchema(): void
    {
        $payload = $this->actingAs($this->user('user'))->getJson('plugin/dependency-explorer/data')->assertOk()->json();
        $nodes = array_column($payload['nodes'], null, 'id');

        $this->assertContains([$this->parent->device_id, $this->child->device_id], $payload['edges']);
        $this->assertFalse($nodes[$this->parent->device_id]['ignored']);
        $this->assertTrue($nodes[$this->parent->device_id]['up']);
        $this->assertTrue($nodes[$this->child->device_id]['ignored']);
        $this->assertFalse($nodes[$this->child->device_id]['up']);
    }

    /**
     * @return array<string, array{string, int}>
     */
    public static function roles(): array
    {
        return ['admin' => ['admin', 1], 'non-admin' => ['user', 0]];
    }

    #[DataProvider('roles')]
    public function testPluginManagerResolvesEveryHook(string $role, int $settingsPages): void
    {
        $this->actingAs($this->user($role));
        $manager = $this->app->make(PluginManagerInterface::class);

        $this->assertCount(1, $manager->call(MenuEntryHook::class, [], self::PLUGIN));
        $this->assertCount(1, $manager->call(DeviceOverviewHook::class, ['device' => $this->parent], self::PLUGIN));
        $this->assertCount($settingsPages, $manager->call(SettingsHook::class, [], self::PLUGIN));
    }

    #[TestWith(['admin'], 'admin')]
    #[TestWith(['user'], 'non-admin')]
    public function testDeviceOverviewShowsTheCard(string $role): void
    {
        $user = $this->user($role);
        $user->devicesOwned()->attach($this->parent->device_id);

        $this->actingAs($user)->get("device/{$this->parent->device_id}")
            ->assertOk()
            ->assertSee('Open in Dependency Explorer')
            ->assertSee('child.example.net');
    }

    public function testAdminOpensAndSavesTheSettings(): void
    {
        $this->actingAs($this->user('admin'));

        $this->get('plugin/settings/dependency-explorer')->assertOk()->assertSee('settings[max_nodes]', false);
        $this->post('plugin/settings/dependency-explorer', ['settings' => ['max_nodes' => '321']])->assertRedirect();

        $this->assertSame('321', Plugin::where('plugin_name', self::PLUGIN)->firstOrFail()->settings['max_nodes']);
    }

    public function testNonAdminCannotOpenOrSaveTheSettings(): void
    {
        $this->actingAs($this->user('user'));

        $this->get('plugin/settings/dependency-explorer')->assertForbidden();
        $this->post('plugin/settings/dependency-explorer', ['settings' => ['max_nodes' => '321']])->assertForbidden();
    }

    #[DataProvider('roles')]
    public function testExplorerIsEditableOnlyForAdmins(string $role, int $canEdit): void
    {
        $this->actingAs($this->user($role))->get('plugin/dependency-explorer/explorer')
            ->assertOk()
            ->assertSee("data-can-edit=\"$canEdit\"", false);
    }

    public function testOnlyAdminsChangeRelationships(): void
    {
        $edit = ['action' => 'remove', 'parent_id' => $this->parent->device_id, 'child_id' => $this->child->device_id];
        $row = ['parent_device_id' => $this->parent->device_id, 'child_device_id' => $this->child->device_id];

        $this->actingAs($this->user('user'))->postJson('plugin/dependency-explorer/relationships', $edit)->assertForbidden();
        $this->assertDatabaseHas('device_relationships', $row);

        $this->actingAs($this->user('admin'))->postJson('plugin/dependency-explorer/relationships', $edit)->assertOk();
        $this->assertDatabaseMissing('device_relationships', $row);
    }

    public function testSignedOutVisitorsAreSentToLogin(): void
    {
        foreach (['explorer', 'data', 'assets/app.js'] as $page) {
            $this->get("plugin/dependency-explorer/$page")->assertRedirect(route('login'));
        }

        $this->post('plugin/dependency-explorer/relationships')->assertRedirect(route('login'));
        $this->get('plugin/settings/dependency-explorer')->assertRedirect(route('login'));
    }

    private function user(string $role): User
    {
        $user = User::factory()->create(['enabled' => 1]);
        $user->assignRole($role);

        return $user;
    }
}
