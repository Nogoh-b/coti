class I18N extends \Zelenin\yii\modules\I18n\components\I18N {

public function translate($category, $message, $params, $language){

    if($language=='en' && $category=='yii'){

        $language = 'en-US';

    }

    return parent::translate($category, $message, $params, $language);

}

}