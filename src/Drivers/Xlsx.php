<?php

namespace ExportEngine\Drivers;

use Box\Spout\Common\Exception\IOException;
use Box\Spout\Writer\Common\Creator\WriterEntityFactory;
use ExportEngine\Exceptions\ExportException;

class Xlsx extends Csv
{
    use FileNameTrait;

    protected $ext = 'xlsx';

    /**
     * @param string $path
     * @throws ExportException
     * @throws IOException
     * @throws \Box\Spout\Writer\Exception\InvalidSheetNameException
     * @throws \Box\Spout\Writer\Exception\WriterNotOpenedException
     */
    public function exportToFile(string $path): void
    {
        parent::exportToFile($path);

        $ext = $this->getExtension();

        try {
            $writer = WriterEntityFactory::createXLSXWriter();
            $writer->openToFile($path);
        } catch (IOException $e) {
            throw new ExportException('Unable to open file to write! error: ' . $e->getMessage());
        }
        $writer->getCurrentSheet()->setName($this->createScheetName($path));

        $writer->addRow(WriterEntityFactory::createRowFromArray($this->head));

        foreach ($this->readTransport->read() as $row) {
            foreach ($row as $id => $value) {
                $row[$id] = $this->prepareValue((string)$value);
            }
            $writer->addRow(WriterEntityFactory::createRowFromArray($row));
        }

        $writer->close();
    }
}
