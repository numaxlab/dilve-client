<?php

namespace NumaxLab\Dilve;


use NumaxLab\Dilve\Onix\Dto\Product;
use NumaxLab\Dilve\Onix\Parser;
use Symfony\Component\HttpClient\HttpClient;
use Symfony\Contracts\HttpClient\HttpClientInterface;

class Client
{
    private const API_URL = 'https://www.dilve.es/dilve/dilve/';
    private HttpClientInterface $httpClient;

    private string $username;
    private string $password;

    public function __construct(
        string $username,
        string $password,
        ?HttpClientInterface $httpClient = null,
    ) {
        $this->username = $username;
        $this->password = $password;

        $this->httpClient = $httpClient ?? HttpClient::create([
            'base_uri' => self::API_URL,
        ]);
    }

    public function getProductByIsbn(string $isbn): ?Product
    {
        return $this->sendRequest('getRecordsX.do', [
            'identifier' => $isbn,
        ]);
    }

    /**
     * @param string[] $isbns
     * @return Product[]|Product|null
     */
    public function getProductsByIsbn(array $isbns): Product|array|null
    {
        return $this->sendRequest('getRecordsX.do', [
            'identifier' => implode('|', $isbns),
        ]);
    }

    private function sendRequest(string $uri, array $queryParams = []): Product|array|null
    {
        $response = $this->httpClient->request('GET', $uri, [
            'query' => array_merge($queryParams, [
                'user' => $this->username,
                'password' => $this->password,
                'metadataformat' => 'ONIX',
                'version' => '3.1',
                'encoding' => 'UTF-8',
            ]),
        ]);

        $xmlString = $response->getContent();

        $parser = new Parser($xmlString);

        return $parser->parse();
    }
}
