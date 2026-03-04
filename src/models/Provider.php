<?php

namespace mskayali\paywall\models;

use yii\base\Model;

/**
 * Provider model for Paywall API
 *
 * @property int $Brand
 * @property int $Provider
 * @property int $Region
 * @property bool $IsActive
 * @property string $Name
 * @property bool $IsReporting
 * @property bool $IsAsyncPayment
 * @property bool $IsSocketPayment
 * @property ProviderServiceParameter[] $ServiceParameters
 */
class Provider extends Model
{
    public $Brand;
    public $Provider;
    public $Region;
    public $IsActive;
    public $Name;
    public $IsReporting;
    public $IsAsyncPayment;
    public $IsSocketPayment;
    public $ServiceParameters = [];

    public function rules()
    {
        return [
            [['Brand', 'Provider', 'Region'], 'integer'],
            [['IsActive', 'IsReporting', 'IsAsyncPayment', 'IsSocketPayment'], 'boolean'],
            [['Name'], 'string'],
            [['ServiceParameters'], 'safe'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'Brand' => 'Brand',
            'Provider' => 'Provider',
            'Region' => 'Region',
            'IsActive' => 'Is Active',
            'Name' => 'Name',
            'IsReporting' => 'Is Reporting',
            'IsAsyncPayment' => 'Is Async Payment',
            'IsSocketPayment' => 'Is Socket Payment',
            'ServiceParameters' => 'Service Parameters',
        ];
    }

    public function load($data, $formName = null)
    {
        $result = parent::load($data, $formName);
        if (isset($data['ServiceParameters']) && is_array($data['ServiceParameters'])) {
            $this->ServiceParameters = [];
            foreach ($data['ServiceParameters'] as $paramData) {
                $param = new ProviderServiceParameter();
                $param->load($paramData, '');
                $this->ServiceParameters[] = $param;
            }
        }
        return $result;
    }

    public function toApiArray()
    {
        return [
            'Brand' => (int)$this->Brand,
            'Provider' => (int)$this->Provider,
            'Region' => (int)$this->Region,
            'IsActive' => (bool)$this->IsActive,
            'Name' => (string)$this->Name,
            'IsReporting' => (bool)$this->IsReporting,
            'IsAsyncPayment' => (bool)$this->IsAsyncPayment,
            'IsSocketPayment' => (bool)$this->IsSocketPayment,
            'ServiceParameters' => array_map(function ($param) {
                return $param instanceof ProviderServiceParameter ? $param->toApiArray() : $param;
            }, $this->ServiceParameters),
        ];
    }
}
