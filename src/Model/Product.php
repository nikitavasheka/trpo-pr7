<?php
class Product
{
    public function all(): array
    {
        return [
            ['id' => 1, 'name' => 'Блокнот для занятий', 'price' => 250],
            ['id' => 2, 'name' => 'Набор ручек', 'price' => 180],
            ['id' => 3, 'name' => 'Папка для документов', 'price' => 320]
        ];
    }
}
