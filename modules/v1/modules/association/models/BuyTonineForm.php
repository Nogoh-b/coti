<?php

namespace app\modules\v1\modules\association\models;



class BuyTonineForm extends \app\modules\v1\base\BaseModel
{
    public $tontine;
    public $provider;
    public $number;
    public $amount;
    public $commission;

    const COMMISSION_1000_2000 = 100 ;
    const COMMISSION_PLUS_2000 = 3.5;

    const PROVIDER_OM = "OM";
    const PROVIDER_MOMO = "MOMO";
    const PAYMENT_STATUS_PENDING = "PENDING";
    const PAYMENT_STATUS_SUCCESS = "SUCCESSFUL";


    /**
     * @return array the validation rules.
     */
    public function rules()
    {
        return [
            // tontine number , amount and provider are both required
            [['tontine', 'provider','number','amount'], 'required'],
            
            [['tontine', 'provider','amount'], 'integer'],
            [['commission'], 'float'],
          
            ['number', 'string'],
        ];
    }
    public function calculCommission(){
        
        if($this->amount <= 2000){
            $this->commission = self::COMMISSION_1000_2000;
        }else{
            $this->commission = ($this->amount*self::COMMISSION_PLUS_2000)/100 ;
        }

        return $this->commission;
    }

    public function curlBuyServiceCash(){

    }

}