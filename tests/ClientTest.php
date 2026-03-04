<?php

namespace mskayali\paywall\tests;

use PHPUnit\Framework\TestCase;
use mskayali\paywall\PayWallClient;

/**
 * Tests PayWallClient configuration, auth headers, and service getters.
 */
class ClientTest extends TestCase
{
    private function createClient(array $config = []): PayWallClient
    {
        return new PayWallClient(array_merge([
            'baseUrl' => 'https://test-payment-api.itspaywall.com',
        ], $config));
    }

    public function testBaseUrlCanBeSet(): void
    {
        $client = $this->createClient(['baseUrl' => 'https://custom.api.com']);
        $this->assertEquals('https://custom.api.com', $client->baseUrl);
    }

    public function testAuthHeadersEmptyWhenNoKeys(): void
    {
        $client = $this->createClient();
        $this->assertEmpty($client->getAuthHeaders());
    }

    public function testAuthHeadersReturnedWhenKeysSet(): void
    {
        $client = $this->createClient();
        $client->setApikeypublic('secret-key');
        $client->setApiclientpublic('client-key');

        $headers = $client->getAuthHeaders();
        $this->assertArrayHasKey('apikeypublic', $headers);
        $this->assertArrayHasKey('apiclientpublic', $headers);
        $this->assertEquals('secret-key', $headers['apikeypublic']);
        $this->assertEquals('client-key', $headers['apiclientpublic']);
        $this->assertEquals('application/json', $headers['Content-Type']);
        $this->assertEquals('application/json', $headers['Accept']);
    }

    public function testMerchantUIDGetterSetter(): void
    {
        $client = $this->createClient();
        $client->setMerchantUID('MERCHANT-123');
        $this->assertEquals('MERCHANT-123', $client->getMerchantUID());
    }

    /**
     * @dataProvider serviceGetterProvider
     */
    public function testServiceGetterReturnsCorrectType(string $method, string $expectedClass): void
    {
        $client = $this->createClient();
        $service = $client->$method();
        $this->assertInstanceOf($expectedClass, $service);
    }

    public static function serviceGetterProvider(): array
    {
        return [
            'BulkServices' => ['getBulkServices', \mskayali\paywall\services\BulkServices::class],
            'CartService' => ['getCartServices', \mskayali\paywall\services\CartService::class],
            'CheckOutService' => ['getCheckOutServices', \mskayali\paywall\services\CheckOutService::class],
            'ConnectionService' => ['getConnectionServices', \mskayali\paywall\services\ConnectionService::class],
            'LinkQRService' => ['getLinkQRServices', \mskayali\paywall\services\LinkQRService::class],
            'MarketPlaceService' => ['getMarketPlaceServices', \mskayali\paywall\services\MarketPlaceService::class],
            'MemberService' => ['getMemberServices', \mskayali\paywall\services\MemberService::class],
            'PairService' => ['getPairServices', \mskayali\paywall\services\PairService::class],
            'PaymentService' => ['getPaymentServices', \mskayali\paywall\services\PaymentService::class],
            'PayOutService' => ['getPayOutService', \mskayali\paywall\services\PayOutService::class],
            'PaywallService' => ['getPaywallServices', \mskayali\paywall\services\PaywallService::class],
            'ProductServeice' => ['getProductServeices', \mskayali\paywall\services\ProductServeice::class],
            'ProviderService' => ['getProviderServices', \mskayali\paywall\services\ProviderService::class],
            'RecurringService' => ['getRecurringServices', \mskayali\paywall\services\RecurringService::class],
            'TerminalService' => ['getTerminalServices', \mskayali\paywall\services\TerminalService::class],
            'VPosService' => ['getVPosServices', \mskayali\paywall\services\VPosService::class],
        ];
    }
}
