<?php

namespace App\Controller;

use App\Core\View;
use App\Model\Order;
use App\Repository\OrderRepository;
use App\Service\CartService;
use App\Service\OrderValidator;
use JsonException;
use RuntimeException;

final class CheckoutController
{
    public function __construct(
        private readonly View $view,
        private readonly CartService $cart,
        private readonly array $methods,
        private readonly OrderValidator $validator,
        private readonly OrderRepository $orders,
        private readonly ErrorController $error,
        private readonly string $csrfToken
    ) {
    }

    public function show(): void
    {
        $summary = $this->cart->summary();
        if ($summary['rows'] === []) {
            header('Location: /cart', true, 302);
            return;
        }

        $this->renderForm($summary['total']);
    }

    public function create(): void
    {
        $summary = $this->cart->summary();
        if ($summary['rows'] === []) {
            header('Location: /cart', true, 302);
            return;
        }

        $token = $_POST['csrf_token'] ?? null;
        if (!is_string($token) || !hash_equals($this->csrfToken, $token)) {
            $this->renderForm($summary['total'], [], [
                'form' => 'Обнови форму и повтори отправку.',
            ], 403);
            return;
        }

        ['values' => $values, 'errors' => $errors] = $this->validator->validate($_POST, $this->methods);
        if ($errors !== []) {
            $this->renderForm($summary['total'], $values, $errors, 422);
            return;
        }

        $delivery = $this->methods[$values['delivery']];
        $items = array_map(static function (array $row): array {
            return [
                'product_id' => $row['product']->id,
                'name' => $row['product']->name,
                'price' => $row['product']->price,
                'quantity' => $row['quantity'],
                'subtotal' => $row['subtotal'],
            ];
        }, $summary['rows']);

        $order = new Order(
            strtoupper(bin2hex(random_bytes(8))),
            date(DATE_ATOM),
            ['name' => $values['name'], 'email' => $values['email'], 'phone' => $values['phone']],
            $delivery + ['address' => $delivery['id'] === 'courier' ? $values['address'] : ''],
            $items,
            $summary['total'],
            $summary['total'] + $delivery['price']
        );

        try {
            $this->orders->save($order);
        } catch (RuntimeException | JsonException $exception) {
            error_log($exception->getMessage());
            $this->renderForm($summary['total'], $values, [
                'form' => 'Не удалось сохранить заказ. Корзина сохранена.',
            ], 500);
            return;
        }

        $_SESSION['last_order'] = [
            'number' => $order->number,
            'total' => $order->total,
            'delivery' => $delivery['title'],
        ];
        unset($_SESSION['cart']);

        header('Location: /checkout/success', true, 303);
    }

    public function success(): void
    {
        $order = $_SESSION['last_order'] ?? null;
        if ($order === null) {
            $this->error->notFound();
            return;
        }

        $this->view->render('checkout-success', [
            'title' => 'Заказ оформлен',
            'order' => $order,
        ]);
    }

    private function renderForm(int $total, array $values = [], array $errors = [], int $status = 200): void
    {
        $this->view->render('checkout', [
            'title' => 'Оформление заказа',
            'methods' => $this->methods,
            'cartTotal' => $total,
            'values' => $values,
            'errors' => $errors,
            'csrfToken' => $this->csrfToken,
        ], $status);
    }
}
