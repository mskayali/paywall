<?php

namespace mskayali\paywall\models;

use yii\base\Model;

use mskayali\paywall\models\ValueDateTypeId;
/**
 * ValueDate model for Paywall API
 * 
 * @property int $CalculationType
 * @property int $CalculationValue
 * @property float $Commission
 */
class ValueDate extends Model
{
    public $CalculationType;
    public $CalculationValue;
    public $Commission;
    
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            // Required fields
            [['CalculationType', 'CalculationValue', 'Commission'], 'required'],
            
            // Integer validation
            [['CalculationType', 'CalculationValue'], 'integer'],
            
            // Float validation
            [['Commission'], 'number'],
            
            // Range validations based on calculation type
            [['CalculationType'], 'in', 'range' => [ValueDateTypeId::PLUS_DAY, ValueDateTypeId::A_DAY_OF_WEEK, ValueDateTypeId::A_DAY_OF_MONTH]],
            
            // Conditional range validation for CalculationValue
            [['CalculationValue'], 'integer', 'min' => 1, 'max' => 100, 'when' => function($model) {
                return $model->CalculationType == ValueDateTypeId::PLUS_DAY;
            }],
            [['CalculationValue'], 'integer', 'min' => 1, 'max' => 7, 'when' => function($model) {
                return $model->CalculationType == ValueDateTypeId::A_DAY_OF_WEEK;
            }],
            [['CalculationValue'], 'integer', 'min' => 1, 'max' => 28, 'when' => function($model) {
                return $model->CalculationType == ValueDateTypeId::A_DAY_OF_MONTH;
            }],
            
            // Commission validation (percentage)
            [['Commission'], 'number', 'min' => 0, 'max' => 100],
        ];
    }
    
    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'CalculationType' => 'Calculation Type',
            'CalculationValue' => 'Calculation Value',
            'Commission' => 'Commission (%)',
        ];
    }
    
    /**
     * Get calculation type options
     * @return array
     */
    public function getCalculationTypeOptions()
    {
        return [
            ValueDateTypeId::PLUS_DAY => 'Plus Day',
            ValueDateTypeId::A_DAY_OF_WEEK => 'A Day of Week',
            ValueDateTypeId::A_DAY_OF_MONTH => 'A Day of Month',
        ];
    }
    
    /**
     * Get calculation type label
     * @return string|null
     */
    public function getCalculationTypeLabel()
    {
        $options = $this->getCalculationTypeOptions();
        return isset($options[$this->CalculationType]) ? $options[$this->CalculationType] : null;
    }
    
    /**
     * Get calculation value range based on type
     * @return array
     */
    public function getCalculationValueRange()
    {
        switch ($this->CalculationType) {
            case ValueDateTypeId::PLUS_DAY:
                return ['min' => 1, 'max' => 100, 'description' => '1-100 days'];
            case ValueDateTypeId::A_DAY_OF_WEEK:
                return ['min' => 1, 'max' => 7, 'description' => '1-7 (Monday to Sunday)'];
            case ValueDateTypeId::A_DAY_OF_MONTH:
                return ['min' => 1, 'max' => 28, 'description' => '1-28 day of month'];
            default:
                return ['min' => 1, 'max' => 100, 'description' => 'Unknown range'];
        }
    }
    
    /**
     * Convert model to API format
     * @return array
     */
    public function toApiArray()
    {
        return [
            'CalculationType' => (int)$this->CalculationType,
            'CalculationValue' => (int)$this->CalculationValue,
            'Commission' => (float)$this->Commission,
        ];
    }
}