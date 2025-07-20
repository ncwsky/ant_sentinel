<?php

return array_merge([
    'auth_on' => true, //默认关闭
    'auth_model' => '\common\AdminAuth',//验证模块
    'auth_action' => 'adminCheck',//验证动作方法
    'auth_login' => 'adminLogin',//登陆验证的动作方法
    'auth_gateway' => 'admin/index/login',//默认验证网关    ------------ 以下权限设置 优先级从上到下 ------------------------
    'auth_action_not' => ',index/login,index/captcha,',// 无需验证的模块动作 attachment/upload,attachment/swfupload
    'auth_login_model' => ',index,',//仅登陆验证的模块
    'auth_login_action' => ',info/tree,',//仅登陆验证的动作
    'auth_login_M_A' => ',menu/index,menu/menu,menu/order,menu/save,menu/del,attachment/index,attachment/del,',//仅登陆
], is_file(__DIR__ . '/config.local.php') ? require(__DIR__ . '/config.local.php') : []);