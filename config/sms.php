<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Default Driver
    |--------------------------------------------------------------------------
    |
    | This value determines which of the following gateway to use.
    | You can switch to a different driver at runtime.
    |
    */
    'default' => 'textlocal',

    /*
    |--------------------------------------------------------------------------
    | List of Drivers
    |--------------------------------------------------------------------------
    |
    | These are the list of drivers to use for this package.
    | You can change the name. Then you'll have to change
    | it in the map array too.
    |
    */
    'drivers' => [
        // Install: composer require aws/aws-sdk-php
        'sns' => [
            'key' => 'Your AWS SNS Access Key',
            'secret' => 'Your AWS SNS Secret Key',
            'region' => 'Your AWS SNS Region',
            'sender' => 'Your AWS SNS Sender ID',
            'type' => 'Transactional', // Or: 'Promotional'
        ],
        'textlocal' => [
            'url' => 'http://api.textlocal.in/send/', // Country Wise this may change.
            'username' => 'Your Username',
            'hash' => 'Your Hash',
            'sender' => 'Sender Name',
        ],
        // Install: composer require twilio/sdk
        'twilio' => [
            'sid' => 'Your SID',
            'token' => 'Your Token',
            'from' => 'Your Default From Number',
        ],
        // Install: composer require mediaburst/clockworksms
        'clockwork' => [
            'key' => 'Your clockwork API Key',
        ],
        'linkmobility' => [
            'url' => 'http://simple.pswin.com', // Country Wise this may change.
            'username' => 'Your Username',
            'password' => 'Your Password',
            'sender' => 'Sender name',
        ],
        // Install: composer require melipayamak/php
        'melipayamak' => [
            'username' => 'Your Username',
            'password' => 'Your Password',
            'from' => 'Your Default From Number',
            'flash' => false,
        ],
        // Install: composer require kavenegar/php
        'kavenegar' => [
            'apiKey' => 'Your Api Key',
            'from' => 'Your Default From Number',
        ],
        'smsir' => [
            'url' => 'https://api.sms.ir',
            'apiKey' => 'Your Api Key',
            'from' => 'Your Default From Number',
        ],
        // Requires: ext-soap
        'tsms' => [
            'url' => 'http://www.tsms.ir/soapWSDL/?wsdl',
            'username' => 'Your Username',
            'password' => 'Your Password',
            'from' => 'Your Default From Number',
        ],
        // Recipients in the local format: 09120000000
        'farazsms' => [
            'url' => 'https://api.iranpayamak.com',
            'apiKey' => 'Your Api Key',
            'from' => 'Your Default From Number',
        ],
        // Install: composer require smsgatewayme/client
        'smsgatewayme' => [
            'apiToken' => 'Your Api Token',
            'from' => 'Your Default Device ID',
        ],
        // Every number, the sender as well as the recipients, in E.164 format: +989120000000
        'ippanel' => [
            'url' => 'https://edge.ippanel.com/v1',
            'apiKey' => 'Your Api Key',
            'from' => 'Your Default From Number',
        ],
        'asanak' => [
            'url' => 'https://sms.asanak.ir/webservice/v2rest',
            'username' => 'Your Username',
            'password' => 'Your Password',
            'from' => 'Your Default From Number',
            'sendToBlackList' => true, // Deliver to numbers that blocked advertising messages as well.
        ],
        'ghasedak' => [
            'url' => 'https://gateway.ghasedak.me/rest/api/v1/WebService',
            'apiKey' => 'Your Api Key',
            'from' => 'Your Default From Number',
        ],
        'magfa' => [
            'url' => 'https://sms.magfa.com/api/http/sms/v2',
            'username' => 'Your Username',
            'password' => 'Your Service Password',
            'domain' => 'Your Domain',
        ],
        'amootsms' => [
            'url' => 'https://portal.amootsms.com/rest',
            'token' => 'Your Token',
            'from' => 'Your Default From Number',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Class Maps
    |--------------------------------------------------------------------------
    |
    | This is the array of Classes that maps to Drivers above.
    | You can create your own driver if you like and add the
    | config in the drivers array and the class to use for
    | here with the same name. You will have to extend
    | Shetabit\Sms\Abstracts\Driver in your driver.
    |
    */
    'map' => [
        'sns' => \Shetabit\Sms\Drivers\Sns::class,
        'textlocal' => \Shetabit\Sms\Drivers\Textlocal::class,
        'twilio' => \Shetabit\Sms\Drivers\Twilio::class,
        'clockwork' => \Shetabit\Sms\Drivers\Clockwork::class,
        'linkmobility' => \Shetabit\Sms\Drivers\Linkmobility::class,
        'melipayamak' => \Shetabit\Sms\Drivers\Melipayamak::class,
        'kavenegar' => \Shetabit\Sms\Drivers\Kavenegar::class,
        'smsir' => \Shetabit\Sms\Drivers\Smsir::class,
        'tsms' => \Shetabit\Sms\Drivers\Tsms::class,
        'farazsms' => \Shetabit\Sms\Drivers\Farazsms::class,
        'smsgatewayme' => \Shetabit\Sms\Drivers\SmsGatewayMe::class,
        'ippanel' => \Shetabit\Sms\Drivers\Ippanel::class,
        'asanak' => \Shetabit\Sms\Drivers\Asanak::class,
        'ghasedak' => \Shetabit\Sms\Drivers\Ghasedak::class,
        'magfa' => \Shetabit\Sms\Drivers\Magfa::class,
        'amootsms' => \Shetabit\Sms\Drivers\Amootsms::class,
    ],
];
