<?php

namespace mskayali\paywall\services;

use mskayali\paywall\models\BaseResponse;
use mskayali\paywall\models\TempCardBody;
use mskayali\paywall\models\TempCardRequest;
use mskayali\paywall\models\TempTokenRequest;
use mskayali\paywall\models\TempTokenBody;


use yii\base\Component;
use yii\base\InvalidConfigException;
use yii\helpers\Json;


class PaywallService extends Component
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
                $this->client->baseUrl = 'https://test-card-api.itspaywall.com';
            } else {
                $this->client->baseUrl = 'https://api.paywall.com.tr/';
            }
        }
    }

    /**
     * Creates a TempToken.
     *
     * @param TempTokenRequest $request
     * @return TempTokenBody|array
     * @throws \Exception
     * @throws \yii\web\HttpException
     */
    public function createTempToken(TempTokenRequest $request): TempTokenBody|array
    {
        if (!$request->validate()) {
            throw new \Exception('TempTokenRequest validation failed: ' . json_encode($request->getErrors()));
        }

        $response = $this->client
            ->post('/api/paywall/temptoken', $request->toApiArray())
            ->send();

        if ($response->isOk) {
            $baseResponse = new BaseResponse();
            if ($baseResponse->load($response->data, '')) {
                // Maps Body field to TempTokenBody model and returns according to BaseResponse schema
                return $baseResponse->toResponse(TempTokenBody::class);
            }
        }

        throw new \yii\web\HttpException($response->statusCode, Json::encode($response->data));
    }
    /**
     * Create TempCard
     *
     * @param TempCardRequest $request
     * @param string $token
     * @return TempCardBody|array
     * @throws \Exception
     * @throws \yii\web\HttpException
     */
    public function createTempCard(TempCardRequest $request, string $token): TempCardBody|array
    {
        if (!$request->validate()) {
            throw new \Exception('TempCardRequest validation failed: ' . json_encode($request->getErrors()));
        }

        $response = $this->client
            ->post('/api/paywall/tempcard', $request->toApiArray(), [
                'token' => $token,
            ])
            ->send();

        if ($response->isOk) {
            $baseResponse = new BaseResponse();
            if ($baseResponse->load($response->data, '')) {
                return $baseResponse->toResponse(TempCardBody::class);
            }
        }

        throw new \yii\web\HttpException($response->statusCode, Json::encode($response->data));
    }

}


