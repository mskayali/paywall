<?php

namespace mskayali\paywall\services;

use mskayali\paywall\models\BaseResponse;
use mskayali\paywall\models\CheckoutGenerateBody;
use mskayali\paywall\models\CheckoutGenerateRequest;
use mskayali\paywall\models\CheckoutInquiryBody;
use mskayali\paywall\models\CheckoutInquiryRequest;
use yii\base\Component;
use yii\base\InvalidConfigException;
use yii\helpers\Json;



class CheckOutService extends Component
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
     * Create a checkout payment page (Create Checkout Payment Page)
     *
     * @param CheckoutGenerateRequest $request
     * @param string $apiclientpublic
     * @return CheckoutGenerateBody|array
     * @throws \Exception
     */
    public function createCheckoutPage(CheckoutGenerateRequest $request)
    {
        if (!$request->validate()) {
            throw new \Exception('Validation failed: ' . json_encode($request->errors));
        }

        $response = $this->client->post('api/paywall/checkout/generate', $request->toApiArray())->send();

        if ($response->isOk) {
            $baseResponse = new BaseResponse();
            $baseResponse->load($response->data, '');
            return $baseResponse->toResponse(CheckoutGenerateBody::class);
        }

        throw new \yii\web\HttpException($response->statusCode, json_encode($response->data));
    }

    /**
     * Inquiry checkout payment page (Inquiry Checkout Payment Page)
     *
     * @param CheckoutInquiryRequest $request
     * @param string $apiclientpublic
     * @return CheckoutInquiryBody|array
     * @throws \Exception
     */
    public function inquiryCheckoutPage(CheckoutInquiryRequest $request)
    {
        if (!$request->validate()) {
            throw new \Exception('Validation failed: ' . json_encode($request->errors));
        }

        // GET request with query params
        $response = $this->client
            ->get('api/paywall/checkout/inquiry', $request->toApiArray())
            ->send();

        if ($response->isOk) {
            $baseResponse = new BaseResponse();
            $baseResponse->load($response->data, '');
            return $baseResponse->toResponse(CheckoutInquiryBody::class);
        }

        throw new \yii\web\HttpException($response->statusCode, json_encode($response->data));
    }
}