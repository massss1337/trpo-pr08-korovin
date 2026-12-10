<?php

namespace App\Service;

final class OrderValidator
{
    public function validate(array $input, array $methods): array
    {
        $values = [];
        foreach (['name', 'email', 'phone', 'delivery', 'address'] as $field) {
            $value = $input[$field] ?? '';
            $values[$field] = is_string($value) ? trim($value) : '';
        }

        $errors = [];
        if ($values['name'] === '') {
            $errors['name'] = 'Введи имя.';
        }

        if ($values['email'] === '' && $values['phone'] === '') {
            $errors['email'] = 'Введи email или телефон.';
        } elseif ($values['email'] !== '' && !filter_var($values['email'], FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Введи корректный email.';
        }

        if ($values['phone'] !== '') {
            $digits = preg_replace('/\D/', '', $values['phone']);
            if (!preg_match('/^\+?[0-9 ()-]+$/D', $values['phone']) || strlen($digits) < 7 || strlen($digits) > 15) {
                $errors['phone'] = 'Введи корректный телефон.';
            }
        }

        if (!isset($methods[$values['delivery']])) {
            $errors['delivery'] = 'Выбери способ доставки из списка.';
        }

        if ($values['delivery'] === 'courier' && $values['address'] === '') {
            $errors['address'] = 'Введи адрес для курьера.';
        }

        return ['values' => $values, 'errors' => $errors];
    }
}
