<?php

/**
 * PayWall SDK — All Services Example
 *
 * Demonstrates how to use each of the 16 services
 * provided by the mskayali/paywall package.
 *
 * Usage: php examples/all_services.php
 */

require_once __DIR__ . '/../vendor/autoload.php';

// Initialize Yii2 console app (required for Yii2 components)
new \yii\console\Application([
    'id' => 'paywall-example',
    'basePath' => __DIR__,
]);

use mskayali\paywall\PayWallClient;
use mskayali\paywall\models\{
    Member,
    BankAccount,
    ValueDate,
    PaymentAsyncSaleRequest,
    ThreeDPaymentRequest,
    CheckoutGenerateRequest,
    CheckoutInquiryRequest,
    RecurringCreateRequest,
    StormRequest,
    StormCustomer,
    StormPayment,
    StormCard,
    StormProduct,
    CardSaveRequest,
    Card,
    LinkQrGenerateRequest,
    PayoutIbanRequest,
    PayoutIbanData,
    PayoutMemberRequest,
    PayoutMemberData,
    ConnectionCreateRequest,
    PairSyncRequest,
    TempTokenRequest,
    TempCardRequest,
    InstallmentRequest,
};
use mskayali\paywall\models\CurrencyCodeId;
use mskayali\paywall\models\MerchantTypeId;
use mskayali\paywall\models\SubscriptionType;
use mskayali\paywall\models\RecurringPeriodType;

// ─────────────────────────────────────────────
//  1. Create client
// ─────────────────────────────────────────────
$client = new PayWallClient([
    'baseUrl' => 'https://test-payment-api.itspaywall.com',
]);
$client->setApikeypublic('YOUR_SECRET_KEY');
$client->setApiclientpublic('YOUR_API_KEY');
$client->setMerchantUID('YOUR_MERCHANT_UID');

echo "PayWall client initialized.\n\n";

// ─────────────────────────────────────────────
//  2. PaymentService — Direct Payment (3D)
// ─────────────────────────────────────────────
echo "=== PaymentService: 3D Payment ===\n";
$paymentService = $client->getPaymentServices();

$threeDRequest = new ThreeDPaymentRequest();
$threeDRequest->load([
    'MerchantUniqueCode' => 'ORDER-' . uniqid(),
    'Amount' => 100.00,
    'CurrencyId' => CurrencyCodeId::TRY->value,
    'InstallmentCount' => 1,
    'CardHolderName' => 'John Doe',
    'CardNo' => '4111111111111111',
    'CardExpireMonth' => '12',
    'CardExpireYear' => '2028',
    'Cvv' => '123',
    'Language' => 'tr',
    'SuccessUrl' => 'https://example.com/success',
    'FailUrl' => 'https://example.com/fail',
], '');
// $response = $paymentService->start3DPayment($threeDRequest);
echo "3D payment request prepared for 100.00 TRY\n\n";

// ─────────────────────────────────────────────
//  3. PaymentService — Installment Inquiry
// ─────────────────────────────────────────────
echo "=== PaymentService: Installment Inquiry ===\n";
$installmentReq = new InstallmentRequest();
$installmentReq->load([
    'BinNumber' => '411111',
    'Amount' => 500.00,
    'CurrencyId' => CurrencyCodeId::TRY->value,
], '');
// $installments = $paymentService->getInstallments($installmentReq);
echo "Installment inquiry prepared for BIN 411111\n\n";

// ─────────────────────────────────────────────
//  4. PaymentService — Cancel / Refund
// ─────────────────────────────────────────────
echo "=== PaymentService: Cancel & Refund ===\n";
// Cancel/Refund via UniqueCode
// $result = $paymentService->revertPayment(
//     uniqueCode: 'PAYWALL-GUID-123',
//     merchantUniqueCode: null,
//     amount: 0  // 0 = full refund; partial = specific amount
// );
echo "Cancel/Refund example (commented — requires real UniqueCode)\n\n";

// ─────────────────────────────────────────────
//  5. MemberService — Create / Search / Update
// ─────────────────────────────────────────────
echo "=== MemberService ===\n";
$memberService = $client->getMemberServices();

$member = new Member();
$member->IsSubMerchant = true;
$member->MemberType = MerchantTypeId::INDIVIDUAL;
$member->MemberExternalId = 'EXT-' . uniqid();
$member->MemberName = 'Test User';
$member->MemberTitle = 'Test Title';
$member->MemberTaxOffice = '';
$member->MemberTaxNumber = '';
$member->MemberIdentityNumber = '11111111110';
$member->MemberEmail = 'test@example.com';
$member->MemberPhone = '5551234567';
$member->MemberAddress = '123 Test Street, Istanbul';
$member->ContactName = 'John';
$member->ContactLastname = 'Doe';

$bankAccount = new BankAccount();
$bankAccount->CurrencyId = CurrencyCodeId::TRY->value;
$bankAccount->Title = 'Primary Account';
$bankAccount->Iban = 'TR370006400012345678987654';
$member->BankAccounts = [$bankAccount];
// $result = $memberService->createMember($member);
echo "Member create request prepared\n\n";

// ─────────────────────────────────────────────
//  6. CheckOutService — Generate Checkout Page
// ─────────────────────────────────────────────
echo "=== CheckOutService ===\n";
$checkoutService = $client->getCheckOutServices();

$checkoutReq = new CheckoutGenerateRequest();
$checkoutReq->load([
    'MerchantUniqueCode' => 'CHECKOUT-' . uniqid(),
    'Amount' => 250.00,
    'CurrencyId' => CurrencyCodeId::TRY->value,
    'SuccessUrl' => 'https://example.com/checkout/success',
    'FailUrl' => 'https://example.com/checkout/fail',
], '');
// $result = $checkoutService->createCheckoutPage($checkoutReq);
echo "Checkout page request prepared for 250.00 TRY\n\n";

// ─────────────────────────────────────────────
//  7. RecurringService — Create Subscription
// ─────────────────────────────────────────────
echo "=== RecurringService ===\n";
$recurringService = $client->getRecurringServices();

$recurringReq = new RecurringCreateRequest();
$recurringReq->load([
    'SubscriptionMerchantCode' => 'SUB-' . uniqid(),
    'Amount' => 49.99,
    'CurrencyId' => CurrencyCodeId::TRY->value,
    'SubscriptionType' => SubscriptionType::UNLIMITED->value,
    'RecurringPeriodType' => RecurringPeriodType::MONTHLY->value,
    'SuccessUrl' => 'https://example.com/subscription/success',
    'FailUrl' => 'https://example.com/subscription/fail',
], '');
// $result = $recurringService->createRecurring($recurringReq);
echo "Recurring subscription request prepared (49.99 TRY / monthly)\n\n";

// ─────────────────────────────────────────────
//  8. CartService — Save / List / Delete Cards
// ─────────────────────────────────────────────
echo "=== CartService ===\n";
$cartService = $client->getCartServices();

$cardSaveReq = new CardSaveRequest();
$cardSaveReq->RelationalId1 = 'USER-123';
$card = new Card();
$card->load([
    'CardHolderName' => 'John Doe',
    'CardNo' => '4111111111111111',
    'CardExpireMonth' => '12',
    'CardExpireYear' => '2028',
    'Cvv' => '123',
], '');
$cardSaveReq->Card = $card;
// $result = $cartService->saveCard($cardSaveReq);
echo "Card save request prepared\n\n";

// ─────────────────────────────────────────────
//  9. BulkServices — Storm Payment
// ─────────────────────────────────────────────
echo "=== BulkServices ===\n";
$bulkService = $client->getBulkServices();

$stormReq = new StormRequest();
$stormReq->load([
    'MerchantUniqueCode' => 'STORM-' . uniqid(),
    'CurrencyId' => CurrencyCodeId::TRY->value,
], '');
// $result = $bulkService->startStormPayment($stormReq);
echo "Storm bulk payment request prepared\n\n";

// ─────────────────────────────────────────────
// 10. PayOutService — IBAN Payout
// ─────────────────────────────────────────────
echo "=== PayOutService ===\n";
$payoutService = $client->getPayOutService();

$payoutReq = new PayoutIbanRequest();
$payoutReq->load([
    'MerchantUniqueCode' => 'PAYOUT-' . uniqid(),
    'Amount' => 500.00,
    'CurrencyId' => CurrencyCodeId::TRY->value,
    'Iban' => 'TR370006400012345678987654',
    'ReceiverName' => 'Jane Doe',
    'Description' => 'Test payout',
], '');
// $result = $payoutService->sendPayoutToIban($payoutReq);
echo "IBAN payout request prepared for 500.00 TRY\n\n";

// ─────────────────────────────────────────────
// 11. LinkQRService — Generate Payment Link
// ─────────────────────────────────────────────
echo "=== LinkQRService ===\n";
$linkQrService = $client->getLinkQRServices();
// $result = $linkQrService->createLinkQrPayment($linkQrReq);
echo "LinkQR service ready\n\n";

// ─────────────────────────────────────────────
// 12. ConnectionService
// ─────────────────────────────────────────────
echo "=== ConnectionService ===\n";
$connService = $client->getConnectionServices();
echo "ConnectionService ready\n\n";

// ─────────────────────────────────────────────
// 13. MarketPlaceService
// ─────────────────────────────────────────────
echo "=== MarketPlaceService ===\n";
$marketplaceService = $client->getMarketPlaceServices();
echo "MarketPlaceService ready\n\n";

// ─────────────────────────────────────────────
// 14. PairService
// ─────────────────────────────────────────────
echo "=== PairService ===\n";
$pairService = $client->getPairServices();
echo "PairService ready\n\n";

// ─────────────────────────────────────────────
// 15. PaywallService — Temp Token
// ─────────────────────────────────────────────
echo "=== PaywallService ===\n";
$paywallService = $client->getPaywallServices();
echo "PaywallService ready (TempToken, TempCard)\n\n";

// ─────────────────────────────────────────────
// 16. VPosService — Payment List / EOD
// ─────────────────────────────────────────────
echo "=== VPosService ===\n";
$vposService = $client->getVPosServices();
echo "VPosService ready (Payment List, End of Day)\n\n";

echo "✅ All 16 services demonstrated.\n";
