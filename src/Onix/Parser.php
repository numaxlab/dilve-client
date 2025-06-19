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

        $this->xml = simplexml_load_string($xmlString);

        if ($this->xml === false) {
            throw new RuntimeException("Could not parse ONIX XML: " . implode(", ", libxml_get_errors()));
        }
    }

    public function parse()
    {
        if (is_array($this->xml->ONIXMessage->Product)) {
            $products = [];

            foreach ($this->xml->ONIXMessage->Product as $productXml) {
                $products[] = Product::fromXml($productXml);
            }

            return $products;
        } elseif ($this->xml->ONIXMessage->Product instanceof \SimpleXMLElement) {
            return Product::fromXml($this->xml->ONIXMessage->Product);
        }

        return null;
    }
}