<?php

use NumaxLab\Dilve\Onix\Dto\Product;

it('constructs a Product with all properties', function () {
    $product = new Product(
        ean: '9788415497219',
        title: 'El nombre del viento',
        coverUrl: 'https://example.com/cover.jpg',
    );

    expect($product->ean)->toBe('9788415497219')
        ->and($product->title)->toBe('El nombre del viento')
        ->and($product->coverUrl)->toBe('https://example.com/cover.jpg');
});

it('constructs a Product with null defaults', function () {
    $product = new Product();

    expect($product->ean)->toBeNull()
        ->and($product->title)->toBeNull()
        ->and($product->coverUrl)->toBeNull();
});

it('filters out invalid cover URL', function () {
    $xml = simplexml_load_string(<<<XML
<Product>
    <RecordReference>9788415497219</RecordReference>
    <DescriptiveDetail>
        <TitleDetail>
            <TitleElement>
                <TitleText>Test</TitleText>
            </TitleElement>
        </TitleDetail>
    </DescriptiveDetail>
    <CollateralDetail>
        <SupportingResource>
            <ResourceContentType>01</ResourceContentType>
            <ResourceVersion>
                <ResourceLink>not-a-valid-url</ResourceLink>
            </ResourceVersion>
        </SupportingResource>
    </CollateralDetail>
</Product>
XML);

    $product = Product::fromXml($xml);
    expect($product->coverUrl)->toBeNull();
});

it('accepts COVER_PACK resource content type', function () {
    $xml = simplexml_load_string(<<<XML
<Product>
    <RecordReference>9788415497219</RecordReference>
    <DescriptiveDetail>
        <TitleDetail>
            <TitleElement>
                <TitleText>Test</TitleText>
            </TitleElement>
        </TitleDetail>
    </DescriptiveDetail>
    <CollateralDetail>
        <SupportingResource>
            <ResourceContentType>03</ResourceContentType>
            <ResourceVersion>
                <ResourceLink>https://example.com/cover.png</ResourceLink>
            </ResourceVersion>
        </SupportingResource>
    </CollateralDetail>
</Product>
XML);

    $product = Product::fromXml($xml);
    expect($product->coverUrl)->toBe('https://example.com/cover.png');
});
