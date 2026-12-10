<?php

namespace App\Controller;

use App\Core\Csrf;
use App\Core\View;
use App\Service\CartService;

final class CartController
{
    public function __construct(
        private readonly View $view,
        private readonly CartService $cart,
        private readonly Csrf $csrf
    ) {
    }

    public function index(): void
    {
        $this->view->render('cart', [
            'title' => 'Корзина',
            'cart' => $this->cart->summary(),
        ]);
    }

    public function add(): void
    {
        if (!$this->csrf->matches($_POST['csrf_token'] ?? null)) {
            $this->redirect('Обнови страницу и повтори действие.');
            return;
        }

        $id = $this->positiveInteger($_POST['product_id'] ?? null);
        if ($id === null || !$this->cart->add($id)) {
            $this->redirect('Товар не найден.');
            return;
        }

        $_SESSION['cart'] = $this->cart->items();
        $this->redirect('Товар добавлен в корзину.');
    }

    public function update(): void
    {
        if (!$this->csrf->matches($_POST['csrf_token'] ?? null)) {
            $this->redirect('Обнови страницу и повтори действие.');
            return;
        }

        $id = $this->positiveInteger($_POST['product_id'] ?? null);
        $quantity = $this->positiveInteger($_POST['qty'] ?? null);
        if ($id !== null && $quantity !== null && $this->cart->setQuantity($id, $quantity)) {
            $_SESSION['cart'] = $this->cart->items();
            $this->redirect('Количество обновлено.');
            return;
        }

        $this->redirect('Укажи целое количество больше нуля для товара из корзины.');
    }

    public function remove(): void
    {
        if (!$this->csrf->matches($_POST['csrf_token'] ?? null)) {
            $this->redirect('Обнови страницу и повтори действие.');
            return;
        }

        $id = $this->positiveInteger($_POST['product_id'] ?? null);
        if ($id !== null && $this->cart->remove($id)) {
            $_SESSION['cart'] = $this->cart->items();
            $this->redirect('Товар удалён из корзины.');
            return;
        }

        $this->redirect('Товар не найден в корзине.');
    }

    private function positiveInteger(mixed $value): ?int
    {
        $number = filter_var($value, FILTER_VALIDATE_INT, [
            'options' => ['min_range' => 1],
        ]);

        return $number === false ? null : $number;
    }

    private function redirect(string $message): void
    {
        $_SESSION['flash'] = $message;
        header('Location: /cart', true, 302);
    }
}
