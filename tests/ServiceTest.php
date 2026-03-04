<?php

namespace mskayali\paywall\tests;

use PHPUnit\Framework\TestCase;
use mskayali\paywall\PayWallClient;

/**
 * Tests that all services initialize correctly and key methods exist.
 */
class ServiceTest extends TestCase
{
    private PayWallClient $client;

    protected function setUp(): void
    {
        $this->client = new PayWallClient([
            'baseUrl' => 'https://test-payment-api.itspaywall.com',
        ]);
    }

    public function testPaymentServiceMethods(): void
    {
        $service = $this->client->getPaymentServices();
        $this->assertTrue(method_exists($service, 'asyncSale'));
        $this->assertTrue(method_exists($service, 'asyncCancel'));
        $this->assertTrue(method_exists($service, 'getPaymentList'));
        $this->assertTrue(method_exists($service, 'getPaymentInquiry'));
        $this->assertTrue(method_exists($service, 'refundPayment'));
        $this->assertTrue(method_exists($service, 'cancelPayment'));
        $this->assertTrue(method_exists($service, 'start3DPayment'));
        $this->assertTrue(method_exists($service, 'getInstallments'));
        $this->assertTrue(method_exists($service, 'getBinInquiry'));
        $this->assertTrue(method_exists($service, 'startDirectPayment'));
        $this->assertTrue(method_exists($service, 'revertPayment'));
    }

    public function testMemberServiceMethods(): void
    {
        $service = $this->client->getMemberServices();
        $this->assertTrue(method_exists($service, 'createMember'));
        $this->assertTrue(method_exists($service, 'searchMember'));
        $this->assertTrue(method_exists($service, 'updateMember'));
        $this->assertTrue(method_exists($service, 'deleteMember'));
        $this->assertTrue(method_exists($service, 'listMembers'));
    }

    public function testCheckOutServiceMethods(): void
    {
        $service = $this->client->getCheckOutServices();
        $this->assertTrue(method_exists($service, 'createCheckoutPage'));
        $this->assertTrue(method_exists($service, 'inquiryCheckoutPage'));
    }

    public function testRecurringServiceMethods(): void
    {
        $service = $this->client->getRecurringServices();
        $this->assertTrue(method_exists($service, 'createRecurring'));
        $this->assertTrue(method_exists($service, 'updateRecurring'));
        $this->assertTrue(method_exists($service, 'queryRecurring'));
        $this->assertTrue(method_exists($service, 'unsubscribeRecurring'));
        $this->assertTrue(method_exists($service, 'deleteRecurring'));
    }

    public function testBulkServiceMethods(): void
    {
        $service = $this->client->getBulkServices();
        $this->assertTrue(method_exists($service, 'startStormPayment'));
        $this->assertTrue(method_exists($service, 'startTsunamiPayment'));
        $this->assertTrue(method_exists($service, 'cancelBulkPayment'));
    }

    public function testCartServiceMethods(): void
    {
        $service = $this->client->getCartServices();
        $this->assertTrue(method_exists($service, 'saveCard'));
        $this->assertTrue(method_exists($service, 'listCards'));
        $this->assertTrue(method_exists($service, 'deleteCard'));
        $this->assertTrue(method_exists($service, 'updateCard'));
    }

    public function testAllServicesHaveClientProperty(): void
    {
        $services = [
            $this->client->getPaymentServices(),
            $this->client->getMemberServices(),
            $this->client->getCheckOutServices(),
            $this->client->getRecurringServices(),
            $this->client->getBulkServices(),
            $this->client->getCartServices(),
            $this->client->getConnectionServices(),
            $this->client->getLinkQRServices(),
            $this->client->getMarketPlaceServices(),
            $this->client->getPairServices(),
            $this->client->getPayOutService(),
            $this->client->getPaywallServices(),
            $this->client->getProductServeices(),
            $this->client->getProviderServices(),
            $this->client->getTerminalServices(),
            $this->client->getVPosServices(),
        ];

        foreach ($services as $service) {
            $this->assertSame(
                $this->client,
                $service->client,
                get_class($service) . ' should have client property set'
            );
        }
    }
}
