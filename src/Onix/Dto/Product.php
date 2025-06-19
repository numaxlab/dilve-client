<?php

namespace NumaxLab\Dilve\Onix\Dto;

use SimpleXMLElement;

class Product
{
    // https://ns.editeur.org/onix/en/158
    public const RESOURCE_CONTENT_TYPE_FRONT_COVER = '01';
    public const RESOURCE_CONTENT_TYPE_COVER_PACK = '03';

    public function __construct(
        public readonly ?string $ean = null,
        public readonly ?string $title = null,
        public readonly ?string $coverUrl = null,
    ) {}

    public static function fromXml(SimpleXMLElement $xml): self
    {
        $coverUrl = null;

        if ($xml->CollateralDetail) {
            if (is_array($xml->CollateralDetail->SupportingResource)) {
                foreach ($xml->CollateralDetail->SupportingResource as $resource) {
                    if (
                        ((string)$resource->ResourceContentType === self::RESOURCE_CONTENT_TYPE_FRONT_COVER ||
                            (string)$resource->ResourceContentType === self::RESOURCE_CONTENT_TYPE_COVER_PACK) &&
                        $resource->ResourceVersion->ResourceLink
                    ) {
                        $coverUrl = self::checkUrl((string)$resource->ResourceVersion->ResourceLink);
                        break;
                    }
                }
            } else {
                if (
                    ((string)$xml->CollateralDetail->SupportingResource->ResourceContentType === self::RESOURCE_CONTENT_TYPE_FRONT_COVER ||
                        (string)$xml->CollateralDetail->SupportingResource->ResourceContentType === self::RESOURCE_CONTENT_TYPE_COVER_PACK) &&
                    $xml->CollateralDetail->SupportingResource->ResourceVersion->ResourceLink
                ) {
                    $coverUrl = self::checkUrl(
                        (string)$xml->CollateralDetail->SupportingResource->ResourceVersion->ResourceLink,
                    );
                }
            }
        }

        return new self(
            ean: (string)$xml->RecordReference,
            title: (string)$xml->DescriptiveDetail->TitleDetail->TitleElement->TitleText,
            coverUrl: $coverUrl,
        );
    }

    private static function checkUrl(string $url): ?string
    {
        $isValid = filter_var($url, FILTER_VALIDATE_URL) !== false;
        $scheme = parse_url($url, PHP_URL_SCHEME);
        $isHttpScheme = in_array($scheme, ['http', 'https'], true);
        $isImage = preg_match('/\.(jpe?g|png|gif|bmp|webp|svg)$/i', parse_url($url, PHP_URL_PATH) ?? '');

        if (!$isValid || !$isHttpScheme || !$isImage) {
            return null;
        }

        return $url;
    }
}
