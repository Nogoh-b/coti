<?php

return [
    'class' => 'yii\web\Response',
    'format' => yii\web\Response::FORMAT_JSON,
    'on beforeSend' => function ($event) {
                $response = $event->sender;
               // $response->data['success'] = $response->isSuccessful;
                
               if (YII_ENV_DEV && ! Yii::$app->request->get('suppress_response_code')) {
                    return ;
                }
                
                //On est en mode production ou en mode dev avec un paramètre suppress_response_code.
                //Dans ce cas,
                //- on supprime le code de réponse 
                //- puis, personnalise la structure de la réponse
                //
                //unset($response->data['code']);
                $data = $response->data;
                $response->data = ['success' => $response->isSuccessful] ;
                if ($data !== null){
                    $response->isSuccessful ? : $data['name'] =  str_replace(' ', '', $data['name']);
                    $response->data[$response->isSuccessful ? 'data' : 'error'] = $data ;
                }
                                
                $response->statusCode = 200;
            },
];

