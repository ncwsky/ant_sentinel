<?php

declare(strict_types=1);

namespace common\model;

use myphp\Value;

/**
 * Class TaskLog
 * @package common\model
 *
 * @property int $id
 * @property int $task_id
 * @property string $name
 * @property string $content
 * @property int $ctime
 */
class TaskLog extends \common\CommonModel
{
    // 当前操作数据库名表名
    protected static $dbName = 'db';
    protected static $tableName = 'task_log';
    //主键
    protected $prikey = 'id';
    //自增键
    protected $autoIncrement = 'id';
    //表查询的字段
    protected $fields = 'id,task_id,name,content,ctime';
    //字段规则 未配置时将自动获取 $fieldRule $prikey $autoIncrement $fields
    protected $fieldRule = [
        'id' => ['type' => 'integer', 'rule' => ['d']],
        'task_id' => ['type' => 'integer', 'rule' => ['d']],
        'name' => ['type' => 'text', 'rule' => ['s', 'max' => 64], 'def' => null],
        'content' => ['type' => 'text', 'rule' => ['s'], 'def' => null],
        'ctime' => ['type' => 'integer', 'rule' => ['d'], 'def' => null]
    ];

    //字段扩展过滤规则 自定义
    protected $extRule = [];

    public static function toSave($uid, $money, $ways, $des='', $ext=''){
        if ($ext === '' && self::$extJson) {
            $ext = self::$extJson;
            self::$extJson = '';
        }
        if (is_array($ext)) $ext = toJson($ext);

        $currMoney = 0;
        if (self::$currMoney === null) {
            $currMoney = User::getBalance($uid);
        } else {
            $currMoney = self::$currMoney;
            self::$currMoney = null;
        }
        //记录明细
        self::$time = 0; //重置
        $id = self::insert(['uid' => $uid, 'ways' => $ways, 'money' => $money, 'curr_money' => $currMoney, 'des' => $des, 'ext' => $ext, 'ctime' => date("Y-m-d H:i:s", self::$time ? self::$time : time())]);
        if (!$id) {
            $err = '余额明细记录失败:' . \myphp::err();
            self::err($err);
            toLog($err, 'user');
            return false;
        }
        return $id;
    }

    /**
     * @param array $params
     * @param null $self
     * @return AntLog|null
     */
    public static function createQuery(array $params=[], $self=null){
        $map = [];
        $a_id = $params['a_id']??0;
        if ($a_id) $map = ['a_id' => $a_id];

        $_GET['start'] = Value::get($params, 'start','date', date("Y-m-d", strtotime('-3 month')).' 00:00:00');
        $_GET['end'] = Value::get($params, 'end', 'date', date("Y-m-d").' 23:59:59');
        $map['ctime::>='] = strtotime($_GET['start']);
        $map['ctime::<='] = strtotime($_GET['end'] );

        if ($self instanceof self) {
            $query = $self->where($map);
        } else {
            $query = self::where($map);
        }
        return $query;
    }
}
