<?php

namespace Tests\Feature;

use App\Filament\Auth\Login;
use App\Filament\Pages\HistorialAccesos;
use App\Filament\Pages\IntentosFallidos;
use App\Models\AccessEvent;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class AccessHistoryTest extends TestCase
{
    use RefreshDatabase;

    private function account(string $role): User
    {
        $user = User::factory()->create();
        $user->assignRole(Role::findOrCreate($role));

        return $user;
    }

    public function test_access_events_are_separate(): void
    {
        $user = $this->account('administrador');
        for ($i = 1; $i <= 5; $i++) {
            Livewire::test(Login::class)->fillForm(['email' => $user->email, 'password' => 'incorrecta'])
                ->call('authenticate')->assertHasErrors('data.email');
        }
        $this->assertGuest();
        $this->travel(901)->seconds();
        Livewire::test(Login::class)->fillForm(['email' => $user->email, 'password' => 'password'])
            ->call('authenticate')->assertHasNoErrors();
        $this->assertAuthenticatedAs($user);
        $this->assertDatabaseCount('access_events', 6);
        $failure = AccessEvent::where('attempts', 5)->firstOrFail();
        $success = AccessEvent::where('user_id', $user->id)->firstOrFail();
        $this->assertStringNotContainsString($user->email, $failure->toJson());
        $this->assertStringNotContainsString('incorrecta', $failure->toJson());
        $this->get(HistorialAccesos::getUrl())->assertOk()->assertSee($user->name)->assertDontSee($failure->reference);
        $this->get(IntentosFallidos::getUrl())->assertOk()->assertSee($failure->reference)->assertSee('Bloqueo de 15 min');
        Livewire::test(IntentosFallidos::class)->assertCanNotSeeTableRecords([$success]);
    }

    public function test_other_roles_cannot_open_pages(): void
    {
        foreach (['supervisor', 'tecnico', 'bodeguero'] as $role) {
            $this->actingAs($this->account($role));
            $this->get(HistorialAccesos::getUrl())->assertForbidden();
            $this->get(IntentosFallidos::getUrl())->assertForbidden();
        }
    }
}
