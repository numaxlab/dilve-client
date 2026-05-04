# dilve-client

Cliente PHP para la [API de Dilve](https://www.dilve.es), el servicio de información bibliográfica de la industria editorial española.

## Requisitos

- PHP >= 8.1
- Extensiones: `libxml`, `simplexml`
- `symfony/http-client` ^7.3

## Instalación

```bash
composer require numaxlab/dilve-client
```

## Uso

```php
use NumaxLab\Dilve\Client;

$client = new Client('your-username', 'your-password');

// Obtener un producto por ISBN
$product = $client->getProductByIsbn('9788415497219');

echo $product->ean;      // EAN/ISBN
echo $product->title;    // Título
echo $product->coverUrl; // URL de portada (o null)

// Obtener varios productos por ISBN
$products = $client->getProductsByIsbn(['9788415497219', '9788445005576']);

foreach ($products as $product) {
    echo $product->title . PHP_EOL;
}
```

## Testing

```bash
composer install
composer test
```

## Licencia

MIT — ver [LICENSE](LICENSE)
