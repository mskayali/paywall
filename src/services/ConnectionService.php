<?php

namespace mskayali\paywall\services;

use mskayali\paywall\models\ConnectionCreateBody;
use mskayali\paywall\models\ConnectionCreateRequest;
use mskayali\paywall\models\ConnectionDeleteBody;
use mskayali\paywall\models\ConnectionDeleteRequest;
use mskayali\paywall\models\ConnectionDetailBody;
use mskayali\paywall\models\ConnectionDisconnectBody;
use mskayali\paywall\models\ConnectionDisconnectRequest;
use mskayali\paywall\models\ConnectionReconnectBody;
use mskayali\paywall\models\ConnectionReconnectRequest;
use mskayali\paywall\models\ConnectionUpdateBody;
use mskayali\paywall\models\ConnectionUpdateRequest;
use yii\base\Component;
use yii\base\InvalidConfigException;
use yii\helpers\Json;
use mskayali\paywall\models\BaseResponse;
use mskayali\paywall\models\ConnectionListRequest;
use mskayali\paywall\models\ConnectionListBody;

class ConnectionService extends Component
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
                $this->client->baseUrl = 'https://test-physicalpos-api.itspaywall.com';
            } else {
                $this->client->baseUrl = 'https://payment-api.paywall.com.tr';
            }
        }
    }

    /**
     * Get Connection List
     *
     * @param ConnectionListRequest $request
     * @param string $apikeyprivate
     * @param string $apiclientprivate
     * @return ConnectionListBody|array
     * @throws \yii\web\HttpException
     * @throws \Exception
     */
    public function getConnectionList(
        ConnectionListRequest $request,
        string $apikeyprivate,
        string $apiclientprivate
    ): ConnectionListBody|array {
        if (!$request->validate()) {
            throw new \Exception('ConnectionListRequest validation failed: ' . json_encode($request->getErrors()));
        }

        $response = $this->client
            ->post('/api/connection/list', $request->toApiArray())
            ->send();

        if ($response->isOk) {
            $baseResponse = new BaseResponse();
            if ($baseResponse->load($response->data, '')) {
                return $baseResponse->toResponse(ConnectionListBody::class);
            }
        }

        throw new \yii\web\HttpException($response->statusCode, Json::encode($response->data));
    }
    /**
     * Get Connection Detail
     *
     * @param string $connectionId
     * @param string $apikeyprivate
     * @param string $apiclientprivate
     * @return ConnectionDetailBody|array
     * @throws \yii\web\HttpException
     * @throws \Exception
     */
    public function getConnectionDetail(
        string $connectionId,
        string $apikeyprivate,
        string $apiclientprivate
    ): ConnectionDetailBody|array {
        $response = $this->client
            ->get("/api/connection/{$connectionId}/detail")
            ->send();

        if ($response->isOk) {
            $baseResponse = new BaseResponse();
            if ($baseResponse->load($response->data, '')) {
                return $baseResponse->toResponse(ConnectionDetailBody::class);
            }
        }

        throw new \yii\web\HttpException($response->statusCode, Json::encode($response->data));
    }

    /**
     * Create Connection
     *
     * @param ConnectionCreateRequest $request
     * @param string $apikeyprivate
     * @param string $apiclientprivate
     * @return ConnectionCreateBody|array
     * @throws \yii\web\HttpException
     * @throws \Exception
     */
    public function createConnection(
        ConnectionCreateRequest $request,
        string $apikeyprivate,
        string $apiclientprivate
    ): ConnectionCreateBody|array {
        if (!$request->validate()) {
            throw new \Exception('ConnectionCreateRequest validation failed: ' . json_encode($request->getErrors()));
        }

        $response = $this->client
            ->post('/api/connection', $request->toApiArray())
            ->send();

        if ($response->isOk) {
            $baseResponse = new BaseResponse();
            if ($baseResponse->load($response->data, '')) {
                return $baseResponse->toResponse(ConnectionCreateBody::class);
            }
        }

        throw new \yii\web\HttpException($response->statusCode, Json::encode($response->data));
    }

    /**
     * Update Connection
     *
     * @param ConnectionUpdateRequest $request
     * @return ConnectionUpdateBody|array
     * @throws \yii\web\HttpException
     * @throws \Exception
     */
    public function updateConnection(ConnectionUpdateRequest $request): ConnectionUpdateBody|array
    {
        if (!$request->validate()) {
            throw new \Exception('ConnectionUpdateRequest validation failed: ' . json_encode($request->getErrors()));
        }

        $response = $this->client
            ->put('/api/connection', $request->toApiArray())
            ->send();

        if ($response->isOk) {
            $baseResponse = new BaseResponse();
            if ($baseResponse->load($response->data, '')) {
                return $baseResponse->toResponse(ConnectionUpdateBody::class);
            }
        }

        throw new \yii\web\HttpException($response->statusCode, Json::encode($response->data));
    }
    /**
     * Delete Connection
     *
     * @param ConnectionDeleteRequest $request
     * @return ConnectionDeleteBody|array
     * @throws \yii\web\HttpException
     * @throws \Exception
     */
    public function deleteConnection(ConnectionDeleteRequest $request): ConnectionDeleteBody|array
    {
        if (!$request->validate()) {
            throw new \Exception('ConnectionDeleteRequest validation failed: ' . json_encode($request->getErrors()));
        }

        $response = $this->client
            ->delete('/api/connection', $request->toApiArray())
            ->send();

        if ($response->isOk) {
            $baseResponse = new BaseResponse();
            if ($baseResponse->load($response->data, '')) {
                return $baseResponse->toResponse(ConnectionDeleteBody::class);
            }
        }

        throw new \yii\web\HttpException($response->statusCode, Json::encode($response->data));
    }
    /**
     * Disconnect Connection
     *
     * @param ConnectionDisconnectRequest $request
     * @return ConnectionDisconnectBody|array
     * @throws \yii\web\HttpException
     * @throws \Exception
     */
    public function disconnectConnection(ConnectionDisconnectRequest $request): ConnectionDisconnectBody|array
    {
        if (!$request->validate()) {
            throw new \Exception('ConnectionDisconnectRequest validation failed: ' . json_encode($request->getErrors()));
        }

        $response = $this->client
            ->put('/api/connection/disconnect', $request->toApiArray())
            ->send();

        if ($response->isOk) {
            $baseResponse = new BaseResponse();
            if ($baseResponse->load($response->data, '')) {
                return $baseResponse->toResponse(ConnectionDisconnectBody::class);
            }
        }

        throw new \yii\web\HttpException($response->statusCode, Json::encode($response->data));
    }
    /**
     * Reconnect Connection
     *
     * @param ConnectionReconnectRequest $request
     * @return ConnectionReconnectBody|array
     * @throws \yii\web\HttpException
     * @throws \Exception
     */
    public function reconnectConnection(ConnectionReconnectRequest $request): ConnectionReconnectBody|array
    {
        if (!$request->validate()) {
            throw new \Exception('ConnectionReconnectRequest validation failed: ' . json_encode($request->getErrors()));
        }

        $response = $this->client
            ->put('/api/connection/reconnect', $request->toApiArray())
            ->send();

        if ($response->isOk) {
            $baseResponse = new BaseResponse();
            if ($baseResponse->load($response->data, '')) {
                return $baseResponse->toResponse(ConnectionReconnectBody::class);
            }
        }

        throw new \yii\web\HttpException($response->statusCode, Json::encode($response->data));
    }
}
