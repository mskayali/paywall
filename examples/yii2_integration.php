<?php

/**
 * PayWall SDK — Yii2 Integration Example
 *
 * Shows how to configure PayWallClient as a Yii2 application component
 * and use it in controllers and services.
 */

// ──────────────────────────────────────────────────
// 1. Configuration (config/main.php or config/web.php)
// ──────────────────────────────────────────────────

/*
return [
    'components' => [
        'paywall' => [
            'class' => \mskayali\paywall\PayWallClient::class,
            'baseUrl' => 'https://payment-api.paywall.com.tr',
            // Set these via params or env variables
        ],
    ],
    'params' => [
        'paywall.apiKey' => getenv('PAYWALL_API_KEY'),
        'paywall.secretKey' => getenv('PAYWALL_SECRET_KEY'),
        'paywall.merchantUID' => getenv('PAYWALL_MERCHANT_UID'),
    ],
];
*/

// ──────────────────────────────────────────────────
// 2. Application Bootstrap (config/bootstrap.php)
// ──────────────────────────────────────────────────

/*
// Set API keys on application init
Yii::$app->on(\yii\base\Application::EVENT_BEFORE_REQUEST, function () {
    $paywall = Yii::$app->paywall;
    $paywall->setApiclientpublic(Yii::$app->params['paywall.apiKey']);
    $paywall->setApikeypublic(Yii::$app->params['paywall.secretKey']);
    $paywall->setMerchantUID(Yii::$app->params['paywall.merchantUID']);
});
*/

// ──────────────────────────────────────────────────
// 3. Controller Usage
// ──────────────────────────────────────────────────

/*
namespace app\controllers;

use yii\web\Controller;
use mskayali\paywall\models\ThreeDPaymentRequest;
use mskayali\paywall\models\CurrencyCodeId;

class PaymentController extends Controller
{
    public function actionPay()
    {
        $paywall = \Yii::$app->paywall;
        $paymentService = $paywall->getPaymentServices();

        $request = new ThreeDPaymentRequest();
        $request->load([
            'MerchantUniqueCode' => 'ORDER-' . time(),
            'Amount' => 99.90,
            'CurrencyId' => CurrencyCodeId::TRY->value,
            'InstallmentCount' => 1,
            'CardHolderName' => \Yii::$app->request->post('cardHolder'),
            'CardNo' => \Yii::$app->request->post('cardNo'),
            'CardExpireMonth' => \Yii::$app->request->post('expMonth'),
            'CardExpireYear' => \Yii::$app->request->post('expYear'),
            'Cvv' => \Yii::$app->request->post('cvv'),
            'Language' => 'tr',
            'SuccessUrl' => \yii\helpers\Url::to(['/payment/success'], true),
            'FailUrl' => \yii\helpers\Url::to(['/payment/fail'], true),
        ], '');

        $result = $paymentService->start3DPayment($request);

        if ($result->success) {
            // Redirect to 3D Secure page
            return $this->redirect($result->data->Url);
        }

        return $this->render('error', ['message' => $result->error['message']]);
    }

    public function actionSuccess()
    {
        $paywall = \Yii::$app->paywall;
        $paymentService = $paywall->getPaymentServices();

        $merchantCode = \Yii::$app->request->get('MerchantUniqueCode');
        $inquiry = $paymentService->getPaymentInquiry($merchantCode);

        return $this->render('success', ['payment' => $inquiry]);
    }

    public function actionRefund(string $uniqueCode)
    {
        $paywall = \Yii::$app->paywall;
        $paymentService = $paywall->getPaymentServices();

        $result = $paymentService->revertPayment(
            uniqueCode: $uniqueCode,
        );

        if ($result->success) {
            \Yii::$app->session->setFlash('success', 'Refund processed');
        } else {
            \Yii::$app->session->setFlash('error', $result->error['message']);
        }

        return $this->redirect(['/payment/history']);
    }
}
*/

echo "See the code comments above for Yii2 integration patterns.\n";
echo "Key patterns:\n";
echo "  1. Register PayWallClient as Yii2 component in config\n";
echo "  2. Set API keys via bootstrap or EVENT_BEFORE_REQUEST\n";
echo "  3. Access via Yii::\$app->paywall in controllers\n";
echo "  4. Use service getters: ->getPaymentServices(), ->getMemberServices(), etc.\n";
