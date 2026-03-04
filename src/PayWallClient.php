<?php

namespace mskayali\paywall;

use yii\httpclient\Client;
use yii\helpers\ArrayHelper;
use yii\helpers\Json;
use mskayali\paywall\services\BulkServices;
use mskayali\paywall\services\CartService;
use mskayali\paywall\services\CheckOutService;
use mskayali\paywall\services\ConnectionService;
use mskayali\paywall\services\LinkQRService;
use mskayali\paywall\services\MarketPlaceService;
use mskayali\paywall\services\MemberService;
use mskayali\paywall\services\PairService;
use mskayali\paywall\services\PaymentService;
use mskayali\paywall\services\PayOutService;
use mskayali\paywall\services\PaywallService;
use mskayali\paywall\services\ProductServeice;
use mskayali\paywall\services\ProviderService;
use mskayali\paywall\services\RecurringService;
use mskayali\paywall\services\TerminalService;
use mskayali\paywall\services\VPosService;

/**
 * PayWall API Client
 *
 * Main HTTP client for all PayWall API interactions.
 * Extends yii\httpclient\Client for Yii2 compatibility.
 *
 * Configuration can be set via Yii2 component config or constructor params:
 * - baseUrl: API base URL
 * - apikeypublic: API secret key (set via setApikeypublic())
 * - apiclientpublic: API client key (set via setApiclientpublic())
 * - merchantUID: Merchant unique ID (set via setMerchantUID())
 *
 * API Endpoints:
 * - Payment API: payment-api.paywall.com.tr
 * - Payment Private API (cancel/refund): payment-private-api.paywall.com.tr
 * - CardWall API: card-api.paywall.com.tr
 * - Member API: member-api.paywall.com.tr
 */
class PayWallClient extends Client
{
    public $baseUrl;
    private $apikeypublic;
    private $apiclientpublic;
    private $merchantUID;

    public function init()
    {
        parent::init();
    }

    public function getAuthHeaders()
    {
        if ($this->apikeypublic != null && $this->apiclientpublic != null) {
            return [
                'apikeypublic' => $this->apikeypublic,
                'apiclientpublic' => $this->apiclientpublic,
                'Content-Type' => 'application/json',
                'Accept' => 'application/json',
            ];
        }
        return [];
    }

    public function setApikeypublic($apikeypublic)
    {
        $this->apikeypublic = $apikeypublic;
    }
    public function setApiclientpublic($apiclientpublic)
    {
        $this->apiclientpublic = $apiclientpublic;
    }
    public function setMerchantUID($merchantUID)
    {
        $this->merchantUID = $merchantUID;
    }
    public function getMerchantUID()
    {
        return $this->merchantUID;
    }

    public function getBulkServices()
    {
        return new BulkServices(['client' => $this]);
    }
    public function getCartServices()
    {
        return new CartService(['client' => $this]);
    }
    public function getCheckOutServices()
    {
        return new CheckOutService(['client' => $this]);
    }
    public function getConnectionServices()
    {
        return new ConnectionService(['client' => $this]);
    }
    public function getLinkQRServices()
    {
        return new LinkQRService(['client' => $this]);
    }
    public function getMarketPlaceServices()
    {
        return new MarketPlaceService(['client' => $this]);
    }
    public function getMemberServices()
    {
        return new MemberService(['client' => $this]);
    }
    public function getPairServices()
    {
        return new PairService(['client' => $this]);
    }
    public function getPaymentServices()
    {
        return new PaymentService(['client' => $this]);
    }
    public function getPayOutService()
    {
        return new PayOutService(['client' => $this]);
    }
    public function getPaywallServices()
    {
        return new PaywallService(['client' => $this]);
    }
    public function getProductServeices()
    {
        return new ProductServeice(['client' => $this]);
    }
    public function getProviderServices()
    {
        return new ProviderService(['client' => $this]);
    }
    public function getRecurringServices()
    {
        return new RecurringService(['client' => $this]);
    }
    public function getTerminalServices()
    {
        return new TerminalService(['client' => $this]);
    }
    public function getVPosServices()
    {
        return new VPosService(['client' => $this]);
    }

    protected function getUrl($url): string
    {
        return rtrim($this->baseUrl . $url, '/');
    }
    // Create request shortcut methods :

    /**
     * Creates 'GET' request.
     * @param array|string $url target URL.
     * @param array|string $data if array - request data, otherwise - request content.
     * @param array $headers request headers.
     * @param array $options request options.
     * @return Request request instance.
     */
    public function get($url, $data = null, $headers = [], $options = [])
    {
        return $this->createRequestShortcut('GET', $this->getUrl($url), !is_string($data) ? Json::encode($data) : $data, ArrayHelper::merge($headers, $this->getAuthHeaders()), $options);
    }

    /**
     * Creates 'POST' request.
     * @param array|string $url target URL.
     * @param array|string $data if array - request data, otherwise - request content.
     * @param array $headers request headers.
     * @param array $options request options.
     * @return Request request instance.
     */
    public function post($url, $data = null, $headers = [], $options = [])
    {
        return $this->createRequestShortcut('POST', $this->getUrl($url), !is_string($data) ? Json::encode($data) : $data, ArrayHelper::merge($headers, $this->getAuthHeaders()), $options);
    }

    /**
     * Creates 'PUT' request.
     * @param array|string $url target URL.
     * @param array|string $data if array - request data, otherwise - request content.
     * @param array $headers request headers.
     * @param array $options request options.
     * @return Request request instance.
     */
    public function put($url, $data = null, $headers = [], $options = [])
    {
        return $this->createRequestShortcut('PUT', $this->getUrl($url), !is_string($data) ? Json::encode($data) : $data, ArrayHelper::merge($headers, $this->getAuthHeaders()), $options);
    }

    /**
     * Creates 'PATCH' request.
     * @param array|string $url target URL.
     * @param array|string $data if array - request data, otherwise - request content.
     * @param array $headers request headers.
     * @param array $options request options.
     * @return Request request instance.
     */
    public function patch($url, $data = null, $headers = [], $options = [])
    {
        return $this->createRequestShortcut('PATCH', $this->getUrl($url), !is_string($data) ? Json::encode($data) : $data, ArrayHelper::merge($headers, $this->getAuthHeaders()), $options);
    }

    /**
     * Creates 'DELETE' request.
     * @param array|string $url target URL.
     * @param array|string $data if array - request data, otherwise - request content.
     * @param array $headers request headers.
     * @param array $options request options.
     * @return Request request instance.
     */
    public function delete($url, $data = null, $headers = [], $options = [])
    {
        return $this->createRequestShortcut('DELETE', $this->getUrl($url), !is_string($data) ? Json::encode($data) : $data, ArrayHelper::merge($headers, $this->getAuthHeaders()), $options);
    }

    /**
     * Creates 'HEAD' request.
     * @param array|string $url target URL.
     * @param array $headers request headers.
     * @param array $options request options.
     * @return Request request instance.
     */
    public function head($url, $headers = [], $options = [])
    {
        return $this->createRequestShortcut('HEAD', $this->getUrl($url), null, $headers, $options);
    }

    /**
     * Creates 'OPTIONS' request.
     * @param array|string $url target URL.
     * @param array $options request options.
     * @return Request request instance.
     */
    public function options($url, $options = [])
    {
        return $this->createRequestShortcut('OPTIONS', $this->getUrl($url), null, [], $options);
    }
}
