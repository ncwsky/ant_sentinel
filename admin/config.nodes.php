<?php

return [
    '后台首页' => 'index/index',
    '角色权限' => 'role',
    '账号管理' => [
        '账号列表' => 'admin/index',
        '账号添加/编辑' => 'admin/user',
        #'账号添加'=>'admin/user?id=0, admin/user:post',
        '账号删除' => 'admin/del',
        '账号启用禁用' => 'admin/status'
    ],
    '系统设置' => [
        '菜单配置' => 'menu,!menu/del',
    ]
];