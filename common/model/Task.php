<?php

declare(strict_types=1);

namespace common\model;

use myphp\Value;

/**
 * Class Task
 * @package common\model
 *
 * @property int $id
 * @property int $nongli
 * @property int $fixed
 * @property string $timer
 * @property string $type
 * @property string $week
 * @property string $month
 * @property string $day
 * @property string $hour
 * @property string $min
 * @property string $sec
 * @property string $name
 * @property string $content
 * @property int $last_time
 * @property int $next_time
 * @property int $status
 * @property int $ctime
 */
class Task extends \common\CommonModel
{
    // 当前操作数据库名表名
    protected static $dbName = 'db';
    protected static $tableName = 'task';
    //主键
    protected $prikey = 'id';
    //自增键
    protected $autoIncrement = 'id';
    //表查询的字段
    protected $fields = 'id,nongli,fixed,timer,type,week,month,day,hour,min,sec,name,content,last_time,next_time,status,ctime';
    //字段规则 未配置时将自动获取 $fieldRule $prikey $autoIncrement $fields
    protected $fieldRule = [
        'id' => ['type' => 'integer', 'rule' => ['d']],
        'nongli' => ['type' => 'integer', 'rule' => ['d'], 'def' => '0'],
        'fixed' => ['type' => 'integer', 'rule' => ['d'], 'def' => '0'],
        'timer' => ['type' => 'text', 'rule' => ['s', 'max' => 128], 'def' => null],
        'type' => ['type' => 'text', 'rule' => ['s', 'max' => 24]],
        'week' => ['type' => 'text', 'rule' => ['s', 'max' => 32], 'def' => '\'\''],
        'month' => ['type' => 'text', 'rule' => ['s', 'max' => 32], 'def' => '\'\''],
        'day' => ['type' => 'text', 'rule' => ['s', 'max' => 32], 'def' => '\'\''],
        'hour' => ['type' => 'text', 'rule' => ['s', 'max' => 32], 'def' => '\'\''],
        'min' => ['type' => 'text', 'rule' => ['s', 'max' => 32], 'def' => '\'\''],
        'sec' => ['type' => 'text', 'rule' => ['s', 'max' => 32], 'def' => '\'\''],
        'name' => ['type' => 'text', 'rule' => ['s', 'max' => 64], 'def' => null],
        'content' => ['type' => 'text', 'rule' => ['s']],
        'last_time' => ['type' => 'integer', 'rule' => ['d'], 'def' => null],
        'next_time' => ['type' => 'integer', 'rule' => ['d'], 'def' => null],
        'status' => ['type' => 'integer', 'rule' => ['d'], 'def' => '1'],
        'ctime' => ['type' => 'integer', 'rule' => ['d'], 'def' => null]
    ];

    //字段扩展过滤规则 自定义
    protected $extRule = [];

    public static $typeMap = [
        'http' => 'Url请求',
        'shell' => '脚本命令'
    ];

    public static $statusMap = [
        self::STATUS_OK => '正常',
        self::STATUS_NO => '禁用',
    ];

    /**
     * @param array $params
     * @param Task|null $self
     * @return Task
     */
    public static function createQuery(array $params = [], Task $self = null): Task
    {
        $map = [];
        $id = $params['id'] ?? 0;
        if ($id) {
            $map = ['id' => $id];
        } else {
            $status = Value::get($params, 'status', '%d', 99);
            if ($status != 99) $map['status'] = $status;
            $type = Value::get($params, 'type', '%s');
            if ($type) $map['type'] = $type;

            $nongli = Value::get($params, 'nongli', '%d', 99);
            if ($nongli != 99) $map['nongli'] = $nongli;
            $fixed = Value::get($params, 'fixed', '%d', 99);
            if ($fixed != 99) $map['fixed'] = $fixed;

            $name = trim($params['name'] ?? '');
            if ($name) $map['name::like'] = '%' . $name . '%';
            $content = trim($params['content'] ?? '');
            if ($content) $map['content::like'] = '%' . $content . '%';
        }
        if ($self instanceof self) {
            $query = $self->where($map);
        } else {
            $query = self::where($map);
        }
        return $query;
    }


    public static function toSave(array $data, int $id = 0, bool $hasRole = true): ?Task
    {
        if ($id) {
            $task = self::create()->where(['id' => $id])->one();
            if (!$task) {
                return self::errNil('数据无效');
            }
        } else {
            $task = new self();
        }

        if (empty($data['name'])) {
            $data['name'] = $data['username'];
        }

        $task->setData($data);
        if (false === $task->save()) {
            return self::errNil(self::err());
        }
        return $task;
    }

    public static function toDel(int $id): ?bool
    {
        TaskLog::delAll(['task_id' => $id]);
        self::delAll(['id' => $id]);
        return true;
    }

    public static function toStatus(int $id, $status): ?bool
    {
        self::updateAll(['status' => $status], ['id' => $id]);
        return true;
    }
}
