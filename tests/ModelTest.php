<?php

namespace mskayali\paywall\tests;

use PHPUnit\Framework\TestCase;
use mskayali\paywall\models\Member;
use mskayali\paywall\models\BankAccount;
use mskayali\paywall\models\ValueDate;
use mskayali\paywall\models\MerchantTypeId;
use mskayali\paywall\models\PaymentAsyncSaleRequest;
use mskayali\paywall\models\CheckoutGenerateRequest;

/**
 * Tests key model validation rules and toApiArray().
 */
class ModelTest extends TestCase
{
    public function testMemberValidationRequiredFields(): void
    {
        $member = new Member();
        $this->assertFalse($member->validate());
        $errors = $member->getErrors();
        $this->assertArrayHasKey('IsSubMerchant', $errors);
        $this->assertArrayHasKey('MemberExternalId', $errors);
        $this->assertArrayHasKey('MemberName', $errors);
        $this->assertArrayHasKey('MemberEmail', $errors);
    }

    public function testMemberToApiArray(): void
    {
        $member = new Member();
        $member->IsSubMerchant = true;
        $member->MemberType = MerchantTypeId::INDIVIDUAL;
        $member->MemberExternalId = 'EXT-001';
        $member->MemberName = 'Test User';
        $member->MemberTitle = 'Test Title';
        $member->MemberEmail = 'test@example.com';
        $member->MemberPhone = '5551234567';
        $member->MemberAddress = '123 Test St';
        $member->ContactName = 'John';
        $member->ContactLastname = 'Doe';

        $arr = $member->toApiArray();
        $this->assertIsArray($arr);
        $this->assertTrue($arr['IsSubMerchant']);
        $this->assertEquals('EXT-001', $arr['MemberExternalId']);
        $this->assertEquals('test@example.com', $arr['MemberEmail']);
        $this->assertEquals(MerchantTypeId::INDIVIDUAL->value, $arr['MemberType']);
    }

    public function testMemberLoadWithBankAccounts(): void
    {
        $member = new Member();
        $member->load([
            'IsSubMerchant' => false,
            'MemberExternalId' => 'EXT-002',
            'MemberName' => 'Test',
            'MemberTitle' => 'Test T.',
            'MemberEmail' => 'test@test.com',
            'MemberPhone' => '5559876543',
            'MemberAddress' => 'Addr',
            'ContactName' => 'Jane',
            'ContactLastname' => 'Doe',
            'BankAccounts' => [
                ['CurrencyId' => 1, 'Title' => 'Test', 'Iban' => 'TR370006400012345678987654'],
            ],
        ], '');

        $this->assertCount(1, $member->BankAccounts);
        $this->assertInstanceOf(BankAccount::class, $member->BankAccounts[0]);
    }

    public function testBankAccountToApiArray(): void
    {
        $ba = new BankAccount();
        $ba->CurrencyId = 1;
        $ba->Title = 'Account Title';
        $ba->Iban = 'TR370006400012345678987654';

        $arr = $ba->toApiArray();
        $this->assertIsArray($arr);
        $this->assertEquals(1, $arr['CurrencyId']);
        $this->assertEquals('Account Title', $arr['Title']);
    }

    public function testValueDateToApiArray(): void
    {
        $vd = new ValueDate();
        $vd->CalculationType = 1;
        $vd->CalculationValue = 10;
        $vd->Commission = 15.5;

        $arr = $vd->toApiArray();
        $this->assertIsArray($arr);
        $this->assertEquals(1, $arr['CalculationType']);
        $this->assertEquals(10, $arr['CalculationValue']);
        $this->assertEquals(15.5, $arr['Commission']);
    }

    public function testMemberValidateTurkishIdentityNumber(): void
    {
        // Valid TC number
        $this->assertTrue(Member::validateTurkishIdentityNumber('11111111110'));
        // Invalid TC number (wrong length)
        $this->assertFalse(Member::validateTurkishIdentityNumber('1234'));
        // Invalid TC number (starts with 0)
        $this->assertFalse(Member::validateTurkishIdentityNumber('01234567890'));
    }

    public function testPaymentAsyncSaleRequestExists(): void
    {
        $request = new PaymentAsyncSaleRequest();
        $this->assertInstanceOf(PaymentAsyncSaleRequest::class, $request);
        $this->assertFalse($request->validate());
    }

    public function testCheckoutGenerateRequestExists(): void
    {
        $request = new CheckoutGenerateRequest();
        $this->assertInstanceOf(CheckoutGenerateRequest::class, $request);
    }
}
