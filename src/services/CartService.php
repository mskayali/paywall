<?php

namespace mskayali\paywall\services;

use mskayali\paywall\models\BaseResponse;
use mskayali\paywall\models\CardDeleteBody;
use mskayali\paywall\models\CardDeleteRequest;
use mskayali\paywall\models\CardListBody;
use mskayali\paywall\models\CardListRequest;
use mskayali\paywall\models\CardSaveBody;
use mskayali\paywall\models\CardSaveRequest;
use mskayali\paywall\models\CardUpdateBody;
use mskayali\paywall\models\CardUpdateRequest;
use mskayali\paywall\models\InsuranceCardDeleteBody;
use mskayali\paywall\models\InsuranceCardDeleteRequest;
use mskayali\paywall\models\InsuranceCardListBody;
use mskayali\paywall\models\InsuranceCardListRequest;
use mskayali\paywall\models\InsuranceCardSaveBody;
use mskayali\paywall\models\InsuranceCardSaveRequest;
use yii\base\Component;
use yii\base\InvalidConfigException;
use yii\helpers\Json;



class CartService extends Component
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
                $this->client->baseUrl = 'https://payment-api.paywall.com.tr';
            }
        }
    }
    /**
     * Save a new card (Yeni Kart Sakla)
     *
     * @param CardSaveRequest $request
     * @return CardSaveBody|array
     * @throws \Exception
     */
    public function saveCard(CardSaveRequest $request)
    {
        if (!$request->validate()) {
            throw new \Exception('Validation failed: ' . json_encode($request->errors));
        }

        $response = $this->client
            ->post('paywall/card', $request->toApiArray())
            ->send();

        if ($response->isOk) {
            $baseResponse = new BaseResponse();
            $baseResponse->load($response->data, '');
            return $baseResponse->toResponse(CardSaveBody::class);
        }

        throw new \yii\web\HttpException($response->statusCode, json_encode($response->data));
    }

    /**
     * Get registered cards (Registered Card List)
     *
     * @param CardListRequest $request
     * @return CardListBody|array
     * @throws \Exception
     */
    public function listCards(CardListRequest $request)
    {
        if (!$request->validate()) {
            throw new \Exception('Validation failed: ' . json_encode($request->errors));
        }

        // GET request with query params
        $response = $this->client
            ->get('paywall/card', $request->toApiArray())
            ->send();

        if ($response->isOk) {
            $baseResponse = new BaseResponse();
            $baseResponse->load($response->data, '');
            return $baseResponse->toResponse(CardListBody::class);
        }

        throw new \yii\web\HttpException($response->statusCode, json_encode($response->data));
    }


    /**
     * Delete a registered card (Delete Registered Card)
     *
     * @param CardDeleteRequest $request
     * @return CardDeleteBody|array
     * @throws \Exception
     */
    public function deleteCard(CardDeleteRequest $request)
    {
        if (!$request->validate()) {
            throw new \Exception('Validation failed: ' . json_encode($request->errors));
        }

        // DELETE request with body payload
        $response = $this->client
            ->delete('paywall/card', $request->toApiArray())
            ->send();

        if ($response->isOk) {
            $baseResponse = new BaseResponse();
            $baseResponse->load($response->data, '');
            return $baseResponse->toResponse(CardDeleteBody::class);
        }

        throw new \yii\web\HttpException($response->statusCode, json_encode($response->data));
    }

    /**
     * Update a registered card (Update Registered Card)
     *
     * @param CardUpdateRequest $request
     * @return CardUpdateBody|array
     * @throws \Exception
     */
    public function updateCard(CardUpdateRequest $request)
    {
        if (!$request->validate()) {
            throw new \Exception('Validation failed: ' . json_encode($request->errors));
        }

        $response = $this->client
            ->put('paywall/card', $request->toApiArray())
            ->send();

        if ($response->isOk) {
            $baseResponse = new BaseResponse();
            $baseResponse->load($response->data, '');
            return $baseResponse->toResponse(CardUpdateBody::class);
        }

        throw new \yii\web\HttpException($response->statusCode, json_encode($response->data));
    }

    /**
     * Save insurance card (Yeni Kart Sakla - Insurance)
     *
     * @param InsuranceCardSaveRequest $request
     * @return InsuranceCardSaveBody|array
     * @throws \Exception
     */
    public function saveInsuranceCard(InsuranceCardSaveRequest $request)
    {
        if (!$request->validate()) {
            throw new \Exception('Validation failed: ' . json_encode($request->errors));
        }

        $response = $this->client
            ->post('paywall/card/insurance', $request->toApiArray())
            ->send();

        if ($response->isOk) {
            $baseResponse = new BaseResponse();
            $baseResponse->load($response->data, '');
            return $baseResponse->toResponse(InsuranceCardSaveBody::class);
        }

        throw new \yii\web\HttpException($response->statusCode, json_encode($response->data));
    }

    /**
     * Get insurance registered cards (Registered Insurance Cards List)
     *
     * @param InsuranceCardListRequest $request
     * @return InsuranceCardListBody|array
     * @throws \Exception
     */
    public function listInsuranceCards(InsuranceCardListRequest $request)
    {
        if (!$request->validate()) {
            throw new \Exception('Validation failed: ' . json_encode($request->errors));
        }

        $response = $this->client
            ->get('paywall/card/insurance', $request->toApiArray())
            ->send();

        if ($response->isOk) {
            $baseResponse = new BaseResponse();
            $baseResponse->load($response->data, '');
            return $baseResponse->toResponse(InsuranceCardListBody::class);
        }

        throw new \yii\web\HttpException($response->statusCode, json_encode($response->data));
    }

    /**
     * Delete an insurance registered card (Delete Registered Insurance Card)
     *
     * @param InsuranceCardDeleteRequest $request
     * @return InsuranceCardDeleteBody|array
     * @throws \Exception
     */
    public function deleteInsuranceCard(InsuranceCardDeleteRequest $request)
    {
        if (!$request->validate()) {
            throw new \Exception('Validation failed: ' . json_encode($request->errors));
        }

        $response = $this->client
            ->delete('paywall/card/insurance', $request->toApiArray())
            ->send();

        if ($response->isOk) {
            $baseResponse = new BaseResponse();
            $baseResponse->load($response->data, '');
            return $baseResponse->toResponse(InsuranceCardDeleteBody::class);
        }

        throw new \yii\web\HttpException($response->statusCode, json_encode($response->data));
    }
}