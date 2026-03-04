<?php

namespace mskayali\paywall\services;

use mskayali\paywall\models\BalanceRequest;
use mskayali\paywall\models\BaseResponse;
use mskayali\paywall\models\MainBalanceRequest;
use mskayali\paywall\models\PayoutAccountRequest;
use mskayali\paywall\models\PayoutAccountResponse;
use mskayali\paywall\models\PayoutIbanRequest;
use mskayali\paywall\models\PayoutIbanResponse;
use mskayali\paywall\models\PayoutMemberRequest;
use mskayali\paywall\models\PayoutMemberResponse;
use mskayali\paywall\models\PayoutQueryRequest;
use mskayali\paywall\models\PayoutQueryResponse;
use mskayali\paywall\models\PayoutVerifyAccountRequest;
use mskayali\paywall\models\PayoutVerifyAccountResponse;
use yii\base\Component;
use yii\base\InvalidConfigException;
use yii\helpers\Json;



class PayOutService extends Component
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
     * 💰 Bakiye Kontrol Servisi
     * @param BalanceRequest $request
     * @return BaseResponse
     * @throws HttpException
     */
    public function getBalance(BalanceRequest $request): BaseResponse
    {
        if (!$request->validate()) {
            throw new \InvalidArgumentException("BalanceRequest validation failed: " . json_encode($request->getErrors()));
        }

        $response = $this->client
            ->get('api/paywall/payout/balance', $request->toApiArray())
            ->send();

        if ($response->isOk) {
            return new BaseResponse($response->data);
        }

        throw new \yii\web\HttpException($response->statusCode, json_encode($response->data));
    }
    /**
     * 💰 Ana Hesap Bakiye Kontrol Servisi
     * @param MainBalanceRequest $request
     * @return BaseResponse
     * @throws HttpException
     */
    public function getMainBalance(MainBalanceRequest $request): BaseResponse
    {
        if (!$request->validate()) {
            throw new \InvalidArgumentException("MainBalanceRequest validation failed: " . json_encode($request->getErrors()));
        }

        $response = $this->client
            ->get('api/paywall/payout/balance/main', $request->toApiArray())
            ->send();

        if ($response->isOk) {
            return new BaseResponse($response->data);
        }

        throw new \yii\web\HttpException($response->statusCode, json_encode($response->data));
    }

    /**
     * 💸 IBAN’a Payout Gönderim Servisi
     * @param PayoutIbanRequest $request
     * @return PayoutIbanResponse
     * @throws HttpException
     */
    public function sendToIban(PayoutIbanRequest $request): PayoutIbanResponse
    {
        if (!$request->validate()) {
            throw new \InvalidArgumentException("PayoutIbanRequest validation failed: " . json_encode($request->getErrors()));
        }

        $response = $this->client
            ->post('api/paywall/payout/send/iban', $request->toApiArray())
            ->send();

        if ($response->isOk) {
            return PayoutIbanResponse::fromApi($response->data);
        }

        throw new \yii\web\HttpException($response->statusCode, json_encode($response->data));
    }
    /**
     * 💸 Kayıtlı Üye IBAN’a Payout Gönderim Servisi
     * @param PayoutMemberRequest $request
     * @return PayoutMemberResponse
     * @throws HttpException
     */
    public function sendToMember(PayoutMemberRequest $request): PayoutMemberResponse
    {
        if (!$request->validate()) {
            throw new \InvalidArgumentException("PayoutMemberRequest validation failed: " . json_encode($request->getErrors()));
        }

        $response = $this->client
            ->post('api/paywall/payout/send/member', $request->toApiArray())
            ->send();

        if ($response->isOk) {
            return PayoutMemberResponse::fromApi($response->data);
        }

        throw new \yii\web\HttpException($response->statusCode, json_encode($response->data));
    }

    /**
     * 💸 Payout – Hesap’a Gönderim Servisi
     * @param PayoutAccountRequest $request
     * @return PayoutAccountResponse
     * @throws HttpException
     */
    public function sendToAccount(PayoutAccountRequest $request): PayoutAccountResponse
    {
        if (!$request->validate()) {
            throw new \InvalidArgumentException("PayoutAccountRequest validation failed: " . json_encode($request->getErrors()));
        }

        $response = $this->client
            ->post('api/paywall/payout/send/account', $request->toApiArray())
            ->send();

        if ($response->isOk) {
            return PayoutAccountResponse::fromApi($response->data);
        }

        throw new \yii\web\HttpException($response->statusCode, json_encode($response->data));
    }

    /**
     * 🔍 Payout Transaction Inquiry Service
     * @param PayoutQueryRequest $request
     * @return PayoutQueryResponse
     * @throws HttpException
     */
    public function queryPayout(PayoutQueryRequest $request): PayoutQueryResponse
    {
        if (!$request->validate()) {
            throw new \InvalidArgumentException("PayoutQueryRequest validation failed: " . json_encode($request->getErrors()));
        }

        $response = $this->client
            ->get('api/paywall/payout/query', $request->toApiArray())
            ->send();

        if ($response->isOk) {
            return PayoutQueryResponse::fromApi($response->data);
        }

        throw new \yii\web\HttpException($response->statusCode, json_encode($response->data));
    }


    /**
     * ✅ Payout - Hesap Sorgulama Servisi
     * @param PayoutVerifyAccountRequest $request
     * @return PayoutVerifyAccountResponse
     * @throws HttpException
     */
    public function verifyAccount(PayoutVerifyAccountRequest $request): PayoutVerifyAccountResponse
    {
        if (!$request->validate()) {
            throw new \InvalidArgumentException("PayoutVerifyAccountRequest validation failed: " . json_encode($request->getErrors()));
        }

        $response = $this->client
            ->get('api/paywall/payout/verify/account/identity', $request->toApiArray())
            ->send();

        if ($response->isOk) {
            return PayoutVerifyAccountResponse::fromApi($response->data);
        }

        throw new \yii\web\HttpException($response->statusCode, json_encode($response->data));
    }
}