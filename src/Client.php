<?php

namespace NumaxLab\Dilve;


use NumaxLab\Dilve\Onix\Parser;
use Symfony\Component\HttpClient\HttpClient;
use Symfony\Contracts\HttpClient\HttpClientInterface;

class Client
{
    private const API_URL = 'http://www.dilve.es/dilve/dilve/';
    private HttpClientInterface $httpClient;

    private string $username;
    private string $password;

    public function __construct(string $username, string $password)
    {
        $this->username = $username;
        $this->password = $password;

        $this->httpClient = HttpClient::create([
            'base_uri' => self::API_URL,
        ]);
    }

    public function getProductByIsbn(string $isbn)
    {
        return $this->sendRequest('getRecordsX.do', [
            'identifier' => $isbn,
        ]);
    }

    private function sendRequest(string $uri, array $queryParams = [])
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

    public function getProductsByIsbn(array $isbns)
    {
        return $this->sendRequest('getRecordsX.do', [
            'identifier' => implode('|', $isbns),
        ]);
    }
}
