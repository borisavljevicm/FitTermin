<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/**
 * Demo korisnici. Lozinka za sve naloge je "password".
 */
class UserSeeder extends Seeder
{
    public function run(): void
    {
        $trainers = [
            ['Jelena Petrović', 'jelena@fittermin.test'],
            ['Marko Ilić', 'marko@fittermin.test'],
        ];

        $members = [
            ['Milica Jovanović', 'milica@fittermin.test'],
            ['Nikola Marković', 'nikola@fittermin.test'],
            ['Ana Nikolić', 'ana@fittermin.test'],
            ['Stefan Đorđević', 'stefan@fittermin.test'],
            ['Jovana Stojanović', 'jovana@fittermin.test'],
            ['Luka Pavlović', 'luka@fittermin.test'],
            ['Teodora Kostić', 'teodora@fittermin.test'],
        ];

        foreach ($trainers as [$name, $email]) {
            $this->createUser($name, $email, User::ROLE_TRAINER);
        }

        foreach ($members as [$name, $email]) {
            $this->createUser($name, $email, User::ROLE_MEMBER);
        }
    }

    private function createUser(string $name, string $email, string $role): void
    {
        $user = new User([
            'name' => $name,
            'email' => $email,
            'password' => Hash::make('password'),
        ]);
        // "role" nije u $fillable, pa se postavlja posebno.
        $user->role = $role;
        $user->email_verified_at = now();
        $user->save();
    }
}
