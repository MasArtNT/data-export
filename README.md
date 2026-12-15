# Функционал экспорта данных

## На текущий момент реализован экспорт в файлы форматов csv, html, txt,  xls, xlsx и xml, xml2.

### Инициализация

```php
$driver = \ExportEngine\Factories\DriverFactory::buildByType('csv');
$exporter = new \ExportEngine\Exporter($driver); 
```

### Дополнительные возможности для csv,txt
```php
$driver = \ExportEngine\Factories\DriverFactory::buildByType('csv');

//режим принудительного экранирования данных: "Вася Питериский";"100.23";"vacia@mail.ru"
$driver->setStrongEnclosure(true);

//режим формирование данных как формул: ="Вася Питериский";="100.23";="vacia@mail.ru"
$driver->setAsFormulas(true);
```

### Формирование данных
```php
$exporter->setHeader([
   'id','name', 'email'
]);

$max = random_int(1000, 2000);
for ($i = 0; $i < $max; $i++) {
    $data []= [
                'id'    =>  $i,
                'name' => 'Вася Питериский',
                'email' => 'vacia@mail.ru'
            ];
}
$exporter->setData($data);
```

### Формирование больших объемов
```php

$exporter->setHeader([
   'id','name', 'email'
]);

$max = random_int(1000000, 2000000);
for ($i = 0; $i < $max; $i++) {
    $exporter->addRow([
        'id'    =>  $i,
        'name' => 'Вася Питериский',
        'email' => 'vacia@mail.ru'
    ]);
}
```

## Вывод в буфер
```php
$exporter->output('file.csv');
```

## Вывод в файл
```php
try{
    $exporter->exportToFile(__DIR__.'/cache/file.csv');
}
catch(Exception $ex){
    die($ex->getMessage());
}
```

## Посмотреть как работает в консоли
```bash
$ codetools php ./sandbox/example.php
```

## Протестировать unit
```bash
$ codetools php ./vendor/bin/phpunit --bootstrap ./tests/bootstrap.php --configuration ./tests/phpunit.xml --coverage-text
```

## Производительность (i3-4150 @ 3.5GHz, Windows 10, php 7.2.30, opcache.enable)
Замеры | csv | txt | xml | xml2 | xls | xlsx
--- | --- | --- | --- |--- |--- |---
время на 10к записей,сек | 0.6 | 0.6 | 0.6 | 0.6 | 1.0 | 1.2
память на 10к записей,Мб | 2 | 2 | 2 | 2 | 6 | 2
--- | --- | --- | --- |--- |--- |---
время на 65к записей,сек | 2.0 | 2.0 | 1.9 | 1.9 | 4.5 | 6.0
память на 65к записей,Мб | 2 | 2 | 2 | 2 | 26 | 2 
--- | --- | --- | --- |--- |--- |---
время на 1кк записей,сек | 14.5 | 14.5 | 16.0 | 16.0 | - | 72.0
память на 1кк записей,Мб | 2 | 2 | 2 | 2 | - | 2 
