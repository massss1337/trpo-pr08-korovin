<?php

namespace App\Controller;

use App\Core\View;
use App\Model\Product;
use App\Repository\ProductRepository;

final class CatalogController
{
    public function __construct(
        private readonly View $view,
        private readonly ProductRepository $products,
        private readonly ErrorController $error
    ) {
    }

    public function index(): void
    {
        $category = is_string($_GET['category'] ?? null) ? $_GET['category'] : '';
        $sort = ($_GET['sort'] ?? 'name') === 'price' ? 'price' : 'name';
        $products = $this->products->all();

        if ($category !== '') {
            $products = array_filter(
                $products,
                static fn (Product $product): bool => (string) $product->category->id === $category
            );
        }

        usort($products, static function (Product $left, Product $right) use ($sort): int {
            if ($sort === 'price') {
                return ($left->price <=> $right->price) ?: ($left->id <=> $right->id);
            }

            return strnatcasecmp($left->name, $right->name) ?: ($left->id <=> $right->id);
        });

        $this->view->render('catalog', [
            'title' => 'Каталог',
            'products' => $products,
            'categories' => $this->products->categories(),
            'selectedCategory' => $category,
            'sort' => $sort,
        ]);
    }

    public function show(): void
    {
        $id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT, [
            'options' => ['min_range' => 1],
        ]);
        $product = $id === false ? null : $this->products->find($id);
        if ($product === null) {
            $this->error->notFound();
            return;
        }

        $this->view->render('product', [
            'title' => $product->name,
            'product' => $product,
        ]);
    }
}
