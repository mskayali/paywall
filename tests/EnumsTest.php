<?php

namespace mskayali\paywall\tests;

use PHPUnit\Framework\TestCase;
use mskayali\paywall\models\CurrencyCodeId;
use mskayali\paywall\models\PaymentTypeId;
use mskayali\paywall\models\MerchantTypeId;
use mskayali\paywall\models\CardBrandId;
use mskayali\paywall\models\PaymentStatusId;
use mskayali\paywall\models\RegionCountry;
use mskayali\paywall\models\PaymentProcessStatusId;
use mskayali\paywall\models\FeedbackType;

/**
 * Tests enum cases and fromName() lookups.
 */
class EnumsTest extends TestCase
{
    public function testCurrencyCodeIdValues(): void
    {
        $this->assertEquals(1, CurrencyCodeId::TRY->value);
        $this->assertEquals(2, CurrencyCodeId::USD->value);
        $this->assertEquals(3, CurrencyCodeId::EUR->value);
        $this->assertEquals(7, CurrencyCodeId::GBP->value);
    }

    public function testCurrencyCodeIdFromName(): void
    {
        $this->assertEquals(CurrencyCodeId::TRY, CurrencyCodeId::fromName('TRY'));
        $this->assertEquals(CurrencyCodeId::USD, CurrencyCodeId::fromName('usd'));
        $this->assertNull(CurrencyCodeId::fromName('INVALID'));
    }

    public function testPaymentTypeIdValues(): void
    {
        $this->assertEquals(1, PaymentTypeId::SALE->value);
        $this->assertEquals(2, PaymentTypeId::CANCELLATION->value);
        $this->assertEquals(3, PaymentTypeId::REFUND->value);
        $this->assertEquals(4, PaymentTypeId::UNKNOWN->value);
    }

    public function testMerchantTypeIdValues(): void
    {
        $this->assertEquals(1, MerchantTypeId::INDIVIDUAL->value);
        $this->assertEquals(2, MerchantTypeId::PERSONAL_COMPANY->value);
        $this->assertEquals(3, MerchantTypeId::CORPORATE_COMPANY->value);
    }

    public function testCardBrandIdValues(): void
    {
        $this->assertEquals(1, CardBrandId::VISA->value);
        $this->assertEquals(2, CardBrandId::MASTERCARD->value);
        $this->assertEquals(4, CardBrandId::TROY->value);
    }

    public function testCardBrandIdFromName(): void
    {
        $this->assertEquals(CardBrandId::VISA, CardBrandId::fromName('VISA'));
        $this->assertEquals(CardBrandId::MASTERCARD, CardBrandId::fromName('mastercard'));
        $this->assertNull(CardBrandId::fromName('NONEXISTENT'));
    }

    public function testPaymentStatusIdValues(): void
    {
        $this->assertEquals(1, PaymentStatusId::CREATED->value);
        $this->assertEquals(4, PaymentStatusId::SUCCESS->value);
        $this->assertEquals(5, PaymentStatusId::FAILED->value);
    }

    public function testRegionCountryValues(): void
    {
        $this->assertEquals(1, RegionCountry::TR->value);
        $this->assertEquals(2, RegionCountry::DE->value);
        $this->assertEquals(4, RegionCountry::US->value);
    }

    public function testPaymentProcessStatusIdValues(): void
    {
        $this->assertEquals(1, PaymentProcessStatusId::CREATED->value);
        $this->assertEquals(4, PaymentProcessStatusId::SUCCESS->value);
        $this->assertEquals(12, PaymentProcessStatusId::CANCELED->value);
    }

    public function testFeedbackTypeValues(): void
    {
        $this->assertEquals(1, FeedbackType::SUCCESSFUL_PAYMENT->value);
        $this->assertEquals(3, FeedbackType::REFUND->value);
        $this->assertEquals(5, FeedbackType::CANCELLATION->value);
    }
}
