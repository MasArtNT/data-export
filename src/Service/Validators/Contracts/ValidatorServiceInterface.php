<?php

namespace ExportEngine\Service\Validators\Contracts;

interface ValidatorServiceInterface
{
    /**
     * Выполняет валидацию данных
     */
    public function validate(array $data): bool;

    /**
     * Получает количество отфильтрованных строк
     */
    public function getFilteredRowsCount(): int;
}
