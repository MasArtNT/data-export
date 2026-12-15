<?php

namespace ExportEngine\Service\Serialize;

class DataTransformer
{
    public static function pack(array $data): string
    {
        return base64_encode(serialize($data));
    }

    public static function unpack(string $str): array
    {
        return unserialize(base64_decode($str), ['allowed_classes' => false]);
    }
}
