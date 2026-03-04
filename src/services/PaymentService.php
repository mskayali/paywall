<?php

namespace mskayali\paywall\services;

use mskayali\paywall\models\BaseResponse;
use mskayali\paywall\models\PaymentActivitiesBody;
use mskayali\paywall\models\PaymentActivitiesRequest;
use mskayali\paywall\models\PaymentAsyncCancelBody;
use mskayali\paywall\models\PaymentAsyncCancelRequest;
use mskayali\paywall\models\PaymentAsyncSaleBody;
use mskayali\paywall\models\PaymentAsyncSaleRequest;
use mskayali\paywall\models\PaymentInquiryBody;
use mskayali\paywall\models\PaymentListBody;
use mskayali\paywall\models\PaymentListRequest;
use mskayali\paywall\models\PaymentProductsBody;
use mskayali\paywall\models\PaymentProductsRequest;
use mskayali\paywall\models\SplitPaymentStartRequest;
use mskayali\paywall\models\SplitPaymentStartResponse;
use mskayali\paywall\models\ThreeDPaymentRequest;
use mskayali\paywall\models\ThreeDPaymentResponseBody;
use mskayali\paywall\models\CloseProvisionRequest;
use mskayali\paywall\models\CloseProvisionResponse;
use mskayali\paywall\models\CancelProvisionRequest;
use mskayali\paywall\models\CancelProvisionResponse;
use mskayali\paywall\models\InstallmentRequest;
use mskayali\paywall\models\InstallmentResponseBody;
use mskayali\paywall\models\RefundRequest;
use mskayali\paywall\models\RefundResponse;
use mskayali\paywall\models\CancelPaymentRequest;
use mskayali\paywall\models\CancelPaymentResponse;
use yii\base\Component;
use yii\base\DynamicModel;
use yii\base\InvalidConfigException;
use yii\helpers\Json;



class PaymentService extends Component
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
     * Create Async Payment Sale
     *
     * @param PaymentAsyncSaleRequest $request
     * @return PaymentAsyncSaleBody|array
     * @throws \yii\web\HttpException
     * @throws \Exception
     */
    public function asyncSale(PaymentAsyncSaleRequest $request): DynamicModel|array
    {
        if (!$request->validate()) {
            throw new \Exception('PaymentAsyncSaleRequest validation failed: ' . json_encode($request->getErrors()));
        }

        $response = $this->client
            ->post('/api/payment/async/sale', $request->toApiArray())
            ->send();

        if ($response->isOk) {
            $baseResponse = new BaseResponse();
            if ($baseResponse->load($response->data, '')) {
                return $baseResponse->toResponse(PaymentAsyncSaleBody::class);
            }
        }

        throw new \yii\web\HttpException($response->statusCode, Json::encode($response->data));
    }
    /**
     * Cancel Async Payment
     *
     * @param PaymentAsyncCancelRequest $request
     * @return PaymentAsyncCancelBody|array
     * @throws \yii\web\HttpException
     * @throws \Exception
     */
    public function asyncCancel(PaymentAsyncCancelRequest $request): DynamicModel|array
    {
        if (!$request->validate()) {
            throw new \Exception('PaymentAsyncCancelRequest validation failed: ' . json_encode($request->getErrors()));
        }

        $response = $this->client
            ->post('/api/payment/async/cancel', $request->toApiArray())
            ->send();

        if ($response->isOk) {
            $baseResponse = new BaseResponse();
            if ($baseResponse->load($response->data, '')) {
                return $baseResponse->toResponse(PaymentAsyncCancelBody::class);
            }
        }

        throw new \yii\web\HttpException($response->statusCode, Json::encode($response->data));
    }
    /**
     * Get Payment List
     *
     * @param PaymentListRequest $request
     * @return PaymentListBody|array
     * @throws \yii\web\HttpException
     * @throws \Exception
     */
    public function getPaymentList(PaymentListRequest $request): DynamicModel|array
    {
        if (!$request->validate()) {
            throw new \Exception('PaymentListRequest validation failed: ' . json_encode($request->getErrors()));
        }

        $response = $this->client
            ->post('/api/payment/list', $request->toApiArray())
            ->send();

        if ($response->isOk) {
            $baseResponse = new BaseResponse();
            if ($baseResponse->load($response->data, '')) {
                return $baseResponse->toResponse(PaymentListBody::class);
            }
        }

        throw new \yii\web\HttpException($response->statusCode, Json::encode($response->data));
    }
    /**
     * Get Payment Activities
     *
     * @param PaymentActivitiesRequest $request
     * @return PaymentActivitiesBody|array
     * @throws \yii\web\HttpException
     * @throws \Exception
     */
    public function getPaymentActivities(PaymentActivitiesRequest $request): DynamicModel|array
    {
        if (!$request->validate()) {
            throw new \Exception('PaymentActivitiesRequest validation failed: ' . json_encode($request->getErrors()));
        }

        $response = $this->client
            ->post('/api/payment/activities', $request->toApiArray())
            ->send();

        if ($response->isOk) {
            $baseResponse = new BaseResponse();
            if ($baseResponse->load($response->data, '')) {
                return $baseResponse->toResponse(PaymentActivitiesBody::class);
            }
        }

        throw new \yii\web\HttpException($response->statusCode, Json::encode($response->data));
    }
    /**
     * Get Payment Products
     *
     * @param PaymentProductsRequest $request
     * @return PaymentProductsBody|array
     * @throws \yii\web\HttpException
     * @throws \Exception
     */
    public function getPaymentProducts(PaymentProductsRequest $request): DynamicModel|array
    {
        if (!$request->validate()) {
            throw new \Exception('PaymentProductsRequest validation failed: ' . json_encode($request->getErrors()));
        }

        $response = $this->client
            ->post('/api/payment/products', $request->toApiArray())
            ->send();

        if ($response->isOk) {
            $baseResponse = new BaseResponse();
            if ($baseResponse->load($response->data, '')) {
                return $baseResponse->toResponse(PaymentProductsBody::class);
            }
        }

        throw new \yii\web\HttpException($response->statusCode, Json::encode($response->data));
    }
    /**
     * Get Payment Inquiry by PaymentRequestId
     *
     * @param string $paymentRequestId
     * @return PaymentInquiryBody|array
     * @throws \yii\web\HttpException
     * @throws \Exception
     */
    public function getPaymentInquiry(string $paymentRequestId): DynamicModel|array
    {
        if (empty($paymentRequestId)) {
            throw new \Exception('PaymentRequestId is required.');
        }

        $response = $this->client
            ->get("/api/payment/inquiry/{$paymentRequestId}")
            ->send();

        if ($response->isOk) {
            $baseResponse = new BaseResponse();
            if ($baseResponse->load($response->data, '')) {
                return $baseResponse->toResponse(PaymentInquiryBody::class);
            }
        }

        throw new \yii\web\HttpException($response->statusCode, Json::encode($response->data));
    }
    /**
     * Get Payment API Version
     *
     * @return string|null
     * @throws \yii\web\HttpException
     * @throws \Exception
     *
     * Example Response:
     * {
     *   "ErrorCode": 0,
     *   "Result": true,
     *   "Message": "",
     *   "Body": "Always fresh, always ahead!"
     * }
     */
    public function getPaymentApiVersion(): ?string
    {
        $response = $this->client
            ->get('/api/paywall/payment/version')
            ->send();

        if ($response->isOk) {
            $baseResponse = new BaseResponse();
            if ($baseResponse->load($response->data, '')) {
                return $baseResponse->Body ?? null;
            }
        }

        throw new \yii\web\HttpException($response->statusCode, Json::encode($response->data));
    }
    /**
     * Start Direct (Non-Secure) Payment
     *
     * @param array $request Payment request payload (PaymentDetail, Card, Customer, Products)
     * @return array
     * @throws \yii\web\HttpException
     * @throws \Exception
     *
     * Example Response:
     * {
     *   "ErrorCodeType": 1,
     *   "ErrorMessage": null,
     *   "ErrorCode": 0,
     *   "Result": true,
     *   "Message": "",
     *   "Body": {
     *     "Payment": {
     *       "PaymentId": 2095851,
     *       "ActivityId": 4220860,
     *       "UniqueCode": "1f1f6a46-d860-4282-9346-9807fb1de440",
     *       "MerchantUniqueKey": "3ef9ef3f-5cc8-46bf-84ee-03f665c698c6",
     *       "PaymentGatewayId": 1262,
     *       "PaymentGatewayName": "correctaccount",
     *       "PaymentGatewayProviderName": "Provider",
     *       "Card": {
     *         "Saved": false,
     *         "UniqueCode": ""
     *       }
     *     },
     *     "Error": {
     *       "ProviderErrorCode": null,
     *       "ProviderErrorMessage": null,
     *       "BankErrorCode": null,
     *       "BankErrorMessage": null
     *     }
     *   }
     * }
     */
    public function startDirectPayment(array $request):DynamicModel | array
    {
        $response = $this->client
            ->post('/api/paywall/payment/startdirect', $request)
            ->send();

        if ($response->isOk) {
            return $response->data;
        }

        throw new \yii\web\HttpException($response->statusCode, Json::encode($response->data));
    }
    /**
     * Start Direct Insurance Payment (Non-Secure with Insurance Flow)
     *
     * @param array $request Payment request payload (PaymentDetail, Card with CardNoFirst & CardNoLast, Customer, Products)
     * @return array
     * @throws \yii\web\HttpException
     * @throws \Exception
     *
     * Example Response:
     * {
     *   "ErrorCodeType": 1,
     *   "ErrorMessage": null,
     *   "ErrorCode": 0,
     *   "Result": true,
     *   "Message": "",
     *   "Body": {
     *     "Payment": {
     *       "PaymentId": 2090323,
     *       "ActivityId": 4201860,
     *       "UniqueCode": "142e9761-9591-4b33-a61f-a2f81f9cc1ec",
     *       "MerchantUniqueKey": "0da34f8a-4eb5-4ce4-8c0f-7ffdad5fce6b",
     *       "PaymentGatewayId": 4023,
     *       "PaymentGatewayName": "VakıfBankinsurance",
     *       "PaymentGatewayProviderName": "Vakıfbank"
     *     },
     *     "Error": {
     *       "ProviderErrorCode": null,
     *       "ProviderErrorMessage": null,
     *       "BankErrorCode": null,
     *       "BankErrorMessage": null
     *     }
     *   }
     * }
     */
    public function startDirectInsurancePayment(array $request):DynamicModel | array
    {
        $response = $this->client
            ->post('/api/paywall/payment/startdirect/insurance', $request)
            ->send();

        if ($response->isOk) {
            return $response->data;
        }

        throw new \yii\web\HttpException($response->statusCode, Json::encode($response->data));
    }
    /**
     * Start 3D Secure Payment
     *
     * @param array $request Payment request payload (PaymentDetail, Card, Customer, Products)
     * @return array
     * @throws \yii\web\HttpException
     * @throws \Exception
     *
     * Example Response:
     * {
     *   "ErrorCode": 0,
     *   "Result": true,
     *   "Message": "Success",
     *   "Body": {
     *     "Message": null,
     *     "RedirectUrl": "https://dev-payment-agent.itspaywall.com/paywall/callback?UniqueNumber=xxxxxx-xxxxxxx-xxxxxxx-xxxxxx",
     *     "Payment": {
     *       "PaymentId": 1918272,
     *       "ActivityId": 3820721,
     *       "UniqueCode": "87e30149-817b-42cf-a8a8-81af2af5722b",
     *       "MerchantUniqueKey": "96aaa33633aaaa3aaaaa3aa2aa2322a2aaaa4a21331a234aas33aaaa3aasa"
     *     }
     *   }
     * }
     */
    public function start3DPayment(ThreeDPaymentRequest $request):DynamicModel|array
    {

        $response = $this->client
            ->post('/api/paywall/payment/start3d', $request)
            ->send();
        if ($response->isOk) {
            $baseResponse = new BaseResponse();
            if ($baseResponse->load($response->data, '')) {
                return $baseResponse->toResponse(ThreeDPaymentResponseBody::class);
            }
        }
        throw new \yii\web\HttpException($response->statusCode, Json::encode($response->data));
    }
    /**
     * Close Payment Provision
     *
     * @param CloseProvisionRequest $request
     * @return CloseProvisionResponse|array
     * @throws \yii\web\HttpException
     * @throws \Exception
     */
    public function closeProvision(CloseProvisionRequest $request): DynamicModel|array
    {
        if (!$request->validate()) {
            throw new \Exception('CloseProvisionRequest validation failed: ' . json_encode($request->getErrors()));
        }

        $response = $this->client
            ->post('/api/paywall/payment/provision', $request->toApiArray())
            ->send();

        if ($response->isOk) {
            $baseResponse = new BaseResponse();
            if ($baseResponse->load($response->data, '')) {
                return $baseResponse->toResponse();
            }
        }
        throw new \yii\web\HttpException($response->statusCode, Json::encode($response->data));
    }

    /**
     * Cancel Payment Provision
     *
     * @param CancelProvisionRequest $request
     * @return CancelProvisionResponse|array
     * @throws \yii\web\HttpException
     * @throws \Exception
     */
    public function cancelProvision(CancelProvisionRequest $request): DynamicModel|array
    {
        if (!$request->validate()) {
            throw new \Exception('CancelProvisionRequest validation failed: ' . json_encode($request->getErrors()));
        }

        $response = $this->client
            ->post('/api/paywall/payment/provision/cancel', $request->toApiArray())
            ->send();

        if ($response->isOk) {
            $baseResponse = new BaseResponse();
            if ($baseResponse->load($response->data, '')) {
                return $baseResponse->toResponse();
            }
        }
        throw new \yii\web\HttpException($response->statusCode, Json::encode($response->data));
    }
    /**
     * Get Installment Options
     *
     * @param InstallmentRequest $request
     * @return InstallmentResponseBody|array
     * @throws \yii\web\HttpException
     * @throws \Exception
     */
    public function getInstallments(InstallmentRequest $request): DynamicModel|array
    {
        if (!$request->validate()) {
            throw new \Exception('InstallmentRequest validation failed: ' . json_encode($request->getErrors()));
        }

        $response = $this->client
            ->get('/api/paywall/installment', $request->toApiArray())
            ->send();

        if ($response->isOk) {
            $baseResponse = new BaseResponse();
            if ($baseResponse->load($response->data, '')) {
                return $baseResponse->toResponse(InstallmentResponseBody::class);
            }
        }

        throw new \yii\web\HttpException($response->statusCode, Json::encode($response->data));
    }
    /**
     * Get Bin Information
     *
     * @param string $binNumber First 6 or 8 digits of the card
     * @return array
     * @throws \yii\web\HttpException
     *
     * Example Request:
     * $this->getBinInquiry('51691401');
     *
     * Example Response:
     * {
     *   "ErrorCode": 0,
     *   "Result": true,
     *   "Message": "",
     *   "Body": {
     *     "BinNumber": "51691401",
     *     "CardBankId": 75,
     *     "CardBank": "DENİZBANK A.Ş.",
     *     "CardBrandId": 1,
     *     "CardBrand": "Master Card",
     *     "CardFamilyId": null,
     *     "CardFamily": null,
     *     "CardKindId": 1,
     *     "CardKind": "Bireysel Kart",
     *     "CardTypeId": 2,
     *     "CardType": "Debit",
     *     "IsMatchedByEightDigitBin": true,
     *     "IsMatchedBySixDigitBin": false
     *   }
     * }
     */
    public function getBinInquiry(string $binNumber):DynamicModel | array
    {
        $binNumber = substr($binNumber, 0, 8);
        $req = $this->client
            ->get('/api/paywall/bin/inquiry', null,[
                'binnumber' => $binNumber
            ]);
        $response=$req->send();
        if ($response->isOk) {
            $baseResponse = new BaseResponse();
            if ($baseResponse->load($response->data, '')) {
                return $baseResponse->toResponse();
            }
        }

        throw new \yii\web\HttpException($response->statusCode, Json::encode($response->data));
    }
    /**
     * Refund Payment
     *
     * @param RefundRequest $request
     * @return RefundResponse|array
     * @throws \yii\web\HttpException
     * @throws \Exception
     */
    public function refundPayment(RefundRequest $request): DynamicModel|array
    {
        if (!$request->validate()) {
            throw new \Exception('RefundRequest validation failed: ' . json_encode($request->getErrors()));
        }

        $response = $this->client
            ->post('/api/paywall/private/refund', $request->toApiArray())
            ->send();

        if ($response->isOk) {
            $baseResponse = new BaseResponse();
            if ($baseResponse->load($response->data, '')) {
                return $baseResponse->toResponse(RefundResponse::class);
            }
        }

        throw new \yii\web\HttpException($response->statusCode, Json::encode($response->data));
    }
    /**
     * Partial Refund Payment
     *
     * @param string $date Payment date (YYYY-MM-DD)
     * @param string $merchantUniqueCode Unique transaction code
     * @param float $amount Refund amount
     * @param array|null $marketplace Optional marketplace adjustments
     * @return array
     * @throws \yii\web\HttpException
     *
     * Example Request:
     * $this->partialRefundPayment('2024-06-13', '458769387568376459898', 101.5, [
     *     'ProviderCommissionUpdate' => true,
     *     'Platform' => ['Decrease' => true, 'DecreaseAmount' => 101.5],
     *     'Member' => ['Decrease' => false, 'DecreaseAmount' => null]
     * ]);
     *
     * Example Response:
     * {
     *   "ErrorCode": 0,
     *   "Result": true,
     *   "Message": "Success",
     *   "Body": null
     * }
     */
    public function partialRefundPayment(string $date, string $merchantUniqueCode, float $amount, ?array $marketplace = null):DynamicModel | array
    {
        $payload = [
            'Date' => $date,
            'MerchantUniqueCode' => $merchantUniqueCode,
            'Amount' => $amount
        ];

        if ($marketplace !== null) {
            $payload['MarketPlace'] = $marketplace;
        }

        $response = $this->client
            ->post('/api/paywall/private/refund/partial', $payload)
            ->send();

        if ($response->isOk) {
            return $response->data;
        }

        throw new \yii\web\HttpException($response->statusCode, Json::encode($response->data));
    }
    /**
     * Cancel Payment
     *
     * @param CancelPaymentRequest $request
     * @return CancelPaymentResponse|array
     * @throws \yii\web\HttpException
     * @throws \Exception
     */
    public function cancelPayment(CancelPaymentRequest $request): DynamicModel|array
    {
        if (!$request->validate()) {
            throw new \Exception('CancelPaymentRequest validation failed: ' . json_encode($request->getErrors()));
        }

        $response = $this->client
            ->post('/api/paywall/private/cancel', $request->toApiArray())
            ->send();

        if ($response->isOk) {
            $baseResponse = new BaseResponse();
            if ($baseResponse->load($response->data, '')) {
                return $baseResponse->toResponse(CancelPaymentResponse::class);
            }
        }

        throw new \yii\web\HttpException($response->statusCode, Json::encode($response->data));
    }
    /**
     * Cancel & Refund Payment (Cancel & Refund)
     *
     * If called on the same day as the payment, a Cancellation is performed.
     * If called after the payment day, a Refund is performed.
     * If the Amount parameter is specified and differs from the transaction amount, a Partial Refund is performed.
     *
     * @param string $uniqueCode UniqueCode returned by Paywall
     * @param string $merchantUniqueCode Unique code sent by the merchant
     * @param float|null $amount Amount to refund. If null or 0, the original amount is used
     * @param bool|null $deleteExistingRecords For marketplace earnings, parameter to delete existing records
     * @return array
     * @throws \yii\web\HttpException
     *
     * Example Request:
     * $this->revertPayment("1111-1111-1111-1111", "ABCD-EFGH-JKLP-MNBV", 0, false);
     *
     * Example Response:
     * {
     *   "ErrorCode": 0,
     *   "Result": true,
     *   "Message": "Success",
     *   "Body": null
     * }
     */
    public function revertPayment(string $uniqueCode, string $merchantUniqueCode, ?float $amount = null, ?bool $deleteExistingRecords = null):DynamicModel | array
    {
        $payload = [
            'UniqueCode' => $uniqueCode,
            'MerchantUniqueCode' => $merchantUniqueCode,
        ];

        if ($amount !== null) {
            $payload['Amount'] = $amount;
        }

        if ($deleteExistingRecords !== null) {
            $payload['MarketPlace'] = ['DeleteExistingRecords' => $deleteExistingRecords];
        }

        $response = $this->client
            ->post('/api/paywall/private/revert', $payload)
            ->send();

        if ($response->isOk) {
            return $response->data;
        }

        throw new \yii\web\HttpException($response->statusCode, Json::encode($response->data));
    }
    /**
     * Query Payment by MerchantUniqueCode (Payment Inquiry)
     *
     * Via Private API, queries all payment details using the MerchantUniqueCode
     * provided by the merchant.
     *
     * @param string $merchantUniqueCode Unique code provided by the merchant
     * @return array
     * @throws \yii\web\HttpException
     *
     * Example Request:
     * $this->queryPaymentByMerchantUniqueCode("5b0287fb-0ccc-4366-9b2a-048be739e54c");
     *
     * Example Response:
     * {
     *   "ErrorCode": 0,
     *   "Result": true,
     *   "Message": "",
     *   "Body": {
     *     "Paywall": {
     *       "PaymentId": 4045713,
     *       "StatusName": "Finansallaştırma Bekliyor",
     *       "PaymentAmount": 1000.00,
     *       "CurrencyName": "TRY",
     *       "CardOwnerName": "Enes Selman Tütüncü"
     *     }
     *   }
     * }
     */
    public function queryPaymentByMerchantUniqueCode(string $merchantUniqueCode):DynamicModel | array
    {
        $response = $this->client
            ->get('/api/paywall/private/query', [
                'merchantuniquecode' => $merchantUniqueCode
            ])
            ->send();

        if ($response->isOk) {
            return $response->data;
        }

        throw new \yii\web\HttpException($response->statusCode, Json::encode($response->data));
    }
    /**
     * Query Payment by UniqueCode (Payment Inquiry)
     *
     * Via Private API, queries all payment details using the UniqueCode
     * provided by the merchant.
     *
     * @param string $uniqueCode UniqueCode (GUID) assigned by Paywall
     * @return array
     * @throws \yii\web\HttpException
     *
     * Example Request:
     * $this->queryPaymentByUniqueCode("cdd14b16-74fd-4f3b-863f-fccb3ec80baf");
     *
     * Example Response:
     * {
     *   "ErrorCode": 0,
     *   "Result": true,
     *   "Message": "",
     *   "Body": {
     *     "Paywall": {
     *       "PaymentId": 4045713,
     *       "StatusName": "Finansallaştırma Bekliyor",
     *       "PaymentAmount": 1000.00,
     *       "CurrencyName": "TRY",
     *       "CardOwnerName": "Enes Selman Tütüncü"
     *     }
     *   }
     * }
     */
    public function queryPaymentByUniqueCode(string $uniqueCode):DynamicModel | array
    {
        $response = $this->client
            ->get('/api/paywall/private/query/by/uniquecode', [
                'uniquecode' => $uniqueCode
            ])
            ->send();

        if ($response->isOk) {
            return $response->data;
        }

        throw new \yii\web\HttpException($response->statusCode, Json::encode($response->data));
    }
    /**
     * Query Payment by PaymentId (Payment Inquiry)
     *
     * Via Private API, queries all payment details using the PaymentId
     * provided by the merchant.
     *
     * @param int $paymentId PaymentId generated in the Paywall system
     * @return array
     * @throws \yii\web\HttpException
     *
     * Example Request:
     * $this->queryPaymentByPaymentId(4045713);
     *
     * Example Response:
     * {
     *   "ErrorCode": 0,
     *   "Result": true,
     *   "Message": "",
     *   "Body": {
     *     "Paywall": {
     *       "PaymentId": 4045713,
     *       "StatusName": "Finansallaştırma Bekliyor",
     *       "PaymentAmount": 1000.00,
     *       "CurrencyName": "TRY",
     *       "CardOwnerName": "Enes Selman Tütüncü"
     *     }
     *   }
     * }
     */
    public function queryPaymentByPaymentId(int $paymentId):DynamicModel | array
    {
        $response = $this->client
            ->get('/api/paywall/private/query/by/paymentid', [
                'paymentid' => $paymentId
            ])
            ->send();

        if ($response->isOk) {
            return $response->data;
        }

        throw new \yii\web\HttpException($response->statusCode, Json::encode($response->data));
    }
    /**
     * Query Payments by ProductId (Payment Inquiry by Product ID)
     *
     * Via Private API, queries all payments linked to
     * a specific ProductId. Returns maximum 100 records.
     *
     * @param string $productId ProductId sent at payment initiation
     * @param string|null $merchantUniqueCode Optional - MerchantUniqueCode filtering
     * @return array
     * @throws \yii\web\HttpException
     *
     * Example Request:
     * $this->queryPaymentsByProductId("458769387568376459898");
     *
     * Example Response:
     * {
     *   "ErrorCode": 0,
     *   "Result": true,
     *   "Message": "",
     *   "Body": {
     *     "List": [
     *       {
     *         "PaymentId": 4453248,
     *         "UniqueCode": "5747e51a-f00e-44ef-83b4-4564b2eb93e9",
     *         "MerchantUniqueCode": "536a2439-be95-42ed-8feb-0965459d436d",
     *         "StatusName": "Finansallaştırma Bekliyor",
     *         "PaymentAmount": 1000.00,
     *         "CurrencyName": "TRY",
     *         "CardOwnerName": "Enes Selman Tütüncü"
     *       }
     *     ]
     *   }
     * }
     */
    public function queryPaymentsByProductId(string $productId, ?string $merchantUniqueCode = null):DynamicModel | array
    {
        $params = ['productid' => $productId];
        if (!empty($merchantUniqueCode)) {
            $params['merchantuniquecode'] = $merchantUniqueCode;
        }

        $response = $this->client
            ->get('/api/paywall/private/query/by/productid', $params)
            ->send();

        if ($response->isOk) {
            return $response->data;
        }

        throw new \yii\web\HttpException($response->statusCode, Json::encode($response->data));
    }
    /**
     * Query Payments by TrackingCode (Takip Kodu ile Payment Inquiry)
     *
     * Private API üzerinden, belirli bir TrackingCode ile ilişkilendirilmiş
     * ödemeleri sorgular. Maksimum 100 kayıt döner.
     *
     * @param string $trackingCode Ödeme başlatma anında verilen TrackingCode
     * @param string|null $merchantUniqueCode Optional - MerchantUniqueCode filtering
     * @return array
     * @throws \yii\web\HttpException
     *
     * Example Request:
     * $this->queryPaymentsByTrackingCode("tracking-code-1234567890");
     *
     * Example Response:
     * {
     *   "ErrorCode": 0,
     *   "Result": true,
     *   "Message": "",
     *   "Body": {
     *     "List": [
     *       {
     *         "PaymentId": 4045719,
     *         "UniqueCode": "5cd67b1e-9b1d-49ee-bf73-96b9d004a73f",
     *         "MerchantUniqueCode": "b735a618-f775-434e-9a96-b5f3d0502b14",
     *         "TrackingCode": "tracking-code-1234567890",
     *         "StatusName": "Finansallaştırma Bekliyor",
     *         "PaymentAmount": 1000.00,
     *         "CurrencyName": "TRY",
     *         "CardOwnerName": "Enes Selman Tütüncü"
     *       }
     *     ]
     *   }
     * }
     */
    public function queryPaymentsByTrackingCode(string $trackingCode, ?string $merchantUniqueCode = null):DynamicModel | array
    {
        $params = ['trackingcode' => $trackingCode];
        if (!empty($merchantUniqueCode)) {
            $params['merchantuniquecode'] = $merchantUniqueCode;
        }

        $response = $this->client
            ->get('/api/paywall/private/query/by/trackingcode', $params)
            ->send();

        if ($response->isOk) {
            return $response->data;
        }

        throw new \yii\web\HttpException($response->statusCode, Json::encode($response->data));
    }
    /**
     * ➗ Parçalı Ödeme Başlat
     * @param SplitPaymentStartRequest $request
     * @param string $apiclientpublic
     * @return SplitPaymentStartResponse
     * @throws \Exception
     */
    public function startSplitPayment(
        SplitPaymentStartRequest $request
    ): DynamicModel | array {
        if (!$request->validate()) {
            throw new \InvalidArgumentException("SplitPaymentStartRequest validation failed: " . json_encode($request->getErrors()));
        }

        $response = $this->client->post('api/paywall/payment/start/split', $request->toApi())
            ->send();

        if ($response->isOk) {
            return SplitPaymentStartResponse::fromApi($response->data);
        }

        throw new \yii\web\HttpException($response->statusCode, json_encode($response->data));
    }
}