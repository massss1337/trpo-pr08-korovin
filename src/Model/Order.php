<?php

namespace App\Model;

final class Order
{
    public function __construct(
        public readonly string $number,
        public readonly string $createdAt,
        public readonly array $contact,
        public readonly array $delivery,
        public readonly array $items,
        public readonly int $subtotal,
        public readonly int $total
    ) {
    }
}
