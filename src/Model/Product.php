<?php

namespace App\Model;

final class Product
{
    public function __construct(
        public readonly int $id,
        public readonly string $name,
        public readonly int $price,
        public readonly Category $category,
        public readonly int $stock
    ) {
    }
}
