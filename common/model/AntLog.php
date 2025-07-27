<?php

declare(strict_types=1);

namespace common\model;

/**
 * Class AntLog
 * @package common\model
 *
 * @property int $id
 * @property int $a_id
 * @property string $content
 * @property int $ctime
 */
class AntLog extends \common\CommonModel
{
    // 当前操作数据库名表名
    protected static $dbName = 'db';
    protected static $tableName = 'ant_log';
    //主键
    protected $prikey = 'id';
    //自增键
    protected $autoIncrement = 'id';
    //表查询的字段
    protected $fields = 'id,a_id,content,ctime';
    //字段规则 未配置时将自动获取 $fieldRule $prikey $autoIncrement $fields
    protected $fieldRule = [
        'id' => ['type' => 'integer', 'rule' => ['d']],
        'a_id' => ['type' => 'integer', 'rule' => ['d']],
        'content' => ['type' => 'text', 'rule' => ['s'], 'def' => null],
        'ctime' => ['type' => 'integer', 'rule' => ['d'], 'def' => null]
    ];

    //字段扩展过滤规则 自定义
    protected $extRule = [];

}
