<?php

namespace Database\Seeders;

use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use LogicException;

class Phase7DemoSeeder extends DemoSeeder
{
    private const ACCOUNTS = [
        'admin@achoen.com' => ['admin', 'DEPLOY_DEMO_ADMIN_PASSWORD'],
        'manager@achoen.com' => ['manager', 'DEPLOY_DEMO_MANAGER_PASSWORD'],
        'employee@achoen.com' => ['employee', 'DEPLOY_DEMO_EMPLOYEE_PASSWORD'],
        'peer@achoen.com' => ['employee', 'DEPLOY_DEMO_EMPLOYEE_PASSWORD'],
    ];

    public function run(): void
    {
        $this->validateTarget();
        $connection = DB::connection();

        if (! $connection->selectOne("SELECT GET_LOCK('qlda_phase7_demo_seed', 0) AS acquired")->acquired) {
            throw new LogicException('Demo initialization is already running.');
        }

        try {
            parent::run();
        } finally {
            $connection->selectOne("SELECT RELEASE_LOCK('qlda_phase7_demo_seed')");
        }
    }

    protected function validateDatabase(): void
    {
        if (User::withTrashed()->exists()) {
            throw new LogicException('Use a freshly migrated demo database.');
        }
    }

    protected function seedDemo(CarbonImmutable $now): void
    {
        $passwords = $this->passwords();
        parent::seedDemo($now);

        // Fixture-only accounts have no shared login password.
        User::query()->whereNotIn('email', array_keys(self::ACCOUNTS))
            ->update(['password' => Hash::make(Str::random(48))]);
        $this->updateAccounts($passwords);
    }

    public function rotatePasswords(): void
    {
        $this->validateTarget();
        $passwords = $this->passwords();
        DB::transaction(fn () => $this->updateAccounts($passwords, retireSharedPassword: true), 3);
    }

    private function updateAccounts(#[\SensitiveParameter] array $passwords, bool $retireSharedPassword = false): void
    {
        $accounts = User::with('role')->whereIn('email', array_keys(self::ACCOUNTS))
            ->orderBy('id')->lockForUpdate()->get()->keyBy('email');

        foreach (self::ACCOUNTS as $email => [$role]) {
            if ($accounts->get($email)?->role?->slug !== $role) {
                throw new LogicException('Expected demo accounts and roles were not found.');
            }
        }

        // Older Phase 7 seeds assigned one identical password hash to every fixture account.
        $oldHashes = $accounts->pluck('password')->uniqueStrict();
        if ($retireSharedPassword && $oldHashes->count() === 1) {
            $fixtures = User::whereNotIn('email', array_keys(self::ACCOUNTS))
                ->where('password', $oldHashes->first())->orderBy('id')->lockForUpdate()->get();
            $replacementHash = Hash::make(Str::random(48));
            foreach ($fixtures as $fixture) {
                $fixture->update(['password' => $replacementHash]);
                $fixture->revokeBrowserSessions();
            }
            DB::table('sessions')->whereIn('user_id', $fixtures->modelKeys())->delete();
        }

        foreach ($accounts as $email => $user) {
            $user->update(['password' => $passwords[self::ACCOUNTS[$email][1]]]);
            $user->revokeBrowserSessions();
        }

        DB::table('sessions')->whereIn('user_id', $accounts->modelKeys())->delete();
    }

    private function passwords(): array
    {
        $passwords = [];
        foreach (array_unique(array_column(self::ACCOUNTS, 1)) as $key) {
            $password = getenv($key);
            if ($password === false || strlen($password) < 24 || strlen($password) > 72 || str_contains($password, "\0")) {
                throw new LogicException("Set a 24–72 byte demo password for {$key}.");
            }
            $passwords[$key] = $password;
        }

        if (count(array_unique($passwords)) !== count($passwords)) {
            throw new LogicException('Use a distinct password for each demo role.');
        }

        return $passwords;
    }

    private function validateTarget(): void
    {
        $connection = DB::connection();
        if (! app()->environment('production') || $connection->getDriverName() !== 'mysql'
            || $connection->getConfig('host') !== 'mysql' || $connection->getDatabaseName() !== 'qlda_phase7_demo'
            || $connection->getConfig('username') !== 'qlda_phase7') {
            throw new LogicException('Use the isolated Phase 7 demo service.');
        }
    }
}
