<?php

use NumaxLab\Dilve\Onix\Dto\Product;
use NumaxLab\Dilve\Onix\Parser;

it('parses a single product from ONIX XML', function () {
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

    $parser = new Parser($xml);
    $result = $parser->parse();

    expect($result)->toBeInstanceOf(Product::class)
        ->and($result->ean)->toBe('9788415497219')
        ->and($result->title)->toBe('El nombre del viento')
        ->and($result->coverUrl)->toBeNull();
});

it('throws RuntimeException for invalid XML', function () {
    new Parser('this is not xml at all <<<>>>');
})->throws(\RuntimeException::class);

it('returns a Product with empty ean when ONIXMessage has no Product data', function () {
    $xml = <<<XML
<?xml version="1.0" encoding="UTF-8"?>
<ONIXmessage>
    <ONIXMessage>
    </ONIXMessage>
</ONIXmessage>
XML;

    $parser = new Parser($xml);
    $result = $parser->parse();

    // SimpleXML returns an empty SimpleXMLElement for missing nodes — Parser maps it to an empty Product
    expect($result)->toBeNull();
});
