<?php

namespace mskayali\paywall\models;

use yii\base\Model;

/**
 * BankAccount model for Paywall API
 * 
 * @property int $CurrencyId
 * @property string $Title
 * @property string $Iban
 */
class BankAccount extends Model
{
    public $CurrencyId;
    public $Title;
    public $Iban;
    
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            // Required fields
            [['CurrencyId', 'Title', 'Iban'], 'required'],
            
            // Integer validation
            [['CurrencyId'], 'integer'],
            
            // String validations
            [['Title', 'Iban'], 'string'],
            
            // Length validations
            [['Title'], 'string', 'max' => 255],
            [['Iban'], 'string', 'max' => 34], // Maximum IBAN length
            
            // IBAN validation (basic Turkish IBAN format)
            [['Iban'], 'match', 'pattern' => '/^TR[0-9]{2}[0-9]{4}[0-9A-Z]{16}$/', 
             'message' => 'IBAN must be in Turkish format (TR followed by 24 digits/characters)'],
        ];
    }
    
    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'CurrencyId' => 'Currency ID',
            'Title' => 'Account Title',
            'Iban' => 'IBAN',
        ];
    }
    
    /**
     * Convert model to API format
     * @return array
     */
    public function toApiArray()
    {
        return [
            'CurrencyId' => (int)$this->CurrencyId,
            'Title' => $this->Title,
            'Iban' => $this->Iban,
        ];
    }
    
    /**
     * Validate Turkish IBAN
     * @param string $iban
     * @return bool
     */
    public static function validateTurkishIban($iban)
    {
        // Remove spaces and convert to uppercase
        $iban = strtoupper(str_replace(' ', '', $iban));
        
        // Check if it's Turkish IBAN format
        if (!preg_match('/^TR[0-9]{24}$/', $iban)) {
            return false;
        }
        
        // IBAN checksum validation using mod-97 algorithm
        $rearrangedIban = substr($iban, 4) . substr($iban, 0, 4);
        $numericString = '';
        
        for ($i = 0; $i < strlen($rearrangedIban); $i++) {
            $char = $rearrangedIban[$i];
            if (ctype_alpha($char)) {
                $numericString .= (ord($char) - ord('A') + 10);
            } else {
                $numericString .= $char;
            }
        }
        
        return bcmod($numericString, '97') === '1';
    }
}