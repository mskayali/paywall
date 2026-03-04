<?php

namespace mskayali\paywall\models;

use yii\base\Model;

/**
 * Member model for Paywall API
 * 
 * @property bool $IsSubMerchant
 * @property MerchantTypeId $MemberType
 * @property string $MemberExternalId
 * @property string $MemberName
 * @property string $MemberTitle
 * @property string $MemberTaxOffice
 * @property string $MemberTaxNumber
 * @property string $MemberIdentityNumber
 * @property string $MemberEmail
 * @property string $MemberPhone
 * @property string $MemberAddress
 * @property string $ContactName
 * @property string $ContactLastname
 * @property string $InsertDateTime
 * @property BankAccount[] $BankAccounts
 * @property ValueDate $ValueDate
 * @property int $Id
 * @property string $InsertDateTime
 */
class Member extends Model
{
    // Member properties
    public $IsSubMerchant;
    public $MemberType;
    public $MemberExternalId;
    public $MemberName;
    public $MemberTitle;
    public $MemberTaxOffice;
    public $MemberTaxNumber;
    public $MemberIdentityNumber;
    public $UpdateDateTime;
    public $MemberEmail;
    public $MemberPhone;
    public $MemberAddress;
    public $ContactName;
    public $ContactLastname;
    public $BankAccounts = [];
    public $ValueDate;

    // Response properties
    public $Id;
    public $InsertDateTime;


    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            // Required fields
            [[
                'IsSubMerchant',
                'MemberExternalId',
                'MemberName',
                'MemberTitle',
                'MemberEmail',
                'MemberPhone',
                'MemberAddress',
                'ContactName',
                'ContactLastname'
            ], 'required'],

            // Conditional required fields
            [['MemberType'], 'required', 'when' => function ($model) {
                return $model->IsSubMerchant === true;
            }],
            [['MemberTaxOffice', 'MemberTaxNumber'], 'required', 'when' => function ($model) {
                return $model->MemberType == MerchantTypeId::PERSONAL_COMPANY;
            }],
            [['MemberIdentityNumber'], 'required', 'when' => function ($model) {
                return in_array($model->MemberType, [MerchantTypeId::INDIVIDUAL, MerchantTypeId::CORPORATE_COMPANY]);
            }],

            // Boolean validation
            [['IsSubMerchant'], 'boolean'],

            // Integer validation
            [['Id'], 'integer'],
            [['MemberType'], 'safe'],
            [['MemberType'], 'in', 'range' => [MerchantTypeId::INDIVIDUAL, MerchantTypeId::PERSONAL_COMPANY, MerchantTypeId::CORPORATE_COMPANY]],

            // String validations
            [[
                'MemberExternalId',
                'MemberName',
                'MemberTitle',
                'MemberTaxOffice',
                'MemberTaxNumber',
                'MemberIdentityNumber',
                'MemberPhone',
                'MemberAddress',
                'ContactName',
                'ContactLastname',
                'InsertDateTime'
            ], 'string'],

            // Email validation
            [['MemberEmail'], 'email'],

            // Length validations
            [['MemberExternalId'], 'string', 'max' => 20],
            [['MemberName', 'MemberTitle'], 'string', 'max' => 255],
            [['MemberTaxOffice'], 'string', 'max' => 100],
            [['MemberTaxNumber'], 'string', 'max' => 20],
            [['MemberIdentityNumber'], 'string', 'max' => 11],
            [['MemberPhone'], 'string', 'max' => 15],
            [['MemberAddress'], 'string', 'max' => 500],
            [['ContactName', 'ContactLastname'], 'string', 'max' => 100],

            // Safe attributes for response data
            [['Id', 'InsertDateTime', 'UpdateDateTime'], 'safe'],
        ];
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'IsSubMerchant' => 'Is Sub Merchant',
            'MemberType' => 'Member Type',
            'MemberExternalId' => 'Member External ID',
            'MemberName' => 'Member Name',
            'MemberTitle' => 'Member Title',
            'MemberTaxOffice' => 'Tax Office',
            'MemberTaxNumber' => 'Tax Number',
            'MemberIdentityNumber' => 'Identity Number',
            'MemberEmail' => 'Email',
            'MemberPhone' => 'Phone',
            'MemberAddress' => 'Address',
            'ContactName' => 'Contact Name',
            'ContactLastname' => 'Contact Lastname',
            'InsertDateTime' => 'Insert Date Time',
            'BankAccounts' => 'Bank Accounts',
            'ValueDate' => 'Value Date Settings',
            'Id' => 'ID',
            'InsertDateTime' => 'Insert Date Time',
        ];
    }

    /**
     * Get member type options
     * @return array
     */
    public function getMemberTypeOptions()
    {
        return [
            MerchantTypeId::INDIVIDUAL => 'Person',
            MerchantTypeId::PERSONAL_COMPANY => 'Company',
            MerchantTypeId::CORPORATE_COMPANY => 'Sole Proprietorship',
        ];
    }

    /**
     * Get member type label
     * @return string|null
     */
    public function getMemberTypeLabel()
    {
        $options = $this->getMemberTypeOptions();
        return isset($options[$this->MemberType]) ? $options[$this->MemberType] : null;
    }

    /**
     * Load bank accounts data
     * @param array $data
     */
    public function loadBankAccounts($data)
    {
        $this->BankAccounts = [];
        if (is_array($data)) {
            foreach ($data as $bankAccountData) {
                $bankAccount = new BankAccount();
                if ($bankAccount->load($bankAccountData, '')) {
                    $this->BankAccounts[] = $bankAccount;
                }
            }
        }
    }

    /**
     * Load value date data
     * @param array $data
     */
    public function loadValueDate($data)
    {
        if (is_array($data)) {
            $this->ValueDate = new ValueDate();
            $this->ValueDate->load($data, '');
        }
    }

    /**
     * @inheritdoc
     */
    public function load($data, $formName = null)
    {
        $result = parent::load($data, $formName);

        if (isset($data['BankAccounts'])) {
            $this->loadBankAccounts($data['BankAccounts']);
        }

        if (isset($data['ValueDate'])) {
            $this->loadValueDate($data['ValueDate']);
        }

        return $result;
    }

    /**
     * Convert model to API format
     * @return array
     */
    public function toApiArray()
    {
        $data = [
            'IsSubMerchant' => (bool)$this->IsSubMerchant,
            'MemberExternalId' => $this->MemberExternalId,
            'MemberName' => $this->MemberName,
            'MemberTitle' => $this->MemberTitle,
            'MemberEmail' => $this->MemberEmail,
            'MemberPhone' => $this->MemberPhone,
            'MemberAddress' => $this->MemberAddress,
            'ContactName' => $this->ContactName,
            'ContactLastname' => $this->ContactLastname,
            'InsertDateTime' => $this->InsertDateTime,
        ];

        // Add conditional fields
        if ($this->IsSubMerchant && $this->MemberType) {
            $data['MemberType'] = $this->MemberType->value;
        }

        if ($this->MemberTaxOffice) {
            $data['MemberTaxOffice'] = $this->MemberTaxOffice;
        }

        if ($this->MemberTaxNumber) {
            $data['MemberTaxNumber'] = $this->MemberTaxNumber;
        }

        if ($this->MemberIdentityNumber) {
            $data['MemberIdentityNumber'] = $this->MemberIdentityNumber;
        }

        // Add bank accounts
        if (!empty($this->BankAccounts)) {
            $data['BankAccounts'] = [];
            foreach ($this->BankAccounts as $bankAccount) {
                if ($bankAccount instanceof BankAccount) {
                    $data['BankAccounts'][] = $bankAccount->toApiArray();
                }
            }
        }

        // Add value date
        if ($this->ValueDate instanceof ValueDate) {
            $data['ValueDate'] = $this->ValueDate->toApiArray();
        }
        return array_filter($data);
    }

    /**
     * Validate Turkish Identity Number using Luhn algorithm
     * @param string $tcno
     * @return bool
     */
    public static function validateTurkishIdentityNumber($tcno)
    {
        if (strlen($tcno) != 11 || !ctype_digit($tcno) || $tcno[0] == '0') {
            return false;
        }

        $digits = str_split($tcno);
        $oddSum = $digits[0] + $digits[2] + $digits[4] + $digits[6] + $digits[8];
        $evenSum = $digits[1] + $digits[3] + $digits[5] + $digits[7];

        $check1 = ($oddSum * 7 - $evenSum) % 10;
        $check2 = ($oddSum + $evenSum + $digits[9]) % 10;

        return $check1 == $digits[9] && $check2 == $digits[10];
    }

    /**
     * Check if value is a valid date
     * @param mixed $value
     * @param string $format
     * @return bool
     */
    public function isValidDate($value, $format = 'Y-m-d\TH:i:s.uP')
    {
        if (empty($value)) {
            return false;
        }

        // Try to parse as DateTime
        $date = \DateTime::createFromFormat($format, $value);
        if ($date && $date->format($format) === $value) {
            return true;
        }

        // Try strtotime as fallback
        return strtotime($value) !== false;
    }
}
