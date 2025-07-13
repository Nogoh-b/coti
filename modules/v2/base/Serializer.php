<?php


namespace app\modules\v2\base;

/**
 * Description of Serializer
 *
 * @author sheriff
 */
class Serializer extends \yii\rest\Serializer
{
    
    /**
     * Serializes the validation errors in a model.
     * @param Model $model
     * @return array the array representation of the errors
     */
    protected function serializeModelErrors($model)
    {
        $this->response->setStatusCode(422, 'Data Validation Failed.');
        $result['name'] = 'Invalid Data';
        $result['message'] = $this->response->statusText;
        $result['status'] = $this->response->statusCode;
        foreach ($model->getFirstErrors() as $name => $message) 
        {
            $result['details'][$name] = $message ;
        }

        return $result;
    }
}
