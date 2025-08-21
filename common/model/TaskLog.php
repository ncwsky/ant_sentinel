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
 * @property int $status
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
    protected $fields = 'id,task_id,name,content,status,ctime';
    //字段规则 未配置时将自动获取 $fieldRule $prikey $autoIncrement $fields
    protected $fieldRule = [
        'id' => ['type' => 'integer', 'rule' => ['d']],
        'task_id' => ['type' => 'integer', 'rule' => ['d']],
        'name' => ['type' => 'text', 'rule' => ['s', 'max' => 64], 'def' => null],
        'content' => ['type' => 'text', 'rule' => ['s'], 'def' => null],
        'status' => ['type' => 'integer', 'rule' => ['d'], 'def' => null],
        'ctime' => ['type' => 'integer', 'rule' => ['d'], 'def' => null]
    ];

    //字段扩展过滤规则 自定义
    protected $extRule = [];

    public static function toSave(int $task_id, string $name, $content, ?int $status, int $time = 0)
    {
        if(!$task_id){
            return self::errNil('任务id无效');
        }
        if ($status === null) {
            $status = -1;
        }
        $content = is_scalar($content) && !is_bool($content) ? (string)$content : toJson($content);
        $id = self::insert(['task_id' => $task_id, 'name' => $name, 'content' => $content, 'status' => $status, 'ctime' => $time ?: time()]);
        if (!$id) {
            $err = 'log记录失败:' . \myphp::err();
            toLog($err, 'log');
            return self::errNil($err);
        }
        return $id;
    }

    /**
     * @param array $params
     * @param null $self
     * @return TaskLog|null
     */
    public static function createQuery(array $params=[], $self=null){
        $map = [];
        $task_id = $params['task_id'] ?? 0;
        if ($task_id) $map = ['task_id' => $task_id];

        $_GET['start'] = Value::get($params, 'start', 'date', date("Y-m-d", strtotime('-3 month')) . ' 00:00:00');
        $_GET['end'] = Value::get($params, 'end', 'date', date("Y-m-d") . ' 23:59:59');
        $map['ctime::>='] = strtotime($_GET['start']);
        $map['ctime::<='] = strtotime($_GET['end']);

        if ($self instanceof self) {
            $query = $self->where($map);
        } else {
            $query = self::where($map);
        }
        return $query;
    }
}
