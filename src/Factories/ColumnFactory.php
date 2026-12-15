<?php

namespace ExportEngine\Factories;

use ExportEngine\DTO\Column;

class ColumnFactory
{
    /**
     * @param array|array<string, string|bool>|array{name: string, title: string, active: bool, required: bool} $data
     * @return Column|null
     */
    public static function createColumnByData(array $data): ?Column
    {
        if (empty($data['name'])) {
            return null;
        }

        $isActive = (array_key_exists('active', $data) && $data['active']);
        $isRequired = (array_key_exists('required', $data) && $data['required']);
        $title = $data['title'] ?? null;

        return (new Column())
            ->setName($data['name'])
            ->setTitle($title)
            ->setActive($isActive)
            ->setRequired($isRequired);
    }
}
