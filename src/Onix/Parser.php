<?php

namespace NumaxLab\Dilve\Onix;

use NumaxLab\Dilve\Onix\Dto\Product;
use RuntimeException;
use SimpleXMLElement;

class Parser
{
    private SimpleXMLElement $xml;

    public function __construct(string $xmlString)
    {
        libxml_use_internal_errors(true);

        $result = simplexml_load_string($xmlString);

        if ($result === false) {
            $errors = array_map(fn(\LibXMLError $e) => trim($e->message), libxml_get_errors());
            libxml_clear_errors();
            throw new RuntimeException("Could not parse ONIX XML: " . implode(", ", $errors));
        }

        $this->xml = $result;
    }

    public function parse(): Product|array|null
    {
        // xpath returns an array (possibly empty) — more reliable than property access for missing nodes
        $productNodes = $this->xml->xpath('//ONIXMessage/Product');

        if (empty($productNodes)) {
            return null;
        }

        if (count($productNodes) === 1) {
            return Product::fromXml($productNodes[0]);
        }

        return array_map(fn(SimpleXMLElement $node) => Product::fromXml($node), $productNodes);
    }
}