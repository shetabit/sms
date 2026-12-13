<?php

namespace Shetabit\Sms\Tests\Unit\Drivers;

use Shetabit\Sms\Drivers\Farazsms;

final class FarazsmsTest extends DriverTestCase
{
    protected function driverName() : string
    {
        return 'farazsms';
    }

    protected function driverClass() : string
    {
        return Farazsms::class;
    }

    public function testItSendsAPlainMessageThroughTheSimpleEndpoint() : void
    {
        $driver = $this->driver(['apiKey' => 'the-api-key', 'from' => '90008361']);
        $this->fakeHttp($driver, [$this->jsonResponse(['status' => 'success'])]);

        $this->send($driver, ['09120000001']);

        $this->assertSame('POST', $this->request()->getMethod());
        $this->assertSame('https://api.iranpayamak.com/ws/v1/sms/simple', $this->requestUrl());
        $this->assertSame('the-api-key', $this->request()->getHeaderLine('Api-Key'));
        $this->assertSame('application/json', $this->request()->getHeaderLine('Accept'));
        $this->assertSame(
            [
                'text' => 'the message',
                'recipients' => ['09120000001'],
                'line_number' => '90008361',
                'number_format' => 'english',
            ],
            $this->requestJson()
        );
    }

    public function testItSendsAPatternWhenTheMessageUsesATemplate() : void
    {
        $driver = $this->driver(['apiKey' => 'the-api-key', 'from' => '90008361']);
        $this->fakeHttp($driver, [$this->jsonResponse(['status' => 'success'])]);

        $message = $this->message()->useTemplateIfSupports('the-pattern', ['name' => 'the name', 'code' => '12345']);

        $this->send($driver, ['09120000001'], $message);

        $this->assertSame('POST', $this->request()->getMethod());
        $this->assertSame('https://api.iranpayamak.com/ws/v1/sms/pattern', $this->requestUrl());
        $this->assertSame('the-api-key', $this->request()->getHeaderLine('Api-Key'));
        $this->assertSame(
            [
                'code' => 'the-pattern',
                'recipient' => '09120000001',
                'attributes' => ['name' => 'the name', 'code' => '12345'],
                'line_number' => '90008361',
                'number_format' => 'english',
            ],
            $this->requestJson()
        );
    }

    public function testItSendsTheCodeAndTheValuesOfThePatternAsStrings() : void
    {
        $driver = $this->driver();
        $this->fakeHttp($driver, [$this->jsonResponse([])]);

        $this->send($driver, ['09120000001'], $this->message()->useTemplateIfSupports(7, ['code' => 12345]));

        $this->assertSame('7', $this->requestJson()['code']);
        $this->assertSame(['code' => '12345'], $this->requestJson()['attributes']);
    }

    public function testItDoesNotDoubleTheSlashOfAConfiguredUrl() : void
    {
        $driver = $this->driver(['url' => 'https://api.iranpayamak.com/']);
        $this->fakeHttp($driver, [$this->jsonResponse([])]);

        $this->send($driver);

        $this->assertSame('https://api.iranpayamak.com/ws/v1/sms/simple', $this->requestUrl());
    }

    public function testItSendsOneRequestPerRecipient() : void
    {
        $driver = $this->driver();
        $this->fakeHttp($driver, [$this->jsonResponse([]), $this->jsonResponse([])]);

        $this->send($driver, ['09120000001', '09120000002']);

        $this->assertSame(2, $this->requestCount());
        $this->assertSame(['09120000001'], $this->requestJson(0)['recipients']);
        $this->assertSame(['09120000002'], $this->requestJson(1)['recipients']);
    }

    public function testItDecodesTheAnswerOfTheGateway() : void
    {
        $driver = $this->driver();
        $this->fakeHttp($driver, [$this->jsonResponse(['status' => 'success', 'data' => 12345])]);

        $answer = $this->send($driver);

        $this->assertIsObject($answer);
        $this->assertSame('success', $answer->status);
        $this->assertSame(12345, $answer->data);
    }
}
