<?php

namespace mskayali\paywall\tests;

use PHPUnit\Framework\TestCase;

/**
 * Verifies PSR-4 autoloading for all classes in the package.
 */
class AutoloadTest extends TestCase
{
    /**
     * @dataProvider classProvider
     */
    public function testClassAutoloads(string $class): void
    {
        $this->assertTrue(
            class_exists($class) || interface_exists($class) || enum_exists($class),
            "Class/Enum {$class} should be autoloadable via PSR-4."
        );
    }

    public static function classProvider(): array
    {
        $classes = [
            // Client
            'mskayali\paywall\PayWallClient',

            // Models
            'mskayali\paywall\models\BaseResponse',
            'mskayali\paywall\models\Member',
            'mskayali\paywall\models\BankAccount',
            'mskayali\paywall\models\ValueDate',
            'mskayali\paywall\models\Card',
            'mskayali\paywall\models\CardDetails',
            'mskayali\paywall\models\Customer',
            'mskayali\paywall\models\Product',
            'mskayali\paywall\models\PaymentDetail',
            'mskayali\paywall\models\PaymentAsyncSaleRequest',
            'mskayali\paywall\models\PaymentAsyncSaleBody',
            'mskayali\paywall\models\PaymentAsyncCancelRequest',
            'mskayali\paywall\models\PaymentAsyncCancelBody',
            'mskayali\paywall\models\PaymentListRequest',
            'mskayali\paywall\models\PaymentListBody',
            'mskayali\paywall\models\PaymentListItem',
            'mskayali\paywall\models\ThreeDPaymentRequest',
            'mskayali\paywall\models\ThreeDPaymentResponseBody',
            'mskayali\paywall\models\InstallmentRequest',
            'mskayali\paywall\models\InstallmentResponseBody',
            'mskayali\paywall\models\RefundRequest',
            'mskayali\paywall\models\RefundResponse',
            'mskayali\paywall\models\CancelPaymentRequest',
            'mskayali\paywall\models\CancelPaymentResponse',
            'mskayali\paywall\models\CheckoutGenerateRequest',
            'mskayali\paywall\models\CheckoutGenerateBody',
            'mskayali\paywall\models\CheckoutInquiryRequest',
            'mskayali\paywall\models\CheckoutInquiryBody',
            'mskayali\paywall\models\RecurringCreateRequest',
            'mskayali\paywall\models\RecurringCreateResponse',
            'mskayali\paywall\models\StormRequest',
            'mskayali\paywall\models\TempTokenRequest',
            'mskayali\paywall\models\TempTokenBody',
            'mskayali\paywall\models\ConnectionCreateRequest',
            'mskayali\paywall\models\ConnectionItem',
            'mskayali\paywall\models\CardSaveRequest',
            'mskayali\paywall\models\CardListRequest',
            'mskayali\paywall\models\CardDeleteRequest',
            'mskayali\paywall\models\PayoutIbanRequest',
            'mskayali\paywall\models\PayoutMemberRequest',
            'mskayali\paywall\models\PayoutAccountRequest',
            'mskayali\paywall\models\MarketPlace',
            'mskayali\paywall\models\Partner',
            'mskayali\paywall\models\Payout',

            // Enums (all as individual enum declarations in Enums.php)
            'mskayali\paywall\models\CurrencyCodeId',
            'mskayali\paywall\models\SubscriptionType',
            'mskayali\paywall\models\RecurringPeriodType',
            'mskayali\paywall\models\PaymentStatusId',
            'mskayali\paywall\models\PaymentTypeId',
            'mskayali\paywall\models\MerchantTypeId',
            'mskayali\paywall\models\CardBrandId',
            'mskayali\paywall\models\CardTypeId',
            'mskayali\paywall\models\CustomerType',
            'mskayali\paywall\models\RegionCountry',
            'mskayali\paywall\models\ShippingTypeId',
            'mskayali\paywall\models\FeedbackType',
            'mskayali\paywall\models\PaymentProcessStatusId',
            'mskayali\paywall\models\PaymentMethodProcessId',

            // Services
            'mskayali\paywall\services\BulkServices',
            'mskayali\paywall\services\CartService',
            'mskayali\paywall\services\CheckOutService',
            'mskayali\paywall\services\ConnectionService',
            'mskayali\paywall\services\LinkQRService',
            'mskayali\paywall\services\MarketPlaceService',
            'mskayali\paywall\services\MemberService',
            'mskayali\paywall\services\PairService',
            'mskayali\paywall\services\PaymentService',
            'mskayali\paywall\services\PayOutService',
            'mskayali\paywall\services\PaywallService',
            'mskayali\paywall\services\ProductServeice',
            'mskayali\paywall\services\ProviderService',
            'mskayali\paywall\services\RecurringService',
            'mskayali\paywall\services\TerminalService',
            'mskayali\paywall\services\VPosService',
        ];

        $out = [];
        foreach ($classes as $c) {
            $out[$c] = [$c];
        }
        return $out;
    }
}
