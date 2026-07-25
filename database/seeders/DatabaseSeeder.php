<?php

namespace Database\Seeders;

use App\Domains\ACL\Seeders\RolesPermissionSeeder;
use App\Domains\Auth\Seeders\AuthDomainDatabaseSeeder;
use Illuminate\Database\Seeder;
use App\Domains\MusicDNA\Seeders\MusicalGenreSeeder;
use App\Domains\Connections\Seeders\FriendshipSeeder;
use App\Domains\Chat\Seeders\ConversationSeeder;
use App\Domains\Chat\Seeders\DirectMessageSeeder;
use App\Domains\ConnectedPlatforms\Seeders\ConnectedPlatformSeeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(RolesPermissionSeeder::class);
        $this->call(AuthDomainDatabaseSeeder::class);
        $this->call(MusicalGenreSeeder::class);
        $this->call(FriendshipSeeder::class);
        $this->call(ConversationSeeder::class);
        $this->call(DirectMessageSeeder::class);
        $this->call(ConnectedPlatformSeeder::class);
    }
}
