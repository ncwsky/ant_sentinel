<?php

namespace admin\control;


use common\model\Task;
use myphp\Helper;

class TaskAct extends Base
{
    public function _init()
    {
        parent::_init();
        $this->assign('title', '任务管理');
    }

    //创建一个方法
    public function index()
    {
        $query = Task::createQuery($_GET);
        $total = $query->count();
        $size = Q('size%d{1,200}', 20);
        $page = Q('page%d{1,}', 1);
        $offset = Helper::getOffset($page, $size);
        $ret = $query->order("id desc")->limit($offset)->all();

        return $this->fetch('task-index.html', [
            'ret' => $ret,
            'typeMap'=> Task::typeMap(),
            'statusBg' => [
                Task::STATUS_OK => 'bg-success', //text-success
                Task::STATUS_NO => 'bg-secondary', //text-black
            ],
            'timerTypeMap' => Task::$timerTypeMap,
            'pages' => Helper::initPage($total, '', $page, $size)
        ]);
    }

    public function item()
    {
        if (Helper::isPost()) {
            $id = (int)$this->post('id');
            if (!Task::toSave($_POST, $id)) {
                return self::fail(Task::err());
            }
            return Helper::outMsg('保存成功！', Q('url:null', U('admin/task/index')));
        }
        $id = (int)$this->get('id');
        $ret = [];
        if ($id != 0) {
            $ret = Task::where(['id' => $id])->one();
            if (!$ret) {
                return Helper::outMsg('0:数据无效', 'nil');
            }
            $ret['run_time'] = $ret['next_time'] ? date('Y-m-d H:i:s', $ret['next_time']) : '';
        } else {
            $ret['type'] = $this->get('type');
        }
        if (!empty($ret['type'])) {
            $ant = Task::ant($ret['type']);
            $antForm = $ant->form($ret['json']??'', $this->view);
        } else {
            $antForm = '';
        }

        $backUrl = isset($_GET['id']) ? Helper::getReferer() : U('admin/task/item'); //可能从侧边栏进来的
        return $this->fetch('task-item.html', [
            'id' => $id,
            'typeMap' => Task::typeMap(),
            'timerTypeMap' => Task::$timerTypeMap,
            'antForm' => $antForm,
            'ret' => $ret,
            'url' => $backUrl ?: U('admin/task/index')
        ]);
    }

    public function antForm()
    {
        \myphp::conType('text/html');
        $id = (int)$this->get('id');
        $ret = [
            'type' => $this->get('type'),
            'json' => ''
        ];
        if ($id != 0) {
            $ret = Task::fields('type,json')->where(['id' => $id])->one();
            if (!$ret) {
                return '';
            }
        }
        if (!empty($ret['type'])) {
            $ant = Task::ant($ret['type']);
            if ($ant === null) {
                return Task::err();
            }
            $antForm = $ant->form($ret['json'], $this->view);
        } else {
            $antForm = '';
        }
        return $antForm;
    }

    public function copy()
    {
        $id = (int)$this->get('id');
        if (!Task::toCopy($id)) {
            return self::fail(Task::err());
        }
        return Helper::outMsg('复制成功');
    }
    public function del()
    {
        $id = (int)$this->get('id');
        if (!Task::toDel($id)) {
            return self::fail(Task::err());
        }
        return Helper::outMsg('删除成功');
    }

    public function status()
    {
        $id = Q('id%d');
        $status = Q('status%d{0,1}');
        if (!Task::toStatus($id, $status)) {
            return self::fail(Task::err());
        }
        return self::ok();
        //Admin::updateAll(['status' => $status], ['id' => $id, 'id>1']); //初始管理账号不允许操作
        //return self::ok();
    }
}