<?php

namespace mskayali\paywall\services;

use mskayali\paywall\models\BaseResponse;
use mskayali\paywall\models\ProductCargoCostBody;
use mskayali\paywall\models\ProductCargoCostCreateBody;
use mskayali\paywall\models\ProductCargoCostCreateRequest;
use mskayali\paywall\models\ProductCargoCostRequest;
use mskayali\paywall\models\ProductDiscountBody;
use mskayali\paywall\models\ProductDiscountCreateBody;
use mskayali\paywall\models\ProductDiscountCreateRequest;
use mskayali\paywall\models\ProductDiscountRequest;
use mskayali\paywall\models\ProductListItem;
use mskayali\paywall\models\ProductListRequest;
use mskayali\paywall\models\ProductMemberEarningDecreaseBody;
use mskayali\paywall\models\ProductMemberEarningDecreaseRequest;
use mskayali\paywall\models\ProductMemberEarningIncreaseBody;
use mskayali\paywall\models\ProductMemberEarningIncreaseRequest;
use yii\base\Component;
use yii\base\InvalidConfigException;
use yii\helpers\Json;



class ProductServeice extends Component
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
     * Get Product List by PaymentId
     * @param ProductListRequest $request
     * @return ProductListItem[]|array
     * @throws \Exception
     */
    public function getProductList(ProductListRequest $request): ProductListItem|array
    {
        if (!$request->validate()) {
            throw new \Exception('Validation failed: ' . json_encode($request->getErrors()));
        }

        $response = $this->client->get('api/paywall/product', $request->toApiArray())
            ->send();

        if ($response->isOk) {
            $baseResponse = new BaseResponse();
            $baseResponse->load($response->data, '');

            return $baseResponse->toResponse(ProductListItem::class, true);
        }

        throw new \yii\web\HttpException($response->statusCode, json_encode($response->data));
    }

    /**
     * Get Cargo Cost of a Product
     * @param ProductCargoCostRequest $request
     * @return ProductCargoCostBody|array
     * @throws \Exception
     */
    public function getProductCargoCost(ProductCargoCostRequest $request)
    {
        if (!$request->validate()) {
            throw new \Exception('Validation failed: ' . json_encode($request->getErrors()));
        }

        $response = $this->client->get('api/paywall/product/cargocost', $request->toApiArray())
            ->send();

        if ($response->isOk) {
            $baseResponse = new BaseResponse();
            $baseResponse->load($response->data, '');
            return $baseResponse->toResponse(ProductCargoCostBody::class);
        }

        throw new \yii\web\HttpException($response->statusCode, json_encode($response->data));
    }
    /**
     * Create Product Cargo Cost
     * @param ProductCargoCostCreateRequest $request
     * @return ProductCargoCostCreateBody|array
     * @throws \Exception
     */
    public function createProductCargoCost(ProductCargoCostCreateRequest $request)
    {
        if (!$request->validate()) {
            throw new \Exception('Validation failed: ' . json_encode($request->getErrors()));
        }

        $response = $this->client->post('api/paywall/product/cargocost', $request->toApiArray())
            ->send();

        if ($response->isOk) {
            $baseResponse = new BaseResponse();
            $baseResponse->load($response->data, '');
            return $baseResponse->toResponse(ProductCargoCostCreateBody::class);
        }

        throw new \yii\web\HttpException($response->statusCode, json_encode($response->data));
    }
    /**
     * Get Product Discount Info
     * @param ProductDiscountRequest $request
     * @return ProductDiscountBody|array
     * @throws \Exception
     */
    public function getProductDiscount(ProductDiscountRequest $request): ProductDiscountBody|array
    {
        if (!$request->validate()) {
            throw new \Exception('Validation failed: ' . json_encode($request->getErrors()));
        }

        $response = $this->client->get('api/paywall/product/discount', $request->toApiArray())
            ->send();

        if ($response->isOk) {
            $baseResponse = new BaseResponse();
            $baseResponse->load($response->data, '');
            return $baseResponse->toResponse(ProductDiscountBody::class);
        }

        throw new \yii\web\HttpException($response->statusCode, json_encode($response->data));
    }
    /**
     * Create Product Discount
     * @param ProductDiscountCreateRequest $request
     * @return ProductDiscountCreateBody|array
     * @throws \Exception
     */
    public function createProductDiscount(ProductDiscountCreateRequest $request): ProductDiscountCreateBody|array
    {
        if (!$request->validate()) {
            throw new \Exception('Validation failed: ' . json_encode($request->getErrors()));
        }

        $response = $this->client->post('api/paywall/product/discount', $request->toApiArray())
            ->send();

        if ($response->isOk) {
            $baseResponse = new BaseResponse();
            $baseResponse->load($response->data, '');
            return $baseResponse->toResponse(ProductDiscountCreateBody::class);
        }

        throw new \yii\web\HttpException($response->statusCode, json_encode($response->data));
    }
    /**
     * Increase Member Earning for Product
     * @param ProductMemberEarningIncreaseRequest $request
     * @return ProductMemberEarningIncreaseBody|array
     * @throws \Exception
     */
    public function increaseProductMemberEarning(ProductMemberEarningIncreaseRequest $request): ProductMemberEarningIncreaseBody|array
    {
        if (!$request->validate()) {
            throw new \Exception('Validation failed: ' . json_encode($request->getErrors()));
        }

        $response = $this->client->put('api/paywall/product/member/earning/increase', $request->toApiArray())
            ->send();

        if ($response->isOk) {
            $baseResponse = new BaseResponse();
            $baseResponse->load($response->data, '');
            return $baseResponse->toResponse(ProductMemberEarningIncreaseBody::class);
        }

        throw new \yii\web\HttpException($response->statusCode, json_encode($response->data));
    }
    /**
     * Decrease Member Earning for Product
     * @param ProductMemberEarningDecreaseRequest $request
     * @return ProductMemberEarningDecreaseBody|array
     * @throws \Exception
     */
    public function decreaseProductMemberEarning(ProductMemberEarningDecreaseRequest $request): ProductMemberEarningDecreaseBody|array
    {
        if (!$request->validate()) {
            throw new \Exception('Validation failed: ' . json_encode($request->getErrors()));
        }

        $response = $this->client->put('api/paywall/product/member/earning/decrease', $request->toApiArray())
            ->send();

        if ($response->isOk) {
            $baseResponse = new BaseResponse();
            $baseResponse->load($response->data, '');
            return $baseResponse->toResponse(ProductMemberEarningDecreaseBody::class);
        }

        throw new \yii\web\HttpException($response->statusCode, json_encode($response->data));
    }
}