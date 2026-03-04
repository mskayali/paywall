<?php

namespace mskayali\paywall\models;

use yii\base\Model;

/**
 * @property GetEarningByMemberItem[] $Data
 * @property integer $TotalRecord
 */
class GetEarningByMemberBody extends Model
{
    public $Data = [];
    public $TotalRecord;

    public function rules()
    {
        return [
            [['TotalRecord'], 'integer'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'Data' => 'Data',
            'TotalRecord' => 'Total Record',
        ];
    }

    public function load($data, $formName = null)
    {
        if (isset($data['Data']) && is_array($data['Data'])) {
            $this->Data = [];
            foreach ($data['Data'] as $row) {
                $item = new GetEarningByMemberItem();
                $item->load($row, '');
                $this->Data[] = $item;
            }
        }
        $this->TotalRecord = $data['TotalRecord'] ?? null;
        return true;
    }

    public function toApiArray(): array
    {
        return [
            'Data' => array_map(fn($item) => $item->toApiArray(), $this->Data),
            'TotalRecord' => (int)$this->TotalRecord,
        ];
    }
}
