<?php

namespace mskayali\paywall\services;

use mskayali\paywall\models\CampaignInquiryRequest;
use mskayali\paywall\models\CampaignInquiryResponse;
use mskayali\paywall\models\EndOfDayRequest;
use mskayali\paywall\models\EndOfDayResponse;
use mskayali\paywall\models\PaymentTransactionListRequest;
use mskayali\paywall\models\PaymentTransactionListResponse;
use mskayali\paywall\models\ReconciliationInquiryRequest;
use mskayali\paywall\models\ReconciliationInquiryResponse;
use mskayali\paywall\models\ReconciliationListRequest;
use mskayali\paywall\models\ReconciliationListResponse;
use mskayali\paywall\models\ReconciliationRequest;
use mskayali\paywall\models\ReconciliationResponse;
use yii\base\Component;
use yii\base\InvalidConfigException;
use yii\helpers\Json;



class VPosService extends Component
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
     * 📋 Payment List
     * @param PaymentTransactionListRequest $request
     * @return PaymentTransactionListResponse
     * @throws \Exception
     */
    public function getPaymentTransactions(PaymentTransactionListRequest $request): PaymentTransactionListResponse {
        if (!$request->validate()) {
            throw new \InvalidArgumentException("PaymentTransactionListRequest validation failed: " . json_encode($request->getErrors()));
        }

        $response = $this->client
            ->get('api/paywall/private/vpos/transaction/list', $request->toQuery())
            ->send();

        if ($response->isOk) {
            return PaymentTransactionListResponse::fromApi($response->data);
        }

        throw new \yii\web\HttpException($response->statusCode, json_encode($response->data));
    }


    /**
     * ✅ Mutabakat Yap
     * @param ReconciliationRequest $request
     * @return ReconciliationResponse
     * @throws HttpException
     */
    public function reconcile(ReconciliationRequest $request): ReconciliationResponse
    {
        if (!$request->validate()) {
            throw new \InvalidArgumentException("ReconciliationRequest validation failed: " . json_encode($request->getErrors()));
        }

        $response = $this->client
            ->post('api/paywall/private/vpos/reconciliation/reconcile', $request->toApiArray())
            ->send();

        if ($response->isOk) {
            return ReconciliationResponse::fromApi($response->data);
        }

        throw new \yii\web\HttpException($response->statusCode, json_encode($response->data));
    }


    /**
     * ✅ Mutabakat Getir
     */
    public function getReconciliation(ReconciliationInquiryRequest $request): ReconciliationInquiryResponse
    {
        if (!$request->validate()) {
            throw new \InvalidArgumentException("ReconciliationInquiryRequest validation failed: " . json_encode($request->getErrors()));
        }

        $response = $this->client
            ->get('api/paywall/private/vpos/reconciliation', $request->toQueryParams())
            ->send();

        if ($response->isOk) {
            return ReconciliationInquiryResponse::fromApi($response->data);
        }

        throw new \yii\web\HttpException($response->statusCode, json_encode($response->data));
    }

    /**
     * ✅ Get End of Day Data
     */
    public function getEndOfDay(EndOfDayRequest $request): EndOfDayResponse
    {
        if (!$request->validate()) {
            throw new \InvalidArgumentException("EndOfDayRequest validation failed: " . json_encode($request->getErrors()));
        }

        $response = $this->client
            ->get('api/paywall/private/vpos/reconciliation/endofday', $request->toQueryParams())
            ->send();

        if ($response->isOk) {
            return EndOfDayResponse::fromApi($response->data);
        }

        throw new \yii\web\HttpException($response->statusCode, json_encode($response->data));
    }

    /**
     * ✅ Mutabakat Listesi Getir
     */
    public function getReconciliationList(ReconciliationListRequest $request): ReconciliationListResponse
    {
        if (!$request->validate()) {
            throw new \InvalidArgumentException("ReconciliationListRequest validation failed: " . json_encode($request->getErrors()));
        }

        $response = $this->client
            ->get('api/paywall/private/vpos/reconciliation/list', $request->toQueryParams())
            ->send();

        if ($response->isOk) {
            return ReconciliationListResponse::fromApi($response->data);
        }

        throw new \yii\web\HttpException($response->statusCode, json_encode($response->data));
    }

    /**
     * 📋 Kampanya Sorgulama
     * @param CampaignInquiryRequest $request
     * @return CampaignInquiryResponse
     * @throws HttpException
     */
    public function inquiry(CampaignInquiryRequest $request): CampaignInquiryResponse
    {
        if (!$request->validate()) {
            throw new \InvalidArgumentException("CampaignInquiryRequest validation failed: " . json_encode($request->getErrors()));
        }

        $response = $this->client
            ->post('api/paywall/campaign/vpos/inquiry', $request->toApiArray())
            ->send();

        if ($response->isOk) {
            return CampaignInquiryResponse::fromApi($response->data);
        }

        throw new \yii\web\HttpException($response->statusCode, json_encode($response->data));
    }
}