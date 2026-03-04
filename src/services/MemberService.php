<?php

namespace mskayali\paywall\services;

use yii\base\Component;
use yii\base\InvalidConfigException;
use yii\helpers\Json;
use mskayali\paywall\models\BaseResponse;
use mskayali\paywall\models\Member;
use yii\base\DynamicModel;

class MemberService extends Component
{
    /**
     * @var \yii\httpclient\Client
     */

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
                $this->client->baseUrl = 'https://test-member-api.itspaywall.com';
            } else {
                $this->client->baseUrl = 'https://member-api.paywall.com.tr';
            }
        }
    }

    /**
     * Create Member
     *
     * @param Member $member
     * @return DynamicModel|array
     * @throws \yii\web\HttpException
     * @throws \Exception
     */
    public function createMember(Member $member): DynamicModel|array
    {
        if (!$member->validate()) {
            throw new \Exception('Member validation failed: ' . json_encode($member->getErrors()));
        }

        $response = $this->client
            ->post("/api/paywall/member", $member->toApiArray())
            ->send();

        if ($response->isOk) {
            $baseResponse = new BaseResponse();
            if ($baseResponse->load($response->data, '')) {
                return $baseResponse->toResponse(Member::class);
            }
        }

        throw new \yii\web\HttpException($response->statusCode, Json::encode($response->data));
    }
    public function updateMember(Member $member): DynamicModel|array
    {
        if (empty($member->Id)) {
            throw new \Exception('Member Id is required for update.');
        }

        if (!$member->validate()) {
            throw new \Exception('Member validation failed: ' . json_encode($member->getErrors()));
        }

        $response = $this->client
            ->put("/api/paywall/member", $member->toApiArray())
            ->send();

        if ($response->isOk) {
            $baseResponse = new BaseResponse();
            if ($baseResponse->load($response->data, '')) {
                return $baseResponse->toResponse(Member::class);
            }
        }

        throw new \yii\web\HttpException($response->statusCode, Json::encode($response->data));
    }
        /**
     * Delete Member
     *
     * @param int|null $id
     * @param string|null $externalId
     * @return bool|array
     * @throws \yii\web\HttpException
     * @throws \Exception
     */
    public function deleteMember(?int $id = null, ?string $externalId = null): bool|array
    {
        if (empty($id) && empty($externalId)) {
            throw new \Exception('Either Member Id or MemberExternalId is required for delete.');
        }

        $payload = [];
        if ($id !== null) {
            $payload['Id'] = $id;
        }
        if ($externalId !== null) {
            $payload['MemberExternalId'] = $externalId;
        }

        $response = $this->client
            ->delete("/api/paywall/member", $payload)
            ->send();

        if ($response->isOk) {
            $baseResponse = new BaseResponse();
            if ($baseResponse->load($response->data, '')) {
                // Body can be null → only Result true/false is returned
                return $baseResponse->Result;
            }
        }

        throw new \yii\web\HttpException($response->statusCode, Json::encode($response->data));
    }
    /**
     * List Members
     *
     * @param int $start
     * @param int $length
     * @return array
     * @throws \yii\web\HttpException
     * @throws \Exception
     */
    public function listMembers(int $start = 0, int $length = 10): array
    {
        $response = $this->client
            ->get("/api/paywall/member", [
                'start' => $start,
                'length' => $length,
            ])
            ->send();

        if ($response->isOk) {
            $baseResponse = new BaseResponse();
            if ($baseResponse->load($response->data, '')) {
                // Body returns array so response is processed directly as array
                return $baseResponse->Body ?? [];
            }
        }

        throw new \yii\web\HttpException($response->statusCode, Json::encode($response->data));
    }
    /**
     * Search Member by Id or ExternalId
     *
     * @param int|null $memberId
     * @param string|null $memberExternalId
     * @return array|null
     * @throws \yii\web\HttpException
     * @throws \Exception
     */
    public function searchMember(?int $memberId = null, ?string $memberExternalId = null): ?array
    {
        $params = [];
        if ($memberId !== null) {
            $params['memberid'] = $memberId;
        }
        if ($memberExternalId !== null) {
            $params['memberexternalid'] = $memberExternalId;
        }

        $response = $this->client
            ->get("/api/paywall/member/search", $params)
            ->send();

        if ($response->isOk) {
            $baseResponse = new BaseResponse();
            if ($baseResponse->load($response->data, '')) {
                return $baseResponse->Body ?? null;
            }
        }

        throw new \yii\web\HttpException($response->statusCode, Json::encode($response->data));
    }
    /**
     * Add Bank Account to Member
     *
     * @param array $bankAccountData
     * @return array|null
     * @throws \yii\web\HttpException
     * @throws \Exception
     *
     * Example $bankAccountData:
     * [
     *     'MemberId' => 14,
     *     'CurrencyId' => 3,
     *     'Title' => 'MemberName Lastname',
     *     'Iban' => 'TR370006400000123456789876'
     * ]
     */
    public function addMemberBankAccount(array $bankAccountData): ?array
    {
        $response = $this->client
            ->post('/api/paywall/member/bankaccount', $bankAccountData)
            ->send();

        if ($response->isOk) {
            $baseResponse = new BaseResponse();
            if ($baseResponse->load($response->data, '')) {
                return $baseResponse->Body ?? null;
            }
        }

        throw new \yii\web\HttpException($response->statusCode, Json::encode($response->data));
    }
    /**
     * Update Member Bank Account
     *
     * @param array $bankAccountData
     * @return array|null
     * @throws \yii\web\HttpException
     * @throws \Exception
     *
     * Example $bankAccountData:
     * [
     *     'Id' => 24,
     *     'CurrencyId' => 3,
     *     'Title' => 'MemberName Lastname',
     *     'Iban' => 'TR370006400000123456789876'
     * ]
     */
    public function updateMemberBankAccount(array $bankAccountData): ?array
    {
        $response = $this->client
            ->put('/api/paywall/member/bankaccount', $bankAccountData)
            ->send();

        if ($response->isOk) {
            $baseResponse = new BaseResponse();
            if ($baseResponse->load($response->data, '')) {
                return $baseResponse->Body ?? null;
            }
        }

        throw new \yii\web\HttpException($response->statusCode, Json::encode($response->data));
    }
    /**
     * Delete Member Bank Account
     *
     * @param int $bankAccountId
     * @return array|null
     * @throws \yii\web\HttpException
     * @throws \Exception
     *
     * Example:
     * $bankAccountId = 23;
     */
    public function deleteMemberBankAccount(int $bankAccountId): ?array
    {
        $response = $this->client
            ->delete('/api/paywall/member/bankaccount', ['Id' => $bankAccountId])
            ->send();

        if ($response->isOk) {
            $baseResponse = new BaseResponse();
            if ($baseResponse->load($response->data, '')) {
                return $baseResponse->Body ?? null;
            }
        }

        throw new \yii\web\HttpException($response->statusCode, Json::encode($response->data));
    }
    /**
     * Get Member Bank Accounts
     *
     * @param int $memberId
     * @return array|null
     * @throws \yii\web\HttpException
     * @throws \Exception
     *
     * Example:
     * $memberId = 14;
     */
    public function getMemberBankAccounts(int $memberId): ?array
    {
        $response = $this->client
            ->get('/api/paywall/member/bankaccount', ['memberid' => $memberId])
            ->send();

        if ($response->isOk) {
            $baseResponse = new BaseResponse();
            if ($baseResponse->load($response->data, '')) {
                return $baseResponse->Body ?? null;
            }
        }

        throw new \yii\web\HttpException($response->statusCode, Json::encode($response->data));
    }
    /**
     * Get Member ValueDate (Commission Settings)
     *
     * @param int $memberId
     * @return array|null
     * @throws \yii\web\HttpException
     * @throws \Exception
     *
     * Example:
     * $memberId = 17;
     */
    public function getMemberValueDate(int $memberId): ?array
    {
        $response = $this->client
            ->get('/api/paywall/member/valuedate', ['memberid' => $memberId])
            ->send();

        if ($response->isOk) {
            $baseResponse = new BaseResponse();
            if ($baseResponse->load($response->data, '')) {
                return $baseResponse->Body ?? null;
            }
        }

        throw new \yii\web\HttpException($response->statusCode, Json::encode($response->data));
    }
    /**
     * Add or Update Member ValueDate (Commission Settings)
     *
     * @param array $data
     * @return array|null
     * @throws \yii\web\HttpException
     * @throws \Exception
     *
     * Example:
     * $data = [
     *     'MemberId' => 14,
     *     'CalculationType' => 2, // ADayOfWeek
     *     'CalculationValue' => 4, // Thursday
     *     'Commission' => 10
     * ];
     */
    public function addOrUpdateMemberValueDate(array $data): ?array
    {
        $response = $this->client
            ->post('/api/paywall/member/valuedate', $data)
            ->send();

        if ($response->isOk) {
            $baseResponse = new BaseResponse();
            if ($baseResponse->load($response->data, '')) {
                return $baseResponse->Body ?? null;
            }
        }

        throw new \yii\web\HttpException($response->statusCode, Json::encode($response->data));
    }


    /**
     * Get member list
     * @param int $start
     * @param int $length
     * @return DynamicModel|array
     * @throws \Exception
     */
    public function getMembers($start = 0, $length = 20)
    {
        $request = $this->client->get("/api/paywall/member", null, ['start' => $start, 'length' => $length]);
        $response = $request->send();
        if ($response->isOk) {
            $responseData = $response->data;
            $baseResponse = new BaseResponse();
            if($baseResponse->load($responseData, '')){
                return $baseResponse->toResponse(Member::class);
            }
        }
        throw new \yii\web\HttpException($response->statusCode, Json::encode($response->data));
    }
    public function getMemberSearch(?string $memberexternalid, ?string $memberid)
    {
        $req = $this->client->get("/api/paywall/member/search", null, array_filter([
            'memberId' => $memberid,
            'memberExternalId' => $memberexternalid
        ]));
        $response=$req->send();
        if ($response->isOk) {
            $responseData = $response->data;
            $baseResponse = new BaseResponse();
            if ($baseResponse->load($responseData, '')) {
                return $baseResponse->toResponse();
            }
        }
        throw new \yii\web\HttpException($response->statusCode, Json::encode($response->data));
    }

}
