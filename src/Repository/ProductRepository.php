<?php

namespace App\Repository;

use App\Model\Category;
use App\Model\Product;

final class ProductRepository
{
    /** @var array<int, Category> */
    private array $categories = [];

    /** @var array<int, Product> */
    private array $products = [];

    public function __construct(string $productFile, string $categoryFile)
    {
        foreach (readJson($categoryFile) as $row) {
            $this->categories[$row['id']] = new Category($row['id'], $row['name']);
        }

        foreach (readJson($productFile) as $row) {
            $this->products[$row['id']] = new Product(
                $row['id'],
                $row['name'],
                $row['price'],
                $this->categories[$row['category_id']],
                $row['stock']
            );
        }
    }

    /** @return Category[] */
    public function categories(): array
    {
        return array_values($this->categories);
    }

    /** @return Product[] */
    public function all(): array
    {
        return array_values($this->products);
    }

    public function find(int $id): ?Product
    {
        return $this->products[$id] ?? null;
    }
}
