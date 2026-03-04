<?php

namespace mskayali\paywall\services;

use yii\base\Component;
use yii\base\InvalidConfigException;
use yii\helpers\Json;
use mskayali\paywall\models\BaseResponse;
use mskayali\paywall\models\ProviderListBody;

class ProviderService extends Component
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
     * Get Provider List
     *
     * @param string $apikeyprivate
     * @param string $apiclientprivate
     * @return ProviderListBody|array
     * @throws \yii\web\HttpException
     * @throws \Exception
     */
    public function getProviderList(string $apikeyprivate, string $apiclientprivate): ProviderListBody|array
    {
        $response = $this->client
            ->get('/api/provider/list')
            ->send();

        if ($response->isOk) {
            $baseResponse = new BaseResponse();
            if ($baseResponse->load($response->data, '')) {
                return $baseResponse->toResponse(ProviderListBody::class);
            }
        }

        throw new \yii\web\HttpException($response->statusCode, Json::encode($response->data));
    }
    /**
     * Get Provider List by Region
     *
     * @param int $regionId
     * @param string $apikeyprivate
     * @param string $apiclientprivate
     * @return ProviderListBody|array
     * @throws \yii\web\HttpException
     * @throws \Exception
     */
    public function getProviderListByRegion(
        int $regionId,
        string $apikeyprivate,
        string $apiclientprivate
    ): ProviderListBody|array {
        $response = $this->client
            ->get("/api/provider/{$regionId}/list")
            ->send();

        if ($response->isOk) {
            $baseResponse = new BaseResponse();
            if ($baseResponse->load($response->data, '')) {
                return $baseResponse->toResponse(ProviderListBody::class);
            }
        }

        throw new \yii\web\HttpException($response->statusCode, Json::encode($response->data));
    }
}
