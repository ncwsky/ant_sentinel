<?php

return [
    ['name' => '后台首页', 'url' => 'admin/index/main', 'icon' => 'mdi mdi-home-city-outline'],
    ['name' => '账号管理', 'icon' => 'mdi mdi-account-group', 'sub' => [
        ['name' => '账号列表', 'url' => 'admin/admin/index', 'icon' => 'mdi mdi-account-multiple'],
        ['name' => '角色列表', 'url' => 'admin/role/index', 'icon' => 'mdi mdi-shield-account'],
        ['name' => '添加账号', 'url' => 'admin/admin/user', 'icon' => 'mdi mdi-account-plus']
    ]],
    'ant'=> [
        'name' => '任务管理', 'icon' => 'mdi mdi-account-multiple', 'sub' => [
            ['name' => '任务列表', 'url' => 'admin/task/index'],
            ['name' => '任务执行日志', 'url' => 'admin/task-log/index'],
        ]
    ]
];