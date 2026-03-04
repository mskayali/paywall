<?php

namespace mskayali\paywall\services;

use mskayali\paywall\models\BatchCancelResponse;
use mskayali\paywall\models\BatchRefundResponse;
use mskayali\paywall\models\BulkCancelResponse;
use mskayali\paywall\models\BulkPaymentCallbackRetryRequest;
use mskayali\paywall\models\BulkPaymentCallbackRetryResponse;
use mskayali\paywall\models\BulkPaymentQueryResponse;
use mskayali\paywall\models\BulkPaymentRetryRequest;
use mskayali\paywall\models\BulkPaymentRetryResponse;
use mskayali\paywall\models\BulkPaymentSummaryResponse;
use mskayali\paywall\models\BulkRefundResponse;
use mskayali\paywall\models\FileBulkResponse;
use mskayali\paywall\models\StormRequest;
use mskayali\paywall\models\TsunamiResponse;
use yii\base\Component;
use yii\base\InvalidConfigException;
use yii\helpers\Json;



class BulkServices extends Component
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
     * Storm 🍃 Start Bulk Payment
     * @param StormRequest $request
     * @param string $apiclientpublic
     * @return array
     * @throws \Exception
     */
    public function startStormPayment(
        StormRequest $request
    ) {
        if (!$request->validate()) {
            throw new \Exception(json_encode($request->getErrors()));
        }

        $response = $this->client->post('api/paywall/payment/bulk/startdirect', $request->toApiArray())
            ->send();

        if ($response->isOk) {
            return $response->data;
        }

        throw new \yii\web\HttpException($response->statusCode, json_encode($response->data));
    }
    /**
     * 🌊 Tsunami - Start Large Bulk Payment
     * @param StormRequest $request  (StormRequest model is also used for Tsunami)
     * @param string $apiclientpublic
     * @return TsunamiResponse
     * @throws \Exception
     */
    public function startTsunamiPayment(
        StormRequest $request
    ): TsunamiResponse {
        if (!$request->validate()) {
            throw new \Exception(json_encode($request->getErrors()));
        }

        $response = $this->client->post('api/paywall/payment/bulk/big/startdirect', $request->toApiArray())
            ->send();

        if ($response->isOk) {
            return TsunamiResponse::fromApi($response->data);
        }

        throw new \yii\web\HttpException($response->statusCode, json_encode($response->data));
    }
    /**
     * @param string $filePath  File path to upload
     * @param array $formParams Ekstra form-data parametreleri (FileFormat, FilePattern, CurrencyId, vs.)
     * @param string $apiclientpublic
     * @return FileBulkResponse
     * @throws \Exception
     */
    public function startFileBulkPayment(
        string $filePath,
        array $formParams
    ): FileBulkResponse {
        if (!file_exists($filePath)) {
            throw new \Exception("File not found: " . $filePath);
        }

        $multipart = [];
        foreach ($formParams as $key => $value) {
            $multipart[] = ['name' => $key, 'contents' => $value];
        }
        $multipart[] = ['name' => 'File', 'contents' => fopen($filePath, 'r')];

        $response = $this->client->post('api/paywall/payment/bulk/file/startdirect')
            ->addMultipartBody($multipart)
            ->send();

        if ($response->isOk) {
            return FileBulkResponse::fromApi($response->data);
        }

        throw new \yii\web\HttpException($response->statusCode, json_encode($response->data));
    }
    /**
     * 🛑 Bulk Cancel Service
     * @param string $date  Date of the bulk payment to cancel (Y-m-d)
     * @param string $merchantUniqueCode  MerchantUniqueCode given during bulk payment
     * @param string $apiclientpublic
     * @return BulkCancelResponse
     * @throws \Exception
     */
    public function cancelBulkPayment(
        string $date,
        string $merchantUniqueCode
    ): BulkCancelResponse {
        $payload = [
            'Date' => $date,
            'MerchantUniqueCode' => $merchantUniqueCode,
        ];

        $response = $this->client->post('api/paywall/payment/bulk/payment/cancel')
            ->setBody($payload)
            ->send();

        if ($response->isOk) {
            return BulkCancelResponse::fromApi($response->data);
        }

        throw new \yii\web\HttpException($response->statusCode, json_encode($response->data));
    }
    /**
     * 🛑 Cancel (List) Service
     * @param array $payments  Payments to cancel (with MerchantUniqueCode and Date fields)
     * @param string $callbackUrl  Callback adresiniz
     * @param string $apiclientpublic
     * @return BatchCancelResponse
     * @throws \Exception
     */
    public function cancelBatchPayments(
        array $payments,
        string $callbackUrl
    ): BatchCancelResponse {
        $payload = [
            'Payments' => $payments,
            'CallbackUrl' => $callbackUrl,
        ];

        $response = $this->client->post('api/paywall/payment/bulk/batch/cancel')
            ->setBody($payload)
            ->send();

        if ($response->isOk) {
            return BatchCancelResponse::fromApi($response->data);
        }

        throw new \yii\web\HttpException($response->statusCode, json_encode($response->data));
    }
    /**
     * 💸 Refund (Bulk) Service
     * @param string $date  Refund transaction date (yyyy-MM-dd)
     * @param string $merchantUniqueCode  Tracking number given during bulk payment
     * @param string $apiclientpublic
     * @return BulkRefundResponse
     * @throws \Exception
     */
    public function refundBulkPayment(
        string $date,
        string $merchantUniqueCode
    ): BulkRefundResponse {
        $payload = [
            'Date' => $date,
            'MerchantUniqueCode' => $merchantUniqueCode,
        ];

        $response = $this->client->post('api/paywall/payment/bulk/payment/refund')
            ->setBody($payload)
            ->send();

        if ($response->isOk) {
            return BulkRefundResponse::fromApi($response->data);
        }

        throw new \yii\web\HttpException($response->statusCode, json_encode($response->data));
    }
    /**
     * 💸 Refund (List) Service
     * @param array $payments  [
     *   ['MerchantUniqueCode' => '...', 'Date' => '2025-01-01'],
     *   ...
     * ]
     * @param string $callbackUrl  Geri bildirim URL
     * @param string $apiclientpublic
     * @return BatchRefundResponse
     * @throws \Exception
     */
    public function refundBatchPayments(
        array $payments,
        string $callbackUrl
    ): BatchRefundResponse {
        $payload = [
            'Payments' => $payments,
            'CallbackUrl' => $callbackUrl,
        ];

        $response = $this->client->post('api/paywall/payment/bulk/batch/refund')
            ->setBody($payload)
            ->send();

        if ($response->isOk) {
            return BatchRefundResponse::fromApi($response->data);
        }

        throw new \yii\web\HttpException($response->statusCode, json_encode($response->data));
    }
    /**
     * 🔍 Bulk Payment Query Service
     * @param string $merchantUniqueCode
     * @param int $pageSize  (max 1000)
     * @param int $pageNumber
     * @param string $apiclientpublic
     * @return BulkPaymentQueryResponse
     * @throws \Exception
     */
    public function queryBulkPayments(
        string $merchantUniqueCode,
        int $pageSize,
        int $pageNumber
    ): BulkPaymentQueryResponse {
        $response = $this->client->get('api/paywall/payment/bulk/payment/query', [
                'merchantuniquecode' => $merchantUniqueCode,
                'pageSize' => $pageSize,
                'pageNumber' => $pageNumber
            ])
            ->send();

        if ($response->isOk) {
            return BulkPaymentQueryResponse::fromApi($response->data);
        }

        throw new \yii\web\HttpException($response->statusCode, json_encode($response->data));
    }
    /**
     * 📊 Bulk Payment Summary Query
     * @param string $merchantUniqueCode
     * @param string $apiclientpublic
     * @return BulkPaymentSummaryResponse
     * @throws \Exception
     */
    public function queryBulkPaymentSummary(
        string $merchantUniqueCode
    ): BulkPaymentSummaryResponse {
        $response = $this->client->get('api/paywall/payment/bulk/payment/query/summary', [
                'merchantuniquecode' => $merchantUniqueCode
            ])
            ->send();

        if ($response->isOk) {
            return BulkPaymentSummaryResponse::fromApi($response->data);
        }

        throw new \yii\web\HttpException($response->statusCode, json_encode($response->data));
    }
    /**
     * 🔄 Retry Bulk Payment
     * @param BulkPaymentRetryRequest $request
     * @param string $apiclientpublic
     * @return BulkPaymentRetryResponse
     * @throws \Exception
     */
    public function retryBulkPayment(
        BulkPaymentRetryRequest $request
    ): BulkPaymentRetryResponse {
        if (!$request->validate()) {
            throw new \InvalidArgumentException("BulkPaymentRetryRequest validation failed: " . json_encode($request->getErrors()));
        }

        $response = $this->client->post('api/paywall/payment/bulk/payment/retry', $request->toApi())
            ->send();

        if ($response->isOk) {
            return BulkPaymentRetryResponse::fromApi($response->data);
        }

        throw new \yii\web\HttpException($response->statusCode, json_encode($response->data));
    }
    /**
     * 🔁 Callback Retry
     * @param BulkPaymentCallbackRetryRequest $request
     * @param string $apiclientpublic
     * @return BulkPaymentCallbackRetryResponse
     * @throws \Exception
     */
    public function resendBulkPaymentCallback(
        BulkPaymentCallbackRetryRequest $request
    ): BulkPaymentCallbackRetryResponse {
        if (!$request->validate()) {
            throw new \InvalidArgumentException("BulkPaymentCallbackRetryRequest validation failed: " . json_encode($request->getErrors()));
        }

        $response = $this->client->post('api/paywall/payment/bulk/payment/send/callback', $request->toApi())
            ->send();

        if ($response->isOk) {
            return BulkPaymentCallbackRetryResponse::fromApi($response->data);
        }

        throw new \yii\web\HttpException($response->statusCode, json_encode($response->data));
    }
}