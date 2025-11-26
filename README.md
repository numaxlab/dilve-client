# DILVE Client

Cliente PHP para la API de [DILVE](http://www.dilve.es/).

## Instalación

Puedes instalar la librería a través de [Composer](https://getcomposer.org/):

```bash
composer require numaxlab/dilve-client
```

## Uso

```php
<?php

require_once 'vendor/autoload.php';

use NumaxLab\Dilve\Client;

$client = new Client('username', 'password');

$book = $client->getProductByIsbn('978-84-9867-219-4');

```
