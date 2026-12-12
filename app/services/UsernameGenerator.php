<?php

namespace App\Services;

use App\Models\User;

/**
 * Creates Star Wars usernames like "vader42" for new customers.
 */
class UsernameGenerator
{
    private const NAMES = [
        '4-LOM', 'Secura', 'Ackbar', 'Thrawn', 'Ahsoka', 'Anakin', 'Ventress', 'Sing', 'Organa', 'Offee',
        'Shan', 'Ben', 'Bib', 'Biggs', 'Boba', 'Bossk', 'Brakiss', 'C-3PO', 'Bane', 'Cade', 'Ming', 'Rex',
        'Jax', 'Chewbacca', 'Cody', 'Dooku', 'Krayt', 'Maul', 'Nihilus', 'Vader', 'Rendar', 'Dengar',
        'Durge', 'Palpatine', 'Kun', 'Marek', 'Madine', 'Dodonna', 'Grievous', 'Veers', 'Pellaeon', 'Moff',
        'Greedo', 'Solo', 'IG 88', 'Jabba', 'Jacen', 'Jaina', 'Jango', 'Jarael', 'Jerec', "C'Baoth",
        'Ki-Adi-Mundi', 'Kanos', 'Fisto', 'Katarn', 'Durron', 'Lando', 'Luke', 'Luminara', 'Lumiya',
        'Windu', 'Mara', 'Vao', 'Daala', 'Anor', 'Kenobi', 'Padmé', 'Koon', 'Vizsla', 'Xizor', 'Leia',
        'PROXY', 'Jinn', 'Vos', 'R2-D2', 'Kota', 'Revan', 'Opress', 'Sebulba', 'Shaak', 'Shmi',
        'Karrde', 'Ulic', 'Marr', 'Watto', 'Wedge', 'Yoda', 'Zam', 'Zayne', 'Zuckuss',
    ];

    public function generate(): string
    {
        do {
            $name = self::NAMES[array_rand(self::NAMES)];
            $username = mb_strtolower(str_replace(' ', '', $name)) . random_int(10, 99);
        } while (User::where('username', $username)->exists());

        return $username;
    }
}
