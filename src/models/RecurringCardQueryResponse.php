<?php

namespace mskayali\paywall\models;

use yii\base\Model;

class RecurringCardQueryResponse extends Model
{
    public $ErrorCode;
    public $Result;
    public $Message;
    /** @var RecurringCard[] */
    public $Cards = [];

    public function rules()
    {
        return [
            [['ErrorCode'], 'integer'],
            [['Result'], 'boolean'],
            [['Message'], 'string'],
            [['Cards'], 'safe'],
        ];
    }

    public static function fromApi(array $data): self
    {
        $model = new self();
        $model->ErrorCode = $data['ErrorCode'] ?? null;
        $model->Result    = $data['Result'] ?? null;
        $model->Message   = $data['Message'] ?? null;

        if (isset($data['Body']) && is_array($data['Body'])) {
            foreach ($data['Body'] as $cardData) {
                $card = new RecurringCard();
                $card->setAttributes($cardData, false);
                $model->Cards[] = $card;
            }
        }

        return $model;
    }
}
