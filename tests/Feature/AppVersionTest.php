<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AppVersionTest extends TestCase {
    use RefreshDatabase;

    public function test_app_version_comes_from_package_json(): void {
        $this->assertSame($this->packageVersion(), config('app.version'));
    }

    public function test_footer_shows_the_app_version(): void {
        $this->get('/')
            ->assertOk()
            ->assertSee('version <b>' . $this->packageVersion() . '</b>', false);
    }

    public function test_footer_shows_the_deployed_commit(): void {
        config(['app.commit' => 'abc1234']);

        $this->get('/')
            ->assertOk()
            ->assertSee('version <b>' . $this->packageVersion() . '</b> (abc1234)', false);
    }

    public function test_footer_shows_no_commit_when_it_is_unknown(): void {
        config(['app.commit' => null]);

        $this->get('/')
            ->assertOk()
            ->assertSee('version <b>' . $this->packageVersion() . '</b></p>', false);
    }

    private function packageVersion(): string {
        return json_decode(file_get_contents(base_path('package.json')), true, flags: JSON_THROW_ON_ERROR)['version'];
    }
}
