<?php

/*
 * app url rules
 */


return array_merge(
    require __DIR__ . '/../modules/v2/config/urlRules.php',
    require __DIR__ . '/../modules/v1/config/urlRules.php'
);
