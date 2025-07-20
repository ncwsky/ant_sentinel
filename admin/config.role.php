<?php

return [
    'roles@_def' => [
        1 => ['_all' => 1], //所有权限
        2 => [
            'admin' => [
                '_all' => 1,
                'del' => false,

                'read' => [true, 'post', ['id' => 1, 'n' => 'bb']],
                'write' => [false, 'post', ['id' => 1, 'n' => 'bb']] // allow|deny,method,vars
            ], 'role' => 1
        ]
    ],
    'roles@admin' => [
        1 => ['_all' => 1], //所有权限
        2 => [
            'config'=>[
                'index'=>[true,'', ['name'=>'base']],
                'index'=>[true,'', ['name'=>'base']],
            ],
            'admin' => [
                '_all' => 1,
                'del' => false,

                'read' => [true, 'post', ['id' => 1, 'n' => 'bb']],
                'write' => [false, 'post', ['id' => 1, 'n' => 'bb']] // allow|deny,method,vars
            ], 'role' => 1
        ]
    ]
];