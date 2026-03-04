<?php

namespace mskayali\paywall\models;

use yii\base\Model;

/**
 * CardSave Model for Card
 * 
 * @property string|null $Nickname
 * @property string|null $RelationalId1
 * @property string|null $RelationalId2
 * @property string|null $RelationalId3
 * @property bool|null $Save
 */
class CardSave extends Model
{
    public $Nickname;
    public $RelationalId1;
    public $RelationalId2;
    public $RelationalId3;
    public $Save;

    public function rules()
    {
        return [
            [['Nickname', 'RelationalId1', 'RelationalId2', 'RelationalId3'], 'string'],
            [['Save'], 'boolean'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'Nickname' => 'Card Nickname',
            'RelationalId1' => 'Relational ID 1',
            'RelationalId2' => 'Relational ID 2', 
            'RelationalId3' => 'Relational ID 3',
            'Save' => 'Save Card',
        ];
    }

    public function toApiArray()
    {
        return array_filter([
            'Nickname' => $this->Nickname,
            'RelationalId1' => $this->RelationalId1,
            'RelationalId2' => $this->RelationalId2,
            'RelationalId3' => $this->RelationalId3,
            'Save' => $this->Save !== null ? (bool)$this->Save : null,
        ], fn($v) => $v !== null);
    }
}