<?php

declare(strict_types=1);

namespace common\model;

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

}
