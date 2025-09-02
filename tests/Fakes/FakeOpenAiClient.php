<?php

namespace Tests\Fakes;

use GuzzleHttp\ClientInterface;
use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;
use GuzzleHttp\Promise\PromiseInterface;
use GuzzleHttp\Psr7\Response;
use GuzzleHttp\Promise\Create;
class FakeOpenAiClient implements ClientInterface
{
    public function send(RequestInterface $request, array $options = []): ResponseInterface
    {
        return new Response(200, [], json_encode([
            'choices' => [[
                'message' => [
                    'content' => json_encode([
                        'language' => 'en',
                        'product' => [
                            'title' => 'Fake Product',
                            'short_description' => 'Short desc',
                            'description' => 'Longer description',
                        ],
                        'attributes' => [
                            ['name' => 'Color', 'value' => 'Red']
                        ],
                        'features' => ['Feature 1']
                    ])
                ]
            ]]
        ]));
    }

    public function sendAsync(RequestInterface $request, array $options = []): PromiseInterface
    {
        return Create::promiseFor($this->send($request, $options));
    }

    public function request(string $method, $uri, array $options = []): ResponseInterface
    {
        return $this->send(new \GuzzleHttp\Psr7\Request($method, $uri), $options);
    }

    public function requestAsync(string $method, $uri, array $options = []): PromiseInterface
    {
        return Create::promiseFor($this->request($method, $uri, $options));
    }

    public function getConfig($option = null)
    {
        return null;
    }
}