<?php

namespace mskayali\paywall\tests;

use PHPUnit\Framework\TestCase;
use mskayali\paywall\models\BaseResponse;
use yii\base\DynamicModel;

/**
 * Tests BaseResponse success/failure mapping via toResponse().
 */
class BaseResponseTest extends TestCase
{
    public function testSuccessResponse(): void
    {
        $response = new BaseResponse();
        $response->load([
            'ErrorCode' => 0,
            'ErrorCodeType' => 1,
            'Result' => true,
            'Message' => 'Success',
            'ErrorMessage' => null,
            'Body' => ['key' => 'value'],
        ], '');

        $result = $response->toResponse();
        $this->assertInstanceOf(DynamicModel::class, $result);
        $this->assertTrue($result->success);
        $this->assertNotNull($result->data);
    }

    public function testFailureResponse(): void
    {
        $response = new BaseResponse();
        $response->load([
            'ErrorCode' => 1001,
            'ErrorCodeType' => 2,
            'Result' => false,
            'Message' => 'Validation error',
            'ErrorMessage' => 'Field X is required',
            'Body' => null,
        ], '');

        $result = $response->toResponse();
        $this->assertInstanceOf(DynamicModel::class, $result);
        $this->assertFalse($result->success);
        $this->assertArrayHasKey('code', $result->error);
        $this->assertEquals(1001, $result->error['code']);
    }

    public function testToApiArray(): void
    {
        $response = new BaseResponse();
        $response->load([
            'ErrorCode' => 0,
            'ErrorCodeType' => 1,
            'Result' => true,
            'Message' => '',
            'ErrorMessage' => null,
            'Body' => 'test-body',
        ], '');

        $arr = $response->toApiArray();
        $this->assertIsArray($arr);
        $this->assertSame(0, $arr['ErrorCode']);
        $this->assertSame(true, $arr['Result']);
        $this->assertSame('test-body', $arr['Body']);
    }

    public function testValidationRules(): void
    {
        $response = new BaseResponse();
        // Missing required fields
        $this->assertFalse($response->validate());
        $errors = $response->getErrors();
        $this->assertArrayHasKey('ErrorCode', $errors);
        $this->assertArrayHasKey('Result', $errors);
        $this->assertArrayHasKey('Message', $errors);
        $this->assertArrayHasKey('Body', $errors);
    }
}
