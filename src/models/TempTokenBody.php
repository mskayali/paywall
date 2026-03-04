<?php

namespace mskayali\paywall\models;

use yii\base\Model;

/**
 * TempTokenBody model for Paywall API
 *
 * @property int $TempTokenId
 * @property string $Token
 * @property string $ExpiryDateTime
 * @property TempTokenScope $Scope
 */
class TempTokenBody extends Model
{
    public $TempTokenId;
    public $Token;
    public $ExpiryDateTime;
    public $Scope;

    public function rules()
    {
        return [
            [['TempTokenId'], 'integer'],
            [['Token', 'ExpiryDateTime'], 'string'],
            [['Scope'], 'safe'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'TempTokenId' => 'Temp Token ID',
            'Token' => 'Token',
            'ExpiryDateTime' => 'Expiry Date Time',
            'Scope' => 'Scope',
        ];
    }

    public function load($data, $formName = null)
    {
        $result = parent::load($data, $formName);
        if (isset($data['Scope']) && is_array($data['Scope'])) {
            $this->Scope = new TempTokenScope();
            $this->Scope->load($data['Scope'], '');
        }
        return $result;
    }

    public function toApiArray()
    {
        return [
            'TempTokenId' => (int)$this->TempTokenId,
            'Token' => (string)$this->Token,
            'ExpiryDateTime' => (string)$this->ExpiryDateTime,
            'Scope' => $this->Scope instanceof TempTokenScope ? $this->Scope->toApiArray() : null,
        ];
    }
}
