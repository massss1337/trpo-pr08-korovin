<?php

namespace App\Repository;

use App\Model\Order;
use RuntimeException;

final class OrderRepository
{
    public function __construct(
        private readonly string $file,
        private readonly string $seed
    ) {
    }

    public function save(Order $order): void
    {
        $directory = dirname($this->file);
        if (!is_dir($directory) && !@mkdir($directory, 0700, true) && !is_dir($directory)) {
            throw new RuntimeException('Каталог заказов недоступен');
        }

        $lock = @fopen($this->file . '.lock', 'c');
        if ($lock === false) {
            throw new RuntimeException('Не удалось открыть файл блокировки заказов');
        }

        $temp = null;
        try {
            if (!flock($lock, LOCK_EX)) {
                throw new RuntimeException('Не удалось заблокировать запись заказов');
            }

            $orders = readJson(is_file($this->file) ? $this->file : $this->seed);
            if (!array_is_list($orders)) {
                throw new RuntimeException('Файл заказов должен содержать список');
            }

            $orders[] = $order;
            $json = json_encode($orders, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
            $temp = @tempnam($directory, 'orders-');
            if ($temp === false || dirname($temp) !== $directory
                || @file_put_contents($temp, $json) !== strlen($json)
                || !@rename($temp, $this->file)) {
                throw new RuntimeException('Не удалось сохранить заказ');
            }
        } finally {
            if (is_string($temp) && is_file($temp)) {
                @unlink($temp);
            }
            fclose($lock);
        }
    }
}
