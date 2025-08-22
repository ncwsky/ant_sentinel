<?php

use Workerman\Timer;

return [
    'name' => 'myApp', //服务名
    'ip' => '0.0.0.0', //监听地址
    'port' => 6051, //监听地址
    'type' => 'http', //类型[http websocket tcp udp] swoole:websocket同时支持http请求
    'setting' => [
        'static_path' => __DIR__ . '/web', //有配置静态文件路径 http方式 workerman支持
        'count' => cpu_num() * 4, // 异步非阻塞CPU核数的1-4倍最合理 同步阻塞按实际情况来填写 如50-100
        //'reusePort'=> true, //设置当前worker是否开启监听端口复用(socket的SO_REUSEPORT选项)
        //'reloadable' => true, //设置当前Worker实例是否可以reload 默认为true
        //'user' => 'www-data', //设置worker/task子进程的进程用户 提升服务器程序的安全性
    ],
    'event' => [
        'onWorkerStart' => function ($server, $workerId) {
            if ($workerId == 0) {
                \common\model\Task::toCrontab($workerId); //初始化任务
                //每60秒检查一次任务
                Timer::add(60, function () use ($workerId) {
                    \common\model\Task::toCrontab($workerId);
                });
            }
        },
        'onWorkerStop' => function ($server, $workerId) {

        },
    ],
];