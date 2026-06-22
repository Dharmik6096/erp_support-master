<?php

$params = require __DIR__ . '/params.php';
$db = require __DIR__ . '/db.php';

$config = [
    'id' => 'basic',
    'basePath' => dirname(__DIR__),
    'bootstrap' => ['log'],
    'timeZone' => 'Asia/Calcutta',
    'aliases' => [
        '@bower' => '@vendor/bower-asset',
        '@npm' => '@vendor/npm-asset',
    ],
    'components' => [
        'session' => ['name' => 'erpsupport'],
        'general' => ['class' => 'app\components\GeneralFunctions'],
        'apiError' => ['class' => 'app\modules\webservice\components\SetError'],
        'display' => ['class' => 'app\components\Display'],
        'label' => ['class' => 'app\components\GeneralLabels'],
        'dropdown' => ['class' => 'app\components\DropDown'],
        'grid' => ['class' => 'app\components\Grid'],
        'item' => ['class' => 'app\components\Item'],
        'controls' => ['class' => 'app\components\Controls'],
        'bsmartsms' => ['class' => 'app\components\BsmartSmsApi'],
        'path' => ['class' => 'app\components\Path'],
        'operation' => ['class' => 'app\components\Operation'],
        'item' => ['class' => 'app\components\Item'],
        'sms' => ['class' => 'app\components\Sms'],
        'htmlTableGrid' => ['class' => 'app\components\HtmlTableGrid'],
        'request' => [
            'enableCsrfValidation' => false,
            // !!! insert a secret key in the following (if it is empty) - this is required by cookie validation
            'cookieValidationKey' => '4kPxsSJ7TiEOXNKrXPZMxw5jlUdXfKVH',
        ],
        'cache' => [
            'class' => 'yii\caching\FileCache',
        ],
        'assetManager' => [
            'class' => 'yii\web\AssetManager',
            'dirMode' => 0775,
            'fileMode' => 0775,
            'forceCopy' => true,
        ],
        'user' => [
            'class' => 'app\modules\usermanagement\components\UserConfig',
            'enableAutoLogin' => true,
            // Comment this if you don't want to record user logins
            'on afterLogin' => function($event) {
                \webvimark\modules\UserManagement\models\UserVisitLog::newVisitor($event->identity->id);
            }
        ],
        'errorHandler' => [
            'errorAction' => 'site/error',
        ],
        'mailer' => [
            'class' => 'yii\swiftmailer\Mailer',
            'useFileTransport' => false,
            'transport' => [
                'class' => 'Swift_SmtpTransport',
                'host' => 'smtp.office365.com',
                'username' => 'reporting@everestinstruments.in',
                'password' => 'S.Rep@eipl#7869',
                'port' => '587',
                'encryption' => 'tls',
                'streamOptions' => [
                    'ssl' => [
                        'allow_self_signed' => true,
                        'verify_peer' => false,
                        'verify_peer_name' => false,
                    ],
                ],
            ],
        ],
        'view' => [
            'class' => 'yii\web\View',
            'theme' => [
                'class' => 'yii\base\Theme',
                'basePath' => '@app/themes/eipl',
                'baseUrl' => '@web/themes/eipl',
                'pathMap' => ['@app/views' => '@app/themes/eipl']
            //  '@vendor/kartik-v/yii2-dynagrid/views' => '@app/themes/nddb/dynaGrid/views'
            //'@app/modules' => '@app/themes/tradiecom/modules',
            //'@vendor/webvimark/module-user-management/views' => '@app/themes/tradiecom/modules/UserManagement/views',
            ],
        ],
        'log' => [
            'traceLevel' => YII_DEBUG ? 3 : 0,
            'targets' => [
                    [
                    'class' => 'yii\log\FileTarget',
                    'levels' => ['error', 'warning'],
                ],
            ],
        ],
        'db' => $db,
        'urlManager' => [
            'class' => 'app\components\UrlManager',
            'enablePrettyUrl' => true,
            'showScriptName' => false,
            'rules' => [
                '<controller:\w+>/<id:\d+>' => '<controller>/view',
                '<controller:\w+>/<action:\w+>/<id:\d+>' => '<controller>/<action>',
                '<controller:\w+>/<action:\w+>' => '<controller>/<action>',
                'webservice/erpsupport/v1' => 'webservice/erpsupport/v1/request-master',
                'webservice/customerapp/v1' => 'webservice/customerapp/v1/request-master',
                    ['class' => 'app\components\UrlRule', 'connectionID' => 'db', 'pattern' => '...', 'route' => 'site/index',],
            ],
        ],
        'formatter' => [
            'nullDisplay' => 'N/A',
            'class' => 'app\components\Formatter',
        ],
        'i18n' => [
            'translations' => [
                'app*' => [
                    'class' => 'yii\i18n\PhpMessageSource',
                    //'class' => 'yii\i18n\DbMessageSource',
                    'basePath' => '@app/messages',
                    'sourceLanguage' => 'en_US',
                    'fileMap' => [
                        'app' => 'app.php',
                    ]
                ],
            ],
        ],
        'curlHelper' => [
            'class' => 'app\components\CurlHelper',
        ],
    ],
    'modules' => [
        'complaint' => [
            'class' => 'app\modules\complaint\complaint',
        ],
        'usermanagement' => [
            'class' => 'app\modules\usermanagement\usermanagement',
            'on beforeAction' => function(yii\base\ActionEvent $event) {
                if ($event->action->uniqueId == 'usermanagement/auth/login') {
                    $event->action->controller->layout = 'loginLayout.php';
                };
            },
        ],
        'webservice' => [
            'class' => 'app\modules\webservice\webservice',
        ],
        'organisation' => [
            'class' => 'app\modules\organisation\organization',
        ],
        'geo' => [
            'class' => 'app\modules\geo\geo',
        ],
        'employee' => [
            'class' => 'app\modules\employee\employee',
        ],
        'general' => [
            'class' => 'app\modules\general\general',
        ],
        'gridview' => [
            'class' => '\kartik\grid\Module'
        ],
        'sms' => [
            'class' => 'app\modules\sms\Sms',
        ],
        'installation' => [
            'class' => 'app\modules\installation\Installation',
        ],
        'inventory' => [
            'class' => 'app\modules\inventory\Inventory',
        ],
        'misreports' => [
            'class' => 'app\modules\misreports\MisReports',
        ],
        'jasperreports' => [
            'class' => 'app\modules\jasperreports\JasperReports',
        ],
        'dynagrid' => ['class' => '\kartik\dynagrid\Module',
            'minPageSize' => 1,
            'maxPageSize' => 500,
            'defaultPageSize' => 20],
        'user-management' => [
            'class' => 'webvimark\modules\UserManagement\UserManagementModule',
        ],
        'expense' => [
            'class' => 'app\modules\expense\modules',
        ],
        'travel' => [
            'class' => 'app\modules\travel\modules',
        ],
        'import' => ['class' => 'app\modules\import\importData'],
        'trip' => ['class' => 'app\modules\trip\Trip',],
        'pms' => ['class' => 'app\modules\pms\pms',],
    ],
    'params' => $params,
];

if (YII_ENV_DEV) {
    // configuration adjustments for 'dev' environment
    $config['bootstrap'][] = 'debug';
    $config['modules']['debug'] = [
        'class' => 'yii\debug\Module',
            // uncomment the following to add your IP if you are not connecting from localhost.
            //'allowedIPs' => ['127.0.0.1', '::1'],
    ];

    $config['bootstrap'][] = 'gii';
    $config['modules']['gii'] = [
        'class' => 'yii\gii\Module',
            // uncomment the following to add your IP if you are not connecting from localhost.
            //'allowedIPs' => ['127.0.0.1', '::1'],
    ];
}

return $config;
