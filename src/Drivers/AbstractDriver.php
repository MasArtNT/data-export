<?php

namespace ExportEngine\Drivers;

use ExportEngine\Collections\ColumnCollection;
use ExportEngine\Contracts\ReadTransportInterface;
use ExportEngine\Exceptions\ExportException;
use ExportEngine\Service\Validators\Contracts\ValidatorServiceInterface;
use ExportEngine\Service\Validators\UniqueValidator;

class AbstractDriver
{
    protected $ext = '';
    protected $head = [];
    /** @var ReadTransportInterface */
    protected $readTransport;

    /** @var ValidatorServiceInterface */
    protected $validatorService;

    protected $fileColumns = [];
    protected $requiredColumns = [];
    /* @var ColumnCollection */
    protected $columnCollection = null;

    public function __construct(ColumnCollection $columnCollection = null)
    {
        if ($columnCollection !== null) {
            $this->columnCollection = $columnCollection;
        }
    }

    public function setSourceData(ReadTransportInterface $transport): self
    {
        $this->readTransport = $transport;
        return $this;
    }

    public function setHead(array $head)
    {
        $this->head = $head;
        return $this;
    }

    public function getExtension(): string
    {
        return $this->ext;
    }

    public function prepareValue(string $value): string
    {
        return trim($value);
    }

    protected function getValidator(): ValidatorServiceInterface
    {
        if ($this->validatorService) {
            return $this->validatorService;
        }

        if ($this->columnCollection !== null) {
            $this->setRequiredColumns($this->columnCollection->getRequiredColumnsName());
        }

        return $this->validatorService = new UniqueValidator($this->getRequiredColumns());
    }

    public function getFilteredRowsCount(): int
    {
        return $this->getValidator()->getFilteredRowsCount();
    }
    public function getColumnCollection(): ?ColumnCollection
    {
        return $this->columnCollection;
    }

    public function exportToFile(string $path): void
    {
        if ($columnCollection = $this->getColumnCollection()) {
            $requiredColumns = $columnCollection->getRequiredColumnsName();
            $fileColumns = $columnCollection->getActiveColumnsName();

            if (!$this->checkRequiredColumns($requiredColumns, $fileColumns)) {
                throw new ExportException('Required data is not specified!');
            }
        }
    }

    public function getRequiredColumns(): array
    {
        return $this->requiredColumns;
    }

    public function setRequiredColumns($requiredColumns): void
    {
        $this->requiredColumns = $requiredColumns;
    }

    protected function checkRequiredColumns(array $requiredColumns, array $fileColumns): bool
    {
        return empty($requiredColumns) || empty(array_diff($requiredColumns, $fileColumns));
    }

    protected function isColumnActive(string $name): bool
    {
        $columnCollection = $this->getColumnCollection();

        if (!$columnCollection) {
            return true;
        }

        return $columnCollection
            && $columnCollection->has($name)
            && $columnCollection->get($name)->isActive()
        ;
    }

    protected function normalizeFilename(string $fileName): string
    {
        return (string)filter_var(htmlspecialchars($fileName), FILTER_DEFAULT, FILTER_FLAG_STRIP_LOW);
    }
}
