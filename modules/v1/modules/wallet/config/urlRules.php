<?php

return [
    [
        'class' => 'yii\rest\UrlRule',
        'controller' => ['v1/wallet' =>'v1/wallet/default'],
        //'except' => ['delete', 'create', 'update', ],
        'extraPatterns' => [
            'OPTIONS,GET {id}/<ressource>' => 'get',

            //...
        ],
    ],
   
    
        
];
