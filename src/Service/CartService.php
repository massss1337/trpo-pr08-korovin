<?php

namespace App\Service;

use App\Repository\ProductRepository;

final class CartService
{
    public function __construct(
        private readonly ProductRepository $products,
        private array $items
    ) {
    }

    public function items(): array
    {
        return $this->items;
    }

    public function add(int $id): bool
    {
        if ($this->products->find($id) === null) {
            return false;
        }

        $this->items[$id] = ($this->items[$id] ?? 0) + 1;
        return true;
    }

    public function setQuantity(int $id, int $quantity): bool
    {
        if (!isset($this->items[$id]) || $quantity < 1) {
            return false;
        }

        $this->items[$id] = $quantity;
        return true;
    }

    public function remove(int $id): bool
    {
        if (!isset($this->items[$id])) {
            return false;
        }

        unset($this->items[$id]);
        return true;
    }

    public function summary(): array
    {
        $rows = [];
        $count = 0;
        $total = 0;

        foreach ($this->items as $id => $quantity) {
            $product = $this->products->find($id);
            if ($product === null) {
                continue;
            }

            $subtotal = $product->price * $quantity;
            $rows[] = [
                'product' => $product,
                'quantity' => $quantity,
                'subtotal' => $subtotal,
            ];
            $count += $quantity;
            $total += $subtotal;
        }

        return ['rows' => $rows, 'count' => $count, 'total' => $total];
    }
}
