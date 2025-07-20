<?php

return [
    ['name' => '后台首页', 'url' => 'admin/index/main', 'icon' => 'mdi mdi-home-city-outline'],
    ['name' => '账号管理', 'icon' => 'mdi mdi-account-group', 'sub' => [
        ['name' => '账号列表', 'url' => 'admin/admin/index', 'icon' => 'mdi mdi-account-multiple'],
        ['name' => '角色列表', 'url' => 'admin/role/index', 'icon' => 'mdi mdi-shield-account'],
        ['name' => '添加账号', 'url' => 'admin/admin/user', 'icon' => 'mdi mdi-account-plus']
    ]],
    ['name' => '多级菜单', 'icon' => 'mdi mdi-folder-text-outline', 'sub' => [
        ['name' => '一级菜单', 'url' => ''],
        ['name' => '一级菜单', 'sub' => [
            ['name' => '二级菜单', 'sub' => [
                ['name' => '三级菜单', 'sub' => [
                    ['name' => '四级菜单', 'url' => '']
                ]],
                ['name' => '三级菜单', 'url' => '']
            ]],
            ['name' => '二级菜单', 'url' => '']
        ]]
    ]],
    ['name' => '系统设置', 'icon' => 'mdi mdi-cog-outline', 'sub' => [
        ['name' => '菜单配置', 'url' => ''],
    ]],
    'user'=> [
        'name' => '用户管理', 'icon' => 'mdi mdi-account-multiple', 'sub' => [
            ['name' => '用户列表', 'url' => 'admin/user/index'],
            ['name' => '绑定列表', 'url' => 'admin/user-login/index'],
            ['name' => '用户流水', 'url' => 'admin/user-money/index'],
        ]
    ]
];