# Delivery Proxy

Этот проект представляет собой минимальное приложение **Laravel**, которое выступает прокси между сайтом и агрегатором служб доставки [EshopLogistic](https://eshoplogistic.ru/). Сервис позволяет получать список доступных служб доставки и рассчитывать стоимость отправки.

## Установка и запуск

1. Установите зависимости PHP и Node:
   ```bash
   composer install
   npm install
   ```
2. Скопируйте файл `.env.example` в `.env` и задайте необходимые переменные:
   ```env
   ESHOPLOGISTIC_BASE_URI=https://example.com
   ESHOPLOGISTIC_KEY=your_api_key
   ```
3. Сгенерируйте ключ приложения и выполните миграции:
   ```bash
   php artisan key:generate
   php artisan migrate
   ```
4. Запустите сервер разработки:
   ```bash
   php artisan serve
   ```
   Скрипт `composer dev` запускает сервер, очередь и сборку фронтенда одновременно.

## Основная логика

### Регистрация сервиса
Сервис `Delivery` регистрируется в `AppServiceProvider` и получает HTTP‑клиент и список доступных служб:
```php
$this->app->singleton(Delivery::class, function ($app) {
    $baseUri  = config('services.delivery.base_uri');
    $key      = config('services.delivery.key');
    $services = config('services.delivery.services');

    return new Delivery(new DeliveryClient($baseUri, $key), $services);
});
```

### Конфигурация
Параметры подключения к API задаются в `config/services.php`:
```php
'delivery' => [
    'base_uri' => env('ESHOPLOGISTIC_BASE_URI'),
    'key'      => env('ESHOPLOGISTIC_KEY'),
    'services' => [
        'sdek'    => 'СДЭК',
        'delline' => 'Деловые линии',
        'energija'=> 'Энергия',
        'pecom'   => 'ПЭК',
        'kit'     => 'КИТ',
        'zde'     => 'ЖелДорЭкспедиция',
        'baikal'  => 'Байкал Сервис',
    ]
],
```

### Запрос стоимости доставки
HTTP‑маршрут `/api/delivery/calculate` обрабатывается `DeliveryController`:
```php
Route::group(['prefix' => 'delivery'], function () {
    Route::get('calculate', [DeliveryController::class, 'calculate'])
        ->name('delivery.calculate');
});
```
Контроллер формирует `DeliveryRequestAdapter`, вычисляет ключ кеша и либо отдаёт сохранённый результат, либо обращается к API:
```php
$deliveryRequestAdapter = new DeliveryRequestAdapter(...);
$cacheKey = md5(base64_encode(serialize($deliveryRequestAdapter->toArray())));
Cache::forget($cacheKey);
$response = Cache::get($cacheKey);

if ($response) {
    $response = unserialize(base64_decode($response));
} else {
    $response = $delivery->getDeliveryContent($deliveryRequestAdapter);
    Cache::put($cacheKey, base64_encode(serialize($response)), 60 * 60 * 24);
}
```
`Delivery` обращается к клиенту `DeliveryClient` и приводит ответ к единому виду:
```php
$response = $this->deliveryClient->calculateRequest($deliveryRequestAdapter->toArray());
return [
    'service' => $this->services[$deliveryRequestAdapter->service],
    'result'  => $response,
    'image'   => isset($response['terminals'])
        ? (isset($response['terminals'][0]) ? ($response['terminals'][0]['image'] ?? null) : null)
        : null,
];
```

### Валидация запроса
Класс `CalculateDelivery` определяет правила проверки данных:
```php
return [
    'to'        => 'required|string',
    'weight'    => 'required|numeric',
    'service'   => 'required|string|in:' . implode(',', array_keys(config('services.delivery.services', []))),
    'dimensions'=> 'required|regex:/^\d+\*\d+\*\d+$/',
    'count'     => 'numeric|min:1',
    'price'     => 'numeric',
    'payment'   => 'string|in:card, cash, cashless, prepay, upon_receipt',
    'offers'    => 'array',
    'offers.*'  => 'json|nullable',
    'address'   => 'string',
    'force'     => 'boolean',
];
```

## Тестирование
Запуск тестов выполняется командой:
```bash
composer test
```
В проекте присутствуют простые тесты, проверяющие успешный ответ домашней страницы:
```php
$response = $this->get('/');
$response->assertStatus(200);
```

## Использование API
Пример запроса для расчёта стоимости доставки:
```bash
curl "http://localhost:8000/api/delivery/calculate?to=Москва&weight=1&service=sdek&dimensions=10*10*10"
```
Ответ содержит информацию о выбранной службе и расчёт стоимости.

## Лицензия
Проект распространяется под лицензией MIT.
