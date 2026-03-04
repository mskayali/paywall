<?php

namespace mskayali\paywall\services;

use mskayali\paywall\models\PairAsyncConfirmBody;
use mskayali\paywall\models\PairAsyncConfirmRequest;
use mskayali\paywall\models\PairAsyncRequestDelete;
use mskayali\paywall\models\PairAsyncRequestDeleteBody;
use mskayali\paywall\models\PairAsyncUnpairBody;
use mskayali\paywall\models\PairAsyncUnpairRequest;
use mskayali\paywall\models\PairSyncRequest;
use mskayali\paywall\models\PairSyncRequestBody;
use mskayali\paywall\models\PairSyncRequestDelete;
use mskayali\paywall\models\PairSyncRequestDeleteBody;
use yii\base\Component;
use yii\base\InvalidConfigException;
use yii\helpers\Json;
use mskayali\paywall\models\BaseResponse;
use mskayali\paywall\models\PairAsyncRequest;
use mskayali\paywall\models\PairAsyncRequestBody;

class PairService extends Component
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
     * Async Pair Request
     *
     * @param PairAsyncRequest $request
     * @return PairAsyncRequestBody|array
     * @throws \yii\web\HttpException
     * @throws \Exception
     */
    public function requestAsyncPair(PairAsyncRequest $request): PairAsyncRequestBody|array
    {
        if (!$request->validate()) {
            throw new \Exception('PairAsyncRequest validation failed: ' . json_encode($request->getErrors()));
        }

        $response = $this->client
            ->post('/api/pair/async/request', $request->toApiArray())
            ->send();

        if ($response->isOk) {
            $baseResponse = new BaseResponse();
            if ($baseResponse->load($response->data, '')) {
                return $baseResponse->toResponse(PairAsyncRequestBody::class);
            }
        }

        throw new \yii\web\HttpException($response->statusCode, Json::encode($response->data));
    }
        /**
     * Confirm Async Pair Request
     *
     * @param PairAsyncConfirmRequest $request
     * @return PairAsyncConfirmBody|array
     * @throws \yii\web\HttpException
     * @throws \Exception
     */
    public function confirmAsyncPair(PairAsyncConfirmRequest $request): PairAsyncConfirmBody|array
    {
        if (!$request->validate()) {
            throw new \Exception('PairAsyncConfirmRequest validation failed: ' . json_encode($request->getErrors()));
        }

        $response = $this->client
            ->put('/api/pair/async/confirm', $request->toApiArray())
            ->send();

        if ($response->isOk) {
            $baseResponse = new BaseResponse();
            if ($baseResponse->load($response->data, '')) {
                return $baseResponse->toResponse(PairAsyncConfirmBody::class);
            }
        }

    
        

        throw new \yii\web\HttpException($response->statusCode, Json::encode($response->data));
    }
      /**
     * Cancel Async Pair Request
     *
     * @param PairAsyncRequestDelete $request
     * @return PairAsyncRequestDeleteBody|array
     * @throws \yii\web\HttpException
     * @throws \Exception
     */
    public function cancelAsyncRequest(PairAsyncRequestDelete $request): PairAsyncRequestDeleteBody|array
    {
        if (!$request->validate()) {
            throw new \Exception('PairAsyncRequestDelete validation failed: ' . json_encode($request->getErrors()));
        }

        $response = $this->client
            ->delete('/api/pair/async/request/delete', $request->toApiArray())
            ->send();

        if ($response->isOk) {
            $baseResponse = new BaseResponse();
            if ($baseResponse->load($response->data, '')) {
                return $baseResponse->toResponse(PairAsyncRequestDeleteBody::class);
            }
        }

        throw new \yii\web\HttpException($response->statusCode, Json::encode($response->data));
    }
     /**
     * Request Sync Pair
     *
     * @param PairSyncRequest $request
     * @return PairSyncRequestBody|array
     * @throws \yii\web\HttpException
     * @throws \Exception
     */
    public function requestSyncPair(PairSyncRequest $request): PairSyncRequestBody|array
    {
        if (!$request->validate()) {
            throw new \Exception('PairSyncRequest validation failed: ' . json_encode($request->getErrors()));
        }

        $response = $this->client
            ->post('/api/pair/sync/request', $request->toApiArray())
            ->send();

        if ($response->isOk) {
            $baseResponse = new BaseResponse();
            if ($baseResponse->load($response->data, '')) {
                return $baseResponse->toResponse(PairSyncRequestBody::class);
            }
        }

        throw new \yii\web\HttpException($response->statusCode, Json::encode($response->data));
    }
     /**
     * Unpair Async Pair
     *
     * @param PairAsyncUnpairRequest $request
     * @return PairAsyncUnpairBody|array
     * @throws \yii\web\HttpException
     * @throws \Exception
     */
    public function unpairAsync(PairAsyncUnpairRequest $request): PairAsyncUnpairBody|array
    {
        if (!$request->validate()) {
            throw new \Exception('PairAsyncUnpairRequest validation failed: ' . json_encode($request->getErrors()));
        }

        $response = $this->client
            ->delete('/api/pair/async/unpair', $request->toApiArray())
            ->send();

        if ($response->isOk) {
            $baseResponse = new BaseResponse();
            if ($baseResponse->load($response->data, '')) {
                return $baseResponse->toResponse(PairAsyncUnpairBody::class);
            }
        }

        throw new \yii\web\HttpException($response->statusCode, Json::encode($response->data));
    }
    /**
     * Cancel Sync Pair Request
     *
     * @param PairSyncRequestDelete $request
     * @return PairSyncRequestDeleteBody|array
     * @throws \yii\web\HttpException
     * @throws \Exception
     */
    public function cancelSyncPairRequest(PairSyncRequestDelete $request): PairSyncRequestDeleteBody|array
    {
        if (!$request->validate()) {
            throw new \Exception('PairSyncRequestDelete validation failed: ' . json_encode($request->getErrors()));
        }

        $response = $this->client
            ->delete('/api/pair/sync/request/delete', $request->toApiArray())
            ->send();

        if ($response->isOk) {
            $baseResponse = new BaseResponse();
            if ($baseResponse->load($response->data, '')) {
                return $baseResponse->toResponse(PairSyncRequestDeleteBody::class);
            }
        }

        throw new \yii\web\HttpException($response->statusCode, Json::encode($response->data));
    }
}