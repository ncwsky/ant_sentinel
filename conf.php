<?php
$cfg = [
    'db' => [
        'dbms' => 'sqlite',
        'name' => __DIR__.'/data/ant.db'
    ],
    /*
    'session' => [
        //'type'=>'file',
        'expire' => 7200, //有效期
        /*
        'type'=> 'redis', //redis|file 内置处理 默认系统file
        'prefix' => '_ss_', //用于非file方式的名前缀
        'host' => '127.0.0.1',
        'port' => 6379,
        'password'=>'',
        'select'=>2 //选择库 * /
    ],*/
    'log_dir' => __DIR__ . '/log', //日志记录主目录名称
    'log_level' => 1, //日志级别 0-5
    'app_res_path'=>'', //根目录
    //'app_res_path'=>'/',
    //'app_res_path'=>'http://www.test.com', //指定模板资源地址
    'domain' => [
        #'api'=>'http://www.test.com',
    ],
    'encode_key' => 'Mid51O2v*zZQxy2cZXD3B.Gvcz65ieIpxA3S_xRiFuHPmk8', //数据编码key
    'jwt_key' => 'QxyhTM2a1ka+pDgcZU3Fa_0UiU@Sx#DNVAqi$ZsQxy2cZXD3B.Gvcz65JDOE7rSkvBFRhJUo!yTj+CBfjyhTM2a1ka+pDgcZU3Ftj5&ZMid51O2v*zZc=',
    //中间件
    'middleware' => [
        //\myphp\middleware\Cors::class,
        \myphp\middleware\Options::class
    ],
    'url_maps' => [
        #'/index/notify/<type>'=>'/index/notify',
        #'/test.txt'=>'/index/test'
    ],
    'module_maps' => [ //模块映射 模块名=>模块（项目）路径
        'admin'=>'/admin', //在/module/目录下
    ],
    'type_map' => [
        'http' => ['class' => '\common\ant\Http', 'name' => 'Url请求'],
        'shell' => ['class' => '\common\ant\Shell', 'name' => '脚本命令'],
    ]
];
if (is_file(__DIR__ . '/conf.local.php')) {
    $cfg = array_merge($cfg, require(__DIR__ . '/conf.local.php'));
}