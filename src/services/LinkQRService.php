<?php

namespace mskayali\paywall\services;

use mskayali\paywall\models\LinkQrGenerateRequest;
use mskayali\paywall\models\LinkQrGenerateResponse;
use yii\base\Component;
use yii\base\InvalidConfigException;
use yii\helpers\Json;



class LinkQRService extends Component
{
    /** @var \yii\httpclient\Client */
    public $client;

    public function init()
    {
        parent::init();
        if ($this->client === null) {
            throw new InvalidConfigException('The "client" property must be set.');
        }
        // Only set baseUrl if not already configured by the user
        if (empty($this->client->baseUrl)) {
            if (defined('YII_ENV') && YII_ENV == 'dev') {
                $this->client->baseUrl = 'https://test-payment-api.itspaywall.com';
            } else {
                $this->client->baseUrl = 'https://payment-api.paywall.com.tr';
            }
        }
    }
    /**
     * 📌 Create LinkQR Payment Order
     */
    public function generate(LinkQrGenerateRequest $request): LinkQrGenerateResponse
    {
        if (!$request->validate()) {
            throw new \InvalidArgumentException("LinkQrGenerateRequest validation failed: " . json_encode($request->getErrors()));
        }

        $response = $this->client
            ->post('api/paywall/linkqr/generate', $request->toApiArray())
            ->send();

        if ($response->isOk) {
            return LinkQrGenerateResponse::fromApi($response->data);
        }

        throw new \yii\web\HttpException($response->statusCode, json_encode($response->data));
    }
}