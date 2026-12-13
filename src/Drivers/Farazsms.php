<?php

namespace Shetabit\Sms\Drivers;

use GuzzleHttp\Client;
use Shetabit\Sms\Abstracts\Driver;

class Farazsms extends Driver
{
    protected Client $client;

    /**
     * @param array<string, mixed> $settings
     */
    public function __construct(array $settings = [])
    {
        parent::__construct($settings);

        $this->client = $this->createClient();
    }

    protected function createClient() : Client
    {
        return new Client();
    }

    protected function sendTo(string $recipient) : mixed
    {
        if ($this->message->usesTemplate()) {
            return $this->post('/ws/v1/sms/pattern', $this->patternBody($recipient));
        }

        return $this->post('/ws/v1/sms/simple', $this->simpleBody($recipient));
    }

    /**
     * @param array<string, mixed> $body
     */
    protected function post(string $path, array $body) : mixed
    {
        $response = $this->client->request('POST', $this->url($path), [
            'json' => $body,
            'headers' => [
                'Api-Key' => $this->setting('apiKey'),
                'Accept' => 'application/json',
            ],
        ]);

        return json_decode((string) $response->getBody());
    }

    /**
     * @return array<string, mixed>
     */
    protected function simpleBody(string $recipient) : array
    {
        return [
            'text' => $this->message->toString(),
            'recipients' => [$recipient],
            'line_number' => $this->setting('from'),
            'number_format' => 'english',
        ];
    }

    /**
     * @return array<string, mixed>
     */
    protected function patternBody(string $recipient) : array
    {
        $template = $this->message->getTemplate();

        return [
            'code' => (string) $template['identifier'],
            'recipient' => $recipient,
            // The gateway takes the values of the variables of a pattern as strings.
            'attributes' => array_map(static fn (mixed $value) : string => (string) $value, $template['params']),
            'line_number' => $this->setting('from'),
            'number_format' => 'english',
        ];
    }

    protected function url(string $path) : string
    {
        return rtrim($this->setting('url'), '/').$path;
    }
}
