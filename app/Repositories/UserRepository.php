<?php

namespace App\Repositories;

use App\Models\User;

class UserRepository
{
    /**
     * Получить все сущности
     * @return User[]
     */
    public function all(): array
    {
        return [
            new User(1, 'Ноутбук ASUS ROG', '1.png', 'Мощный игровой ноутбук с RTX 4060'),
            new User(2, 'Мышь Logitech MX', '2.png', null),
            new User(3, 'Клавиатура Mechanical', null, 'Механическая клавиатура с RGB подсветкой'),
            new User(4, 'Монитор Samsung 27"', null, null),
            new User(5, 'Наушники Sony WH-1000XM5', '1.png', 'Беспроводные наушники с шумоподавлением'),
        ];
    }
}