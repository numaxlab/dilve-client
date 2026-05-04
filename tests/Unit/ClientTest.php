<?php

use NumaxLab\Dilve\Client;
use NumaxLab\Dilve\Onix\Dto\Product;
use Symfony\Component\HttpClient\MockHttpClient;
use Symfony\Component\HttpClient\Response\MockResponse;

function mockDilveHttpClient(string $xmlBody): MockHttpClient
{
    return new MockHttpClient(new MockResponse($xmlBody, [
        'http_code' => 200,
        'response_headers' => ['Content-Type' => 'text/xml'],
    ]));
}

it('returns a Product when a single ISBN is found', function () {
    $xml = <<<XML
<?xml version="1.0" encoding="UTF-8"?>
<ONIXmessage>
    <ONIXMessage>
        <Product>
            <RecordReference>9788415497219</RecordReference>
            <DescriptiveDetail>
                <TitleDetail>
                    <TitleElement>
                        <TitleText>El nombre del viento</TitleText>
                    </TitleElement>
                </TitleDetail>
            </DescriptiveDetail>
        </Product>
    </ONIXMessage>
</ONIXmessage>
XML;

    $client = new Client('user', 'pass', mockDilveHttpClient($xml));
    $product = $client->getProductByIsbn('9788415497219');

    expect($product)->toBeInstanceOf(Product::class)
        ->and($product->ean)->toBe('9788415497219')
        ->and($product->title)->toBe('El nombre del viento');
});

it('returns a Product with cover URL when CollateralDetail has front cover', function () {
    $xml = <<<XML
<?xml version="1.0" encoding="UTF-8"?>
<ONIXmessage>
    <ONIXMessage>
        <Product>
            <RecordReference>9788415497219</RecordReference>
            <DescriptiveDetail>
                <TitleDetail>
                    <TitleElement>
                        <TitleText>El nombre del viento</TitleText>
                    </TitleElement>
                </TitleDetail>
            </DescriptiveDetail>
            <CollateralDetail>
                <SupportingResource>
                    <ResourceContentType>01</ResourceContentType>
                    <ResourceVersion>
                        <ResourceLink>https://www.dilve.es/covers/9788415497219.jpg</ResourceLink>
                    </ResourceVersion>
                </SupportingResource>
            </CollateralDetail>
        </Product>
    </ONIXMessage>
</ONIXmessage>
XML;

    $client = new Client('user', 'pass', mockDilveHttpClient($xml));
    $product = $client->getProductByIsbn('9788415497219');

    expect($product)->toBeInstanceOf(Product::class)
        ->and($product->coverUrl)->toBe('https://www.dilve.es/covers/9788415497219.jpg');
});

it('returns an array of Products when multiple ISBNs are requested', function () {
    $xml = <<<XML
<?xml version="1.0" encoding="UTF-8"?>
<ONIXmessage>
    <ONIXMessage>
        <Product>
            <RecordReference>9788415497219</RecordReference>
            <DescriptiveDetail>
                <TitleDetail>
                    <TitleElement>
                        <TitleText>Libro A</TitleText>
                    </TitleElement>
                </TitleDetail>
            </DescriptiveDetail>
        </Product>
        <Product>
            <RecordReference>9788445005576</RecordReference>
            <DescriptiveDetail>
                <TitleDetail>
                    <TitleElement>
                        <TitleText>Libro B</TitleText>
                    </TitleElement>
                </TitleDetail>
            </DescriptiveDetail>
        </Product>
    </ONIXMessage>
</ONIXmessage>
XML;

    $client = new Client('user', 'pass', mockDilveHttpClient($xml));
    $products = $client->getProductsByIsbn(['9788415497219', '9788445005576']);

    expect($products)->toBeArray()->toHaveCount(2)
        ->and($products[0])->toBeInstanceOf(Product::class)
        ->and($products[0]->title)->toBe('Libro A')
        ->and($products[1]->title)->toBe('Libro B');
});

it('accepts an injected HttpClientInterface for testability', function () {
    $mockClient = mockDilveHttpClient(<<<XML
<?xml version="1.0" encoding="UTF-8"?>
<ONIXmessage><ONIXMessage><Product>
    <RecordReference>0000000000000</RecordReference>
    <DescriptiveDetail><TitleDetail><TitleElement><TitleText>Mock</TitleText></TitleElement></TitleDetail></DescriptiveDetail>
</Product></ONIXMessage></ONIXmessage>
XML);

    $client = new Client('u', 'p', $mockClient);

    expect($client->getProductByIsbn('0000000000000'))->toBeInstanceOf(Product::class);
});
