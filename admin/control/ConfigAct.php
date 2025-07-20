<?php

namespace admin\control;

use admin\model\Config;
use myphp\Helper;

class ConfigAct extends Base
{
    public function _init()
    {
        parent::_init();
        $this->assign('title', '配置管理');
    }

    //创建一个方法
    public function index()
    {
        $gname = Q('gname%s');
        $ret = Config::where(['gname'=>$gname])->all();

        return $this->fetch('config-index.html', [
            'ret' => $ret
        ]);
    }

    public function del()
    {
        $id = (int)$this->get('id');
        Config::delAll(['id' => $id,'issys'=>0]);
        return Helper::outMsg('删除成功');
    }

    public function status()
    {
        $id = Q('id%d');
        $status = Q('status%d{0,1}');
        Config::updateAll(['status' => $status], ['id' => $id]);
        return self::ok();
    }
}