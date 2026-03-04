<?php

namespace mskayali\paywall\services;

use mskayali\paywall\models\TerminalConnectivityCheckBody;
use mskayali\paywall\models\TerminalConnectivityCheckRequest;
use mskayali\paywall\models\TerminalSyncBody;
use mskayali\paywall\models\TerminalSyncRequest;
use mskayali\paywall\models\TerminalTagCreateBody;
use mskayali\paywall\models\TerminalTagCreateRequest;
use mskayali\paywall\models\TerminalTagDeleteBody;
use mskayali\paywall\models\TerminalTagDeleteRequest;
use mskayali\paywall\models\TerminalTagListBody;
use mskayali\paywall\models\TerminalTagListRequest;
use mskayali\paywall\models\TerminalTagUpdateBody;
use mskayali\paywall\models\TerminalTagUpdateRequest;
use yii\base\Component;
use yii\base\InvalidConfigException;
use yii\helpers\Json;
use mskayali\paywall\models\BaseResponse;
use mskayali\paywall\models\TerminalListRequest;
use mskayali\paywall\models\TerminalListBody;

class TerminalService extends Component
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
     * Get Terminal List
     *
     * @param TerminalListRequest $request
     * @return TerminalListBody|array
     * @throws \yii\web\HttpException
     * @throws \Exception
     */
    public function getTerminalList(TerminalListRequest $request): TerminalListBody|array
    {
        if (!$request->validate()) {
            throw new \Exception('TerminalListRequest validation failed: ' . json_encode($request->getErrors()));
        }

        $response = $this->client
            ->post('/api/terminal/list', $request->toApiArray())
            ->send();

        if ($response->isOk) {
            $baseResponse = new BaseResponse();
            if ($baseResponse->load($response->data, '')) {
                return $baseResponse->toResponse(TerminalListBody::class);
            }
        }

        throw new \yii\web\HttpException($response->statusCode, Json::encode($response->data));
    }

    /**
     * Get Terminal List by Connection
     *
     * @param string $connectionId
     * @param TerminalListRequest $request
     * @return TerminalListBody|array
     * @throws \yii\web\HttpException
     * @throws \Exception
     */
    public function getTerminalListByConnection(
        string $connectionId,
        TerminalListRequest $request
    ): TerminalListBody|array {
        if (!$request->validate()) {
            throw new \Exception('TerminalListRequest validation failed: ' . json_encode($request->getErrors()));
        }

        $response = $this->client
            ->post("/api/terminal/{$connectionId}/list", $request->toApiArray())
            ->send();

        if ($response->isOk) {
            $baseResponse = new BaseResponse();
            if ($baseResponse->load($response->data, '')) {
                return $baseResponse->toResponse(TerminalListBody::class);
            }
        }

        throw new \yii\web\HttpException($response->statusCode, Json::encode($response->data));
    }
    /**
     * Sync Terminals for a Connection
     *
     * @param TerminalSyncRequest $request
     * @return TerminalSyncBody|array
     * @throws \yii\web\HttpException
     * @throws \Exception
     */
    public function syncTerminals(TerminalSyncRequest $request): TerminalSyncBody|array
    {
        if (!$request->validate()) {
            throw new \Exception('TerminalSyncRequest validation failed: ' . json_encode($request->getErrors()));
        }

        $response = $this->client
            ->post('/api/terminal/sync', $request->toApiArray())
            ->send();

        if ($response->isOk) {
            $baseResponse = new BaseResponse();
            if ($baseResponse->load($response->data, '')) {
                return $baseResponse->toResponse(TerminalSyncBody::class);
            }
        }

        throw new \yii\web\HttpException($response->statusCode, Json::encode($response->data));
    }
    /**
     * Check Terminal Connectivity
     *
     * @param TerminalConnectivityCheckRequest $request
     * @return TerminalConnectivityCheckBody|array
     * @throws \yii\web\HttpException
     * @throws \Exception
     */
    public function checkTerminalConnectivity(TerminalConnectivityCheckRequest $request): TerminalConnectivityCheckBody|array
    {
        if (!$request->validate()) {
            throw new \Exception('TerminalConnectivityCheckRequest validation failed: ' . json_encode($request->getErrors()));
        }

        $response = $this->client
            ->post('/api/terminal/connectivity/check', $request->toApiArray())
            ->send();

        if ($response->isOk) {
            $baseResponse = new BaseResponse();
            if ($baseResponse->load($response->data, '')) {
                return $baseResponse->toResponse(TerminalConnectivityCheckBody::class);
            }
        }

        throw new \yii\web\HttpException($response->statusCode, Json::encode($response->data));
    }
        /**
     * Get Terminal Tag List
     *
     * @param TerminalTagListRequest $request
     * @return TerminalTagListBody|array
     * @throws \yii\web\HttpException
     * @throws \Exception
     */
    public function getTerminalTagList(TerminalTagListRequest $request): TerminalTagListBody|array
    {
        if (!$request->validate()) {
            throw new \Exception('TerminalTagListRequest validation failed: ' . json_encode($request->getErrors()));
        }

        $response = $this->client
            ->post('/api/terminal/tag/list', $request->toApiArray())
            ->send();

        if ($response->isOk) {
            $baseResponse = new BaseResponse();
            if ($baseResponse->load($response->data, '')) {
                return $baseResponse->toResponse(TerminalTagListBody::class);
            }
        }

        throw new \yii\web\HttpException($response->statusCode, Json::encode($response->data));
    }
    /**
     * Create Terminal Tag
     *
     * @param TerminalTagCreateRequest $request
     * @return TerminalTagCreateBody|array
     * @throws \yii\web\HttpException
     * @throws \Exception
     */
    public function createTerminalTag(TerminalTagCreateRequest $request): TerminalTagCreateBody|array
    {
        if (!$request->validate()) {
            throw new \Exception('TerminalTagCreateRequest validation failed: ' . json_encode($request->getErrors()));
        }

        $response = $this->client
            ->post('/api/terminal/tag', $request->toApiArray())
            ->send();

        if ($response->isOk) {
            $baseResponse = new BaseResponse();
            if ($baseResponse->load($response->data, '')) {
                return $baseResponse->toResponse(TerminalTagCreateBody::class);
            }
        }

        throw new \yii\web\HttpException($response->statusCode, Json::encode($response->data));
    }
    /**
     * Update Terminal Tag
     *
     * @param TerminalTagUpdateRequest $request
     * @return TerminalTagUpdateBody|array
     * @throws \yii\web\HttpException
     * @throws \Exception
     */
    public function updateTerminalTag(TerminalTagUpdateRequest $request): TerminalTagUpdateBody|array
    {
        if (!$request->validate()) {
            throw new \Exception('TerminalTagUpdateRequest validation failed: ' . json_encode($request->getErrors()));
        }

        $response = $this->client
            ->put('/api/terminal/tag', $request->toApiArray())
            ->send();

        if ($response->isOk) {
            $baseResponse = new BaseResponse();
            if ($baseResponse->load($response->data, '')) {
                return $baseResponse->toResponse(TerminalTagUpdateBody::class);
            }
        }

        throw new \yii\web\HttpException($response->statusCode, Json::encode($response->data));
    }
    /**
     * Delete Terminal Tag
     *
     * @param TerminalTagDeleteRequest $request
     * @return TerminalTagDeleteBody|array
     * @throws \yii\web\HttpException
     * @throws \Exception
     */
    public function deleteTerminalTag(TerminalTagDeleteRequest $request): TerminalTagDeleteBody|array
    {
        if (!$request->validate()) {
            throw new \Exception('TerminalTagDeleteRequest validation failed: ' . json_encode($request->getErrors()));
        }

        $response = $this->client
            ->delete('/api/terminal/tag', $request->toApiArray())
            ->send();

        if ($response->isOk) {
            $baseResponse = new BaseResponse();
            if ($baseResponse->load($response->data, '')) {
                return $baseResponse->toResponse(TerminalTagDeleteBody::class);
            }
        }

        throw new \yii\web\HttpException($response->statusCode, Json::encode($response->data));
    }

}
