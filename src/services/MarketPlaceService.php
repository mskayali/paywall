<?php

namespace mskayali\paywall\services;

use mskayali\paywall\models\ApprovalReportBody;
use mskayali\paywall\models\ApprovalReportRequest;
use mskayali\paywall\models\ApprovePaymentBody;
use mskayali\paywall\models\ApprovePaymentRequest;
use mskayali\paywall\models\ApproveProductBody;
use mskayali\paywall\models\ApproveProductRequest;
use mskayali\paywall\models\ApproveSelfPaymentBody;
use mskayali\paywall\models\ApproveSelfPaymentRequest;
use mskayali\paywall\models\ApproveSelfProductBody;
use mskayali\paywall\models\ApproveSelfProductRequest;
use mskayali\paywall\models\BaseResponse;
use mskayali\paywall\models\DebtDecreaseByIdBody;
use mskayali\paywall\models\DebtDecreaseByIdRequest;
use mskayali\paywall\models\DebtDeleteByIdBody;
use mskayali\paywall\models\DebtDeleteByIdRequest;
use mskayali\paywall\models\DebtIncreaseByIdBody;
use mskayali\paywall\models\DebtIncreaseByIdRequest;
use mskayali\paywall\models\DecreaseEarningByIdBody;
use mskayali\paywall\models\DecreaseEarningByIdRequest;
use mskayali\paywall\models\EarningByIdBody;
use mskayali\paywall\models\EarningByIdRequest;
use mskayali\paywall\models\GetDebtByPaymentBody;
use mskayali\paywall\models\GetDebtByPaymentRequest;
use mskayali\paywall\models\GetDebtByProductBody;
use mskayali\paywall\models\GetDebtByProductRequest;
use mskayali\paywall\models\GetEarningByMemberBody;
use mskayali\paywall\models\GetEarningByMemberRequest;
use mskayali\paywall\models\IncreaseEarningByIdBody;
use mskayali\paywall\models\IncreaseEarningByIdRequest;
use mskayali\paywall\models\ManualTriggerInquiryBody;
use mskayali\paywall\models\ManualTriggerPendingBody;
use mskayali\paywall\models\ManualTriggerPendingRequest;
use mskayali\paywall\models\ManualTriggerRestartBody;
use mskayali\paywall\models\ManualTriggerRestartRequest;
use mskayali\paywall\models\ManualTriggerStartBody;
use mskayali\paywall\models\ManualTriggerStartRequest;
use mskayali\paywall\models\PaymentEarningBody;
use mskayali\paywall\models\PaymentEarningRequest;
use mskayali\paywall\models\PaymentRetryBody;
use mskayali\paywall\models\PaymentRetryRequest;
use mskayali\paywall\models\PostponeEarningByIdBody;
use mskayali\paywall\models\PostponeEarningByIdRequest;
use mskayali\paywall\models\ProductEarningDecreaseBody;
use mskayali\paywall\models\ProductEarningDecreaseRequest;
use mskayali\paywall\models\ProductEarningIncreaseBody;
use mskayali\paywall\models\ProductEarningIncreaseRequest;
use mskayali\paywall\models\ProductEarningPostponeBody;
use mskayali\paywall\models\ProductEarningPostponeRequest;
use mskayali\paywall\models\ProductEarningReportBody;
use mskayali\paywall\models\ProductEarningReportRequest;
use mskayali\paywall\models\ProductReflectionUpdateBody;
use mskayali\paywall\models\ProductReflectionUpdateRequest;
use mskayali\paywall\models\ProductRetryBody;
use mskayali\paywall\models\ProductRetryRequest;
use mskayali\paywall\models\RejectPaymentRequest;
use mskayali\paywall\models\RejectProductBody;
use mskayali\paywall\models\RejectProductRequest;
use mskayali\paywall\models\RetryEarningByIdBody;
use mskayali\paywall\models\RetryEarningByIdRequest;
use mskayali\paywall\models\UpdateEarningReflectionDateByIdBody;
use mskayali\paywall\models\UpdateEarningReflectionDateByIdRequest;
use yii\base\Component;
use yii\base\InvalidConfigException;
use yii\helpers\Json;



class MarketPlaceService extends Component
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
     * Approve payment by product
     *
     * @param ApproveProductRequest $request
     * @return ApproveProductBody|array
     * @throws \yii\web\HttpException
     * @throws \Exception
     */
    public function approvePaymentByProduct(ApproveProductRequest $request): ApproveProductBody|array
    {
        if (!$request->validate()) {
            throw new \Exception('ApproveProductRequest validation failed: ' . json_encode($request->getErrors()));
        }

        $response = $this->client
            ->post('/api/paywall/marketplace/approve/pw/product', $request->toApiArray())
            ->send();

        if ($response->isOk) {
            $baseResponse = new BaseResponse();
            if ($baseResponse->load($response->data, '')) {
                return $baseResponse->toResponse(ApproveProductBody::class);
            }
        }

        throw new \yii\web\HttpException($response->statusCode, \yii\helpers\Json::encode($response->data));
    }







    /**
     * Approve payment (payment-based approval)
     *
     * @param ApprovePaymentRequest $request
     * @return ApprovePaymentBody|array
     * @throws \yii\web\HttpException
     * @throws \Exception
     */
    public function approvePayment(ApprovePaymentRequest $request): ApprovePaymentBody|array
    {
        if (!$request->validate()) {
            throw new \Exception('ApprovePaymentRequest validation failed: ' . json_encode($request->getErrors()));
        }

        $response = $this->client
            ->post('/api/paywall/marketplace/approve/pw/payment', $request->toApiArray())
            ->send();

        if ($response->isOk) {
            $baseResponse = new BaseResponse();
            if ($baseResponse->load($response->data, '')) {
                return $baseResponse->toResponse(ApprovePaymentBody::class);
            }
        }
        throw new \yii\web\HttpException($response->statusCode, \yii\helpers\Json::encode($response->data));
    }
    /**
     * Approve payment based on products (self).
     *
     * @param ApproveSelfProductRequest $request
     * @param string $apiclientpublic
     * @return ApproveSelfProductBody|array
     * @throws \Exception
     */
    public function approveSelfProduct(
        ApproveSelfProductRequest $request
    ): ApproveSelfProductBody|array {
        if (!$request->validate()) {
            throw new \Exception('Validation failed: ' . json_encode($request->errors));
        }

        $response = $this->client->post('/api/paywall/marketplace/approve/self/product', $request->toApiArray())
            ->send();

        if ($response->isOk) {
            $baseResponse = new BaseResponse();
            $baseResponse->load($response->data, '');
            return $baseResponse->toResponse(ApproveSelfProductBody::class);
        }

        throw new \yii\web\HttpException($response->statusCode, json_encode($response->data));
    }

    /**
     * Approve Self Payment
     *
     * @param ApproveSelfPaymentRequest $request
     * @return ApproveSelfPaymentBody|array
     * @throws HttpException
     * @throws Exception
     */
    public function approveSelfPayment(ApproveSelfPaymentRequest $request): ApproveSelfPaymentBody|array
    {
        if (!$request->validate()) {
            throw new \Exception('ApproveSelfPaymentRequest validation failed: ' . json_encode($request->getErrors()));
        }

        $response = $this->client
            ->post('/api/paywall/marketplace/approve/self/payment', $request->toApiArray())
            ->send();

        if ($response->isOk) {
            $baseResponse = new BaseResponse();
            if ($baseResponse->load($response->data, '')) {
                return $baseResponse->toResponse(ApproveSelfPaymentBody::class);
            }
        }

        throw new \yii\web\HttpException($response->statusCode, Json::encode($response->data));
    }

    /**
     * Reject products in marketplace (Product-Based Rejection)
     *
     * @param RejectProductRequest $request
     * @param string $apiclientpublic
     * @return RejectProductBody|array
     * @throws \Exception
     */
    public function rejectProduct(
        RejectProductRequest $request
    ) {
        if (!$request->validate()) {
            throw new \Exception('Validation failed: ' . json_encode($request->errors));
        }

        $response = $this->client->post('/api/paywall/marketplace/reject/product', $request->toApiArray(),)->send();

        if ($response->isOk) {
            $baseResponse = new BaseResponse();
            $baseResponse->load($response->data, '');
            return $baseResponse->toResponse(RejectProductBody::class);
        }

        throw new \yii\web\HttpException($response->statusCode, json_encode($response->data));
    }
    /**
     * Reject payment in marketplace (Payment-Based Rejection)
     *
     * @param RejectPaymentRequest $request
     * @param string $apiclientpublic
     * @return RejectProductBody|array
     * @throws \Exception
     */
    public function rejectPayment(
        RejectPaymentRequest $request
    ) {
        if (!$request->validate()) {
            throw new \Exception('Validation failed: ' . json_encode($request->errors));
        }

        $response = $this->client->post('/api/paywall/marketplace/reject/payment', $request->toApiArray(),)->send();

        if ($response->isOk) {
            $baseResponse = new BaseResponse();
            $baseResponse->load($response->data, '');
            return $baseResponse->toResponse(RejectProductBody::class);
        }

        throw new \yii\web\HttpException($response->statusCode, json_encode($response->data));
    }
    /**
     * Get product approval report by payment
     * @param ApprovalReportRequest $request
     * @param string $apiclientpublic
     * @return ApprovalReportBody|array
     * @throws \Exception
     */
    public function getApprovalReport(ApprovalReportRequest $request)
    {
        if (!$request->validate()) {
            throw new \Exception('Validation failed: ' . json_encode($request->getErrors()));
        }

        $response = $this->client->get('api/paywall/marketplace/report/approval', $request->toApiArray())
            ->send();

        if ($response->isOk) {
            $baseResponse = new BaseResponse();
            $baseResponse->load($response->data, '');
            return $baseResponse->toResponse(ApprovalReportBody::class);
        }

        throw new \yii\web\HttpException($response->statusCode, json_encode($response->data));
    }
    /**
     * Get product earning report
     * @param ProductEarningReportRequest $request
     * @param string $apiclientpublic
     * @return ProductEarningReportBody|array
     * @throws \Exception
     */
    public function getProductEarningReport(ProductEarningReportRequest $request)
    {
        if (!$request->validate()) {
            throw new \Exception('Validation failed: ' . json_encode($request->getErrors()));
        }

        $response = $this->client->get('api/paywall/marketplace/report/earning/product', $request->toApiArray())
            ->send();

        if ($response->isOk) {
            $baseResponse = new BaseResponse();
            $baseResponse->load($response->data, '');
            return $baseResponse->toResponse(ProductEarningReportBody::class);
        }

        throw new \yii\web\HttpException($response->statusCode, json_encode($response->data));
    }
    /**
     * Postpone product earning
     * @param ProductEarningPostponeRequest $request
     * @param string $apiclientpublic
     * @return ProductEarningPostponeBody|array
     * @throws \Exception
     */
    public function postponeProductEarning(ProductEarningPostponeRequest $request)
    {
        if (!$request->validate()) {
            throw new \Exception('Validation failed: ' . json_encode($request->getErrors()));
        }

        $response = $this->client->put('api/paywall/marketplace/earning/postpone/product', $request->toApiArray())
            ->send();

        if ($response->isOk) {
            $baseResponse = new BaseResponse();
            $baseResponse->load($response->data, '');
            return $baseResponse->toResponse(ProductEarningPostponeBody::class);
        }

        throw new \yii\web\HttpException($response->statusCode, json_encode($response->data));
    }
    /**
     * Increase product earning
     * @param ProductEarningIncreaseRequest $request
     * @param string $apiclientpublic
     * @return ProductEarningIncreaseBody|array
     * @throws \Exception
     */
    public function increaseProductEarning(ProductEarningIncreaseRequest $request)
    {
        if (!$request->validate()) {
            throw new \Exception('Validation failed: ' . json_encode($request->getErrors()));
        }

        $response = $this->client->put('api/paywall/marketplace/earning/increase/product', $request->toApiArray())
            ->send();

        if ($response->isOk) {
            $baseResponse = new BaseResponse();
            $baseResponse->load($response->data, '');
            return $baseResponse->toResponse(ProductEarningIncreaseBody::class);
        }

        throw new \yii\web\HttpException($response->statusCode, json_encode($response->data));
    }
    /**
     * Decrease product earning
     * @param ProductEarningDecreaseRequest $request
     * @param string $apiclientpublic
     * @return ProductEarningDecreaseBody|array
     * @throws \Exception
     */
    public function decreaseProductEarning(ProductEarningDecreaseRequest $request)
    {
        if (!$request->validate()) {
            throw new \Exception('Validation failed: ' . json_encode($request->getErrors()));
        }

        $response = $this->client->put('api/paywall/marketplace/earning/decrease/product', $request->toApiArray())
            ->send();

        if ($response->isOk) {
            $baseResponse = new BaseResponse();
            $baseResponse->load($response->data, '');
            return $baseResponse->toResponse(ProductEarningDecreaseBody::class);
        }

        throw new \yii\web\HttpException($response->statusCode, json_encode($response->data));
    }
    /**
     * Update product reflection date
     * @param ProductReflectionUpdateRequest $request
     * @param string $apiclientpublic
     * @return ProductReflectionUpdateBody|array
     * @throws \Exception
     */
    public function updateProductReflectionDate(ProductReflectionUpdateRequest $request)
    {
        if (!$request->validate()) {
            throw new \Exception('Validation failed: ' . json_encode($request->getErrors()));
        }

        $response = $this->client->put('api/paywall/marketplace/earning/reflection/product', $request->toApiArray())
            ->send();

        if ($response->isOk) {
            $baseResponse = new BaseResponse();
            $baseResponse->load($response->data, '');
            return $baseResponse->toResponse(ProductReflectionUpdateBody::class);
        }

        throw new \yii\web\HttpException($response->statusCode, json_encode($response->data));
    }
    /**
     * Retry product payout
     * @param ProductRetryRequest $request
     * @param string $apiclientpublic
     * @return ProductRetryBody|array
     * @throws \Exception
     */
    public function retryProductEarning(ProductRetryRequest $request)
    {
        if (!$request->validate()) {
            throw new \Exception('Validation failed: ' . json_encode($request->getErrors()));
        }

        $response = $this->client->put('api/paywall/marketplace/earning/put/retry/product', $request->toApiArray())
            ->send();

        if ($response->isOk) {
            $baseResponse = new BaseResponse();
            $baseResponse->load($response->data, '');
            return $baseResponse->toResponse(ProductRetryBody::class);
        }

        throw new \yii\web\HttpException($response->statusCode, json_encode($response->data));
    }
    /**
     * Get payment based earnings
     * @param PaymentEarningRequest $request
     * @param string $apiclientpublic
     * @return PaymentEarningBody[]|array
     * @throws \Exception
     */
    public function getPaymentEarnings(PaymentEarningRequest $request)
    {
        if (!$request->validate()) {
            throw new \Exception('Validation failed: ' . json_encode($request->getErrors()));
        }

        $response = $this->client->get('api/paywall/marketplace/report/earning/payment', $request->toApiArray())
            ->send();

        if ($response->isOk) {
            $baseResponse = new BaseResponse();
            $baseResponse->load($response->data, '');
            return $baseResponse->toResponse(PaymentEarningBody::class, true);
        }

        throw new \yii\web\HttpException($response->statusCode, json_encode($response->data));
    }
    /**
     * Retry payment earnings
     * @param PaymentRetryRequest $request
     * @param string $apiclientpublic
     * @return PaymentRetryBody|array
     * @throws \Exception
     */
    public function retryPaymentEarning(PaymentRetryRequest $request)
    {
        if (!$request->validate()) {
            throw new \Exception('Validation failed: ' . json_encode($request->getErrors()));
        }

        $response = $this->client->put('api/paywall/marketplace/earning/put/retry/product', $request->toApiArray())
            ->send();

        if ($response->isOk) {
            $baseResponse = new BaseResponse();
            $baseResponse->load($response->data, '');
            return $baseResponse->toResponse(PaymentRetryBody::class);
        }

        throw new \yii\web\HttpException($response->statusCode, json_encode($response->data));
    }
    /**
     * Get earning by Id
     * @param EarningByIdRequest $request
     * @param string $apiclientpublic
     * @return EarningByIdBody|array
     * @throws \Exception
     */
    public function getEarningById(EarningByIdRequest $request)
    {
        if (!$request->validate()) {
            throw new \Exception('Validation failed: ' . json_encode($request->getErrors()));
        }

        $response = $this->client->get('api/paywall/marketplace/report/earning/id', $request->toApiArray())
            ->send();

        if ($response->isOk) {
            $baseResponse = new BaseResponse();
            $baseResponse->load($response->data, '');
            return $baseResponse->toResponse(EarningByIdBody::class);
        }

        throw new \yii\web\HttpException($response->statusCode, json_encode($response->data));
    }
    /**
     * Postpone earning by Id
     * @param PostponeEarningByIdRequest $request
     * @param string $apiclientpublic
     * @return PostponeEarningByIdBody|array
     * @throws \Exception
     */
    public function postponeEarningById(PostponeEarningByIdRequest $request)
    {
        if (!$request->validate()) {
            throw new \Exception('Validation failed: ' . json_encode($request->getErrors()));
        }

        $response = $this->client->put('api/paywall/marketplace/earning/postpone/id', $request->toApiArray())
            ->send();

        if ($response->isOk) {
            $baseResponse = new BaseResponse();
            $baseResponse->load($response->data, '');
            return $baseResponse->toResponse(PostponeEarningByIdBody::class);
        }

        throw new \yii\web\HttpException($response->statusCode, json_encode($response->data));
    }
    /**
     * Increase earning by Id
     * @param IncreaseEarningByIdRequest $request
     * @param string $apiclientpublic
     * @return IncreaseEarningByIdBody|array
     * @throws \Exception
     */
    public function increaseEarningById(IncreaseEarningByIdRequest $request)
    {
        if (!$request->validate()) {
            throw new \Exception('Validation failed: ' . json_encode($request->getErrors()));
        }

        $response = $this->client->put('api/paywall/marketplace/earning/increase/id', $request->toApiArray())
            ->send();

        if ($response->isOk) {
            $baseResponse = new BaseResponse();
            $baseResponse->load($response->data, '');
            return $baseResponse->toResponse(IncreaseEarningByIdBody::class);
        }

        throw new \yii\web\HttpException($response->statusCode, json_encode($response->data));
    }
    /**
     * Decrease earning by Id
     * @param DecreaseEarningByIdRequest $request
     * @param string $apiclientpublic
     * @return DecreaseEarningByIdBody|array
     * @throws \Exception
     */
    public function decreaseEarningById(DecreaseEarningByIdRequest $request)
    {
        if (!$request->validate()) {
            throw new \Exception('Validation failed: ' . json_encode($request->getErrors()));
        }

        $response = $this->client->put('api/paywall/marketplace/earning/decrease/id', $request->toApiArray())
            ->send();

        if ($response->isOk) {
            $baseResponse = new BaseResponse();
            $baseResponse->load($response->data, '');
            return $baseResponse->toResponse(DecreaseEarningByIdBody::class);
        }

        throw new \yii\web\HttpException($response->statusCode, json_encode($response->data));
    }
    /**
     * Update earning reflection date by Id
     * @param UpdateEarningReflectionDateByIdRequest $request
     * @param string $apiclientpublic
     * @return UpdateEarningReflectionDateByIdBody|array
     * @throws \Exception
     */
    public function updateEarningReflectionDateById(UpdateEarningReflectionDateByIdRequest $request)
    {
        if (!$request->validate()) {
            throw new \Exception('Validation failed: ' . json_encode($request->getErrors()));
        }

        $response = $this->client->put('api/paywall/marketplace/earning/reflection/id', $request->toApiArray())
            ->send();

        if ($response->isOk) {
            $baseResponse = new BaseResponse();
            $baseResponse->load($response->data, '');
            return $baseResponse->toResponse(UpdateEarningReflectionDateByIdBody::class);
        }

        throw new \yii\web\HttpException($response->statusCode, json_encode($response->data));
    }
    /**
     * Retry earning by Id
     * @param RetryEarningByIdRequest $request
     * @param string $apiclientpublic
     * @return RetryEarningByIdBody|array
     * @throws \Exception
     */
    public function retryEarningById(RetryEarningByIdRequest $request)
    {
        if (!$request->validate()) {
            throw new \Exception('Validation failed: ' . json_encode($request->getErrors()));
        }

        $response = $this->client->put('api/paywall/marketplace/earning/put/retry/product', $request->toApiArray())
            ->send();

        if ($response->isOk) {
            $baseResponse = new BaseResponse();
            $baseResponse->load($response->data, '');
            return $baseResponse->toResponse(RetryEarningByIdBody::class);
        }

        throw new \yii\web\HttpException($response->statusCode, json_encode($response->data));
    }
    /**
     * Get earnings by Member Id
     * @param GetEarningByMemberRequest $request
     * @param string $apiclientpublic
     * @return GetEarningByMemberBody|array
     * @throws \Exception
     */
    public function getEarningByMember(GetEarningByMemberRequest $request)
    {
        if (!$request->validate()) {
            throw new \Exception('Validation failed: ' . json_encode($request->getErrors()));
        }

        $response = $this->client->get('api/paywall/marketplace/report/earning/member', $request->toApiArray())
            ->send();

        if ($response->isOk) {
            $baseResponse = new BaseResponse();
            $baseResponse->load($response->data, '');
            return $baseResponse->toResponse(GetEarningByMemberBody::class);
        }

        throw new \yii\web\HttpException($response->statusCode, json_encode($response->data));
    }
    /**
     * Get debts by Product Id
     * @param GetDebtByProductRequest $request
     * @param string $apiclientpublic
     * @return GetDebtByProductBody|array
     * @throws \Exception
     */
    public function getDebtByProduct(GetDebtByProductRequest $request)
    {
        if (!$request->validate()) {
            throw new \Exception('Validation failed: ' . json_encode($request->getErrors()));
        }

        $response = $this->client->get('api/paywall/marketplace/report/debt/product', $request->toApiArray())
            ->send();

        if ($response->isOk) {
            $baseResponse = new BaseResponse();
            $baseResponse->load($response->data, '');
            return $baseResponse->toResponse(GetDebtByProductBody::class);
        }

        throw new \yii\web\HttpException($response->statusCode, json_encode($response->data));
    }
    /**
     * Get debts by Payment Id
     * @param GetDebtByPaymentRequest $request
     * @param string $apiclientpublic
     * @return GetDebtByPaymentBody|array
     * @throws \Exception
     */
    public function getDebtByPayment(GetDebtByPaymentRequest $request)
    {
        if (!$request->validate()) {
            throw new \Exception('Validation failed: ' . json_encode($request->getErrors()));
        }

        $response = $this->client->get('api/paywall/marketplace/report/debt/payment', $request->toApiArray())
            ->send();

        if ($response->isOk) {
            $baseResponse = new BaseResponse();
            $baseResponse->load($response->data, '');
            return $baseResponse->toResponse(GetDebtByPaymentBody::class);
        }

        throw new \yii\web\HttpException($response->statusCode, json_encode($response->data));
    }
    /**
     * Increase debt by Debt Id
     * @param DebtIncreaseByIdRequest $request
     * @param string $apiclientpublic
     * @return DebtIncreaseByIdBody|array
     * @throws \Exception
     */
    public function increaseDebtById(DebtIncreaseByIdRequest $request)
    {
        if (!$request->validate()) {
            throw new \Exception('Validation failed: ' . json_encode($request->getErrors()));
        }

        $response = $this->client->put('api/paywall/marketplace/debt/increase/id', $request->toApiArray())
            ->send();

        if ($response->isOk) {
            $baseResponse = new BaseResponse();
            $baseResponse->load($response->data, '');
            return $baseResponse->toResponse(DebtIncreaseByIdBody::class);
        }

        throw new \yii\web\HttpException($response->statusCode, json_encode($response->data));
    }
    /**
     * Decrease debt by Debt Id
     * @param DebtDecreaseByIdRequest $request
     * @param string $apiclientpublic
     * @return DebtDecreaseByIdBody|array
     * @throws \Exception
     */
    public function decreaseDebtById(DebtDecreaseByIdRequest $request)
    {
        if (!$request->validate()) {
            throw new \Exception('Validation failed: ' . json_encode($request->getErrors()));
        }

        $response = $this->client->put('api/paywall/marketplace/debt/decrease/id', $request->toApiArray())
            ->send();

        if ($response->isOk) {
            $baseResponse = new BaseResponse();
            $baseResponse->load($response->data, '');
            return $baseResponse->toResponse(DebtDecreaseByIdBody::class);
        }

        throw new \yii\web\HttpException($response->statusCode, json_encode($response->data));
    }
    /**
     * Delete debt by Id
     * @param DebtDeleteByIdRequest $request
     * @param string $apiclientpublic
     * @return DebtDeleteByIdBody|array
     * @throws \Exception
     */
    public function deleteDebtById(DebtDeleteByIdRequest $request)
    {
        if (!$request->validate()) {
            throw new \Exception('Validation failed: ' . json_encode($request->getErrors()));
        }

        $response = $this->client->delete('api/paywall/marketplace/debt/delete/id', $request->toApiArray())
            ->send();

        if ($response->isOk) {
            $baseResponse = new BaseResponse();
            $baseResponse->load($response->data, '');
            return $baseResponse->toResponse(DebtDeleteByIdBody::class);
        }

        throw new \yii\web\HttpException($response->statusCode, json_encode($response->data));
    }
    /**
     * Get pending manual trigger earnings
     * @param ManualTriggerPendingRequest $request
     * @param string $apiclientpublic
     * @return ManualTriggerPendingBody|array
     * @throws \Exception
     */
    public function getManualTriggerPending(
        ManualTriggerPendingRequest $request
    ) {
        if (!$request->validate()) {
            throw new \Exception('Validation failed: ' . json_encode($request->getErrors()));
        }

        $response = $this->client->get('api/paywall/marketplace/manual/trigger/pending', $request->toApiArray())
            ->send();

        if ($response->isOk) {
            $baseResponse = new BaseResponse();
            $baseResponse->load($response->data, '');
            return $baseResponse->toResponse(ManualTriggerPendingBody::class);
        }

        throw new \yii\web\HttpException($response->statusCode, json_encode($response->data));
    }
    /**
     * Start manual trigger payout order
     * @param ManualTriggerStartRequest $request
     * @param string $apiclientpublic
     * @return ManualTriggerStartBody|array
     * @throws \Exception
     */
    public function startManualTrigger(
        ManualTriggerStartRequest $request
    ) {
        if (!$request->validate()) {
            throw new \Exception('Validation failed: ' . json_encode($request->getErrors()));
        }

        $response = $this->client->post('api/paywall/marketplace/manual/trigger/start', $request->toApiArray())
            ->send();

        if ($response->isOk) {
            $baseResponse = new BaseResponse();
            $baseResponse->load($response->data, '');
            return $baseResponse->toResponse(ManualTriggerStartBody::class);
        }

        throw new \yii\web\HttpException($response->statusCode, json_encode($response->data));
    }
    /**
     * Inquiry manual trigger payout order by JobId
     * @param string $jobId
     * @param string $apiclientpublic
     * @return ManualTriggerInquiryBody|array
     * @throws \Exception
     */
    public function inquiryManualTrigger(
        string $jobId
    ) {
        $response = $this->client->get('api/paywall/marketplace/manual/trigger/inquiry', [
            'jobid' => $jobId,
        ])
            ->send();

        if ($response->isOk) {
            $baseResponse = new BaseResponse();
            $baseResponse->load($response->data, '');
            return $baseResponse->toResponse(ManualTriggerInquiryBody::class);
        }

        throw new \yii\web\HttpException($response->statusCode, json_encode($response->data));
    }
    /**
     * Restart a manual payout trigger by JobId
     * @param ManualTriggerRestartRequest $request
     * @param string $apiclientpublic
     * @return ManualTriggerRestartBody|array
     * @throws \Exception
     */
    public function restartManualTrigger(
        ManualTriggerRestartRequest $request
    ) {
        if (!$request->validate()) {
            throw new \Exception(json_encode($request->getErrors()));
        }

        $response = $this->client->post('api/paywall/marketplace/manual/trigger/restart', $request->toApiArray())
            ->send();

        if ($response->isOk) {
            $baseResponse = new BaseResponse();
            $baseResponse->load($response->data, '');
            return $baseResponse->toResponse(ManualTriggerRestartBody::class);
        }

        throw new \yii\web\HttpException($response->statusCode, json_encode($response->data));
    }
}