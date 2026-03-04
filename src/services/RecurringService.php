<?php

namespace mskayali\paywall\services;

use mskayali\paywall\models\RecurringCardAddRequest;
use mskayali\paywall\models\RecurringCardAddResponse;
use mskayali\paywall\models\RecurringCardDeleteRequest;
use mskayali\paywall\models\RecurringCardDeleteResponse;
use mskayali\paywall\models\RecurringCardQueryRequest;
use mskayali\paywall\models\RecurringCardQueryResponse;
use mskayali\paywall\models\RecurringCreateRequest;
use mskayali\paywall\models\RecurringCreateResponse;
use mskayali\paywall\models\RecurringCustomerSearchRequest;
use mskayali\paywall\models\RecurringCustomerSearchResponse;
use mskayali\paywall\models\RecurringDeleteRequest;
use mskayali\paywall\models\RecurringDeleteResponse;
use mskayali\paywall\models\RecurringItemPoolListRequest;
use mskayali\paywall\models\RecurringItemPoolListResponse;
use mskayali\paywall\models\RecurringItemPoolSearchRequest;
use mskayali\paywall\models\RecurringItemPoolSearchResponse;
use mskayali\paywall\models\RecurringPaymentQueryRequest;
use mskayali\paywall\models\RecurringPaymentQueryResponse;
use mskayali\paywall\models\RecurringQueryRequest;
use mskayali\paywall\models\RecurringQueryResponse;
use mskayali\paywall\models\RecurringResubscribeRequest;
use mskayali\paywall\models\RecurringResubscribeResponse;
use mskayali\paywall\models\RecurringUnsubscribeRequest;
use mskayali\paywall\models\RecurringUnsubscribeResponse;
use mskayali\paywall\models\RecurringUpdateRequest;
use mskayali\paywall\models\RecurringUpdateResponse;
use yii\base\Component;
use yii\base\InvalidConfigException;
use yii\helpers\Json;



class RecurringService extends Component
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
     * ✅ Create Recurring Payment
     */
    public function createRecurring(RecurringCreateRequest $request): RecurringCreateResponse
    {
        if (!$request->validate()) {
            throw new \InvalidArgumentException("RecurringCreateRequest validation failed: " . json_encode($request->getErrors()));
        }

        $response = $this->client
            ->post('api/paywall/recurring', $request->toApiArray())
            ->send();

        if ($response->isOk) {
            return RecurringCreateResponse::fromApi($response->data);
        }

        throw new \yii\web\HttpException($response->statusCode, json_encode($response->data));
    }

    /**
     * ✅ Update Recurring Payment
     */
    public function updateRecurring(RecurringUpdateRequest $request): RecurringUpdateResponse
    {
        if (!$request->validate()) {
            throw new \InvalidArgumentException("RecurringUpdateRequest validation failed: " . json_encode($request->getErrors()));
        }

        $response = $this->client
            ->put('api/paywall/recurring', $request->toApiArray())
            ->send();

        if ($response->isOk) {
            return RecurringUpdateResponse::fromApi($response->data);
        }

        throw new \yii\web\HttpException($response->statusCode, json_encode($response->data));
    }


    /**
     * 🔍 Query Recurring Payment
     */
    public function queryRecurring(RecurringQueryRequest $request): RecurringQueryResponse
    {
        if (!$request->validate()) {
            throw new \InvalidArgumentException("RecurringQueryRequest validation failed: " . json_encode($request->getErrors()));
        }

        $response = $this->client
            ->get('api/paywall/recurring/query', $request->toQuery())
            ->send();

        if ($response->isOk) {
            return RecurringQueryResponse::fromApi($response->data);
        }

        throw new \yii\web\HttpException($response->statusCode, json_encode($response->data));
    }


    /**
     * ⛔ Pause Recurring Payment
     */
    public function unsubscribeRecurring(RecurringUnsubscribeRequest $request): RecurringUnsubscribeResponse
    {
        if (!$request->validate()) {
            throw new \InvalidArgumentException("RecurringUnsubscribeRequest validation failed: " . json_encode($request->getErrors()));
        }

        $response = $this->client
            ->delete('api/paywall/recurring/unsubscribe', [], $request->toApiArray())
            ->send();

        if ($response->isOk) {
            return RecurringUnsubscribeResponse::fromApi($response->data);
        }

        throw new \yii\web\HttpException($response->statusCode, json_encode($response->data));
    }

    /**
     * ❌ Delete Recurring Payment
     */
    public function deleteRecurring(RecurringDeleteRequest $request): RecurringDeleteResponse
    {
        if (!$request->validate()) {
            throw new \InvalidArgumentException("RecurringDeleteRequest validation failed: " . json_encode($request->getErrors()));
        }

        $response = $this->client
            ->delete('api/paywall/recurring/delete', [], $request->toApiArray())
            ->send();

        if ($response->isOk) {
            return RecurringDeleteResponse::fromApi($response->data);
        }

        throw new \yii\web\HttpException($response->statusCode, json_encode($response->data));
    }

    /**
     * 🔄 Restart Recurring Payment
     */
    public function resubscribeRecurring(RecurringResubscribeRequest $request): RecurringResubscribeResponse
    {
        if (!$request->validate()) {
            throw new \InvalidArgumentException("RecurringResubscribeRequest validation failed: " . json_encode($request->getErrors()));
        }

        $response = $this->client
            ->put('api/paywall/recurring/resubscribe', [], $request->toApiArray())
            ->send();

        if ($response->isOk) {
            return RecurringResubscribeResponse::fromApi($response->data);
        }

        throw new \yii\web\HttpException($response->statusCode, json_encode($response->data));
    }

    /**
     * 🔎 Inquiry Recurring Payment
     */
    public function queryRecurringPayment(RecurringPaymentQueryRequest $request): RecurringPaymentQueryResponse
    {
        if (!$request->validate()) {
            throw new \InvalidArgumentException("RecurringPaymentQueryRequest validation failed: " . json_encode($request->getErrors()));
        }

        $response = $this->client
            ->get('api/paywall/recurring/query/payment', $request->toApiArray())
            ->send();

        if ($response->isOk) {
            return RecurringPaymentQueryResponse::fromApi($response->data);
        }

        throw new \yii\web\HttpException($response->statusCode, json_encode($response->data));
    }

    /**
     * 💳 Get Recurring Payment Cards
     */
    public function getRecurringCards(RecurringCardQueryRequest $request): RecurringCardQueryResponse
    {
        if (!$request->validate()) {
            throw new \InvalidArgumentException("RecurringCardQueryRequest validation failed: " . json_encode($request->getErrors()));
        }

        $response = $this->client
            ->get('api/paywall/recurring/card', $request->toApiArray())
            ->send();

        if ($response->isOk) {
            return RecurringCardQueryResponse::fromApi($response->data);
        }

        throw new \yii\web\HttpException($response->statusCode, json_encode($response->data));
    }

    /**
     * 💳 Add New Card to Recurring Payment
     */
    public function addRecurringCard(RecurringCardAddRequest $request): RecurringCardAddResponse
    {
        if (!$request->validate()) {
            throw new \InvalidArgumentException("RecurringCardAddRequest validation failed: " . json_encode($request->getErrors()));
        }

        $response = $this->client
            ->post('api/paywall/recurring/card', $request->toApiArray())
            ->send();

        if ($response->isOk) {
            return RecurringCardAddResponse::fromApi($response->data);
        }

        throw new \yii\web\HttpException($response->statusCode, json_encode($response->data));
    }

    /**
     * 🗑️ Delete Card from Recurring Payment
     */
    public function deleteRecurringCard(RecurringCardDeleteRequest $request): RecurringCardDeleteResponse
    {
        if (!$request->validate()) {
            throw new \InvalidArgumentException("RecurringCardDeleteRequest validation failed: " . json_encode($request->getErrors()));
        }

        $response = $this->client
            ->delete('api/paywall/recurring/card', $request->toApiArray())
            ->send();

        if ($response->isOk) {
            return RecurringCardDeleteResponse::fromApi($response->data);
        }

        throw new \yii\web\HttpException($response->statusCode, json_encode($response->data));
    }

    /**
     * 🔍 Search Recurring Payment Customer
     */
    public function searchRecurringCustomer(RecurringCustomerSearchRequest $request): RecurringCustomerSearchResponse
    {
        if (!$request->validate()) {
            throw new \InvalidArgumentException("RecurringCustomerSearchRequest validation failed: " . json_encode($request->getErrors()));
        }

        $response = $this->client
            ->get('api/paywall/recurring/customer/pool/search', $request->toApiArray())
            ->send();

        if ($response->isOk) {
            return RecurringCustomerSearchResponse::fromApi($response->data);
        }

        throw new \yii\web\HttpException($response->statusCode, json_encode($response->data));
    }

    /**
     * 📦 Recurring Payment Item Pool List
     */
    public function listRecurringItems(RecurringItemPoolListRequest $request): RecurringItemPoolListResponse
    {
        if (!$request->validate()) {
            throw new \InvalidArgumentException("RecurringItemPoolListRequest validation failed: " . json_encode($request->getErrors()));
        }

        $response = $this->client
            ->get('api/paywall/recurring/item/pool', $request->toApiArray())
            ->send();

        if ($response->isOk) {
            return RecurringItemPoolListResponse::fromApi($response->data);
        }

        throw new \yii\web\HttpException($response->statusCode, json_encode($response->data));
    }

    /**
     * 🔍 Search Recurring Payment Item Pool
     */
    public function searchRecurringItems(RecurringItemPoolSearchRequest $request): RecurringItemPoolSearchResponse
    {
        if (!$request->validate()) {
            throw new \InvalidArgumentException("RecurringItemPoolSearchRequest validation failed: " . json_encode($request->getErrors()));
        }

        $response = $this->client
            ->get('api/paywall/recurring/item/pool/search', $request->toApiArray())
            ->send();

        if ($response->isOk) {
            return RecurringItemPoolSearchResponse::fromApi($response->data);
        }

        throw new \yii\web\HttpException($response->statusCode, json_encode($response->data));
    }
}