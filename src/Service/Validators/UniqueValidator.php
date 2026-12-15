<?php

namespace ExportEngine\Service\Validators;

use ExportEngine\Service\Validators\Contracts\ValidatorServiceInterface;

class UniqueValidator implements ValidatorServiceInterface
{
    protected $data = [];
    protected $filteredRowsCount = 0;
    protected $fields = [];

    public function __construct(array $fields = [])
    {
        $this->fields = $fields;
    }

    public function getFilteredRowsCount(): int
    {
        return $this->filteredRowsCount;
    }

    public function validate(array $data): bool
    {
        if ($this->fields) {
            foreach ($this->fields as $field) {
                if (empty($data[$field])) {
                    $this->filteredRowsCount++;
                    return false;
                }
            }
        }

        if (!$this->isUnique($data)) {
            $this->filteredRowsCount++;
            return false;
        }

        return true;
    }

    public function isUnique(array $data): bool
    {
        if (empty($this->fields)) {
            return true;
        }

        $hash = $this->getHash($this->getRowFromData($data));
        if (isset($this->data[$hash])) {
            return false;
        }

        $this->data[$hash] = 1;
        return true;
    }

    protected function getHash(array $row): string
    {
        return implode('#', $row);
    }

    protected function getRowFromData(array $data): array
    {
        return array_map(static function ($field) use ($data) {
            return $data[$field] ?? null;
        }, $this->fields);
    }
}