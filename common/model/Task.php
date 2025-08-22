<?php

declare(strict_types=1);

namespace common\model;

use common\ant\AntInterface;
use myphp\Value;
use Workerman\Crontab\Crontab;

/**
 * Class Task
 * @package common\model
 *
 * @property int $id
 * @property int $nongli
 * @property string $timer_type
 * @property string $timer
 * @property string $type
 * @property string $week
 * @property string $month
 * @property string $day
 * @property string $hour
 * @property string $min
 * @property string $sec
 * @property string $name
 * @property string $json
 * @property string $last_res
 * @property int $last_status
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
    protected $fields = 'id,nongli,timer_type,timer,type,week,month,day,hour,min,sec,name,json,last_res,last_status,last_time,next_time,status,ctime';
    //字段规则 未配置时将自动获取 $fieldRule $prikey $autoIncrement $fields
    protected $fieldRule = [
        'id' => ['type' => 'integer', 'rule' => ['d']],
        'nongli' => ['type' => 'integer', 'rule' => ['d'], 'def' => '0'],
        'timer_type' => ['type' => 'text', 'rule' => ['s', 'max' => 12]],
        'timer' => ['type' => 'text', 'rule' => ['s', 'max' => 128]],
        'type' => ['type' => 'text', 'rule' => ['s', 'max' => 24]],
        'week' => ['type' => 'text', 'rule' => ['s', 'max' => 32], 'def' => ''],
        'month' => ['type' => 'text', 'rule' => ['s', 'max' => 32], 'def' => ''],
        'day' => ['type' => 'text', 'rule' => ['s', 'max' => 32], 'def' => ''],
        'hour' => ['type' => 'text', 'rule' => ['s', 'max' => 32], 'def' => ''],
        'min' => ['type' => 'text', 'rule' => ['s', 'max' => 32], 'def' => ''],
        'sec' => ['type' => 'text', 'rule' => ['s', 'max' => 32], 'def' => ''],
        'name' => ['type' => 'text', 'rule' => ['s', 'max' => 64]],
        'json' => ['type' => 'text', 'rule' => ['s']],
        'last_res' => ['type' => 'text', 'rule' => ['s'], 'def' => ''],
        'last_status' => ['type' => 'integer', 'rule' => ['d'], 'def' => '1'],
        'last_time' => ['type' => 'integer', 'rule' => ['d'], 'def' => '0'],
        'next_time' => ['type' => 'integer', 'rule' => ['d'], 'def' => '0'],
        'status' => ['type' => 'integer', 'rule' => ['d'], 'def' => '1'],
        'ctime' => ['type' => 'integer', 'rule' => ['d']]
    ];

    //字段扩展过滤规则 自定义
    protected $extRule = [];

    const STATUS_END = -1; //已结束 主要用于固定时间任务

    public static $statusMap = [
        self::STATUS_OK => '正常',
        self::STATUS_NO => '禁用',
        self::STATUS_END => '已结束'
    ];

    public static function typeMap(): array
    {
        $data = [];
        $typeList = self::typeList();
        foreach ($typeList as $type => $v) {
            $data[$type] = $v['name'];
        }
        return $data;
    }

    public static function typeList(): array
    {
        static $typeMap;
        if ($typeMap !== null) {
            return $typeMap;
        }
        $typeMap = GetC('type_map');
        $typeMapExt = GetC('type_map_ext');
        if ($typeMapExt) {
            $typeMap = array_merge($typeMapExt, $typeMap); //优先默认配置
        }
        return $typeMap;
    }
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
            $json = trim($params['json'] ?? '');
            if ($json) $map['json::like'] = '%' . $json . '%';
        }
        if ($self instanceof self) {
            $query = $self->where($map);
        } else {
            $query = self::where($map);
        }
        return $query;
    }

    public static function toSave(array $data, int $id = 0): ?Task
    {
        if ($id) {
            $task = self::create()->where(['id' => $id])->one();
            if (!$task) {
                return self::errNil('数据无效');
            }
        } else {
            $task = new self();
            $data['ctime'] = time();
        }
        $timers = ['sec', 'min', 'hour', 'day', 'month', 'week'];
        foreach ($timers as $timer) {
            if (!isset($data[$timer])) {
                $data[$timer] = '';
            } else {
                $data[$timer] = trim($data[$timer]);
            }
        }

        try {
            $data['timer'] = self::makeTimer($data);
            $task->setData($data);
            $ant = self::ant($task->type);
            $task->json = $ant->json($data);
        } catch (\Exception $e) {
            return self::errNil($e->getMessage());
        }
        if (!$task->json) {
            return self::errNil('任务配置内容无效');
        }
        if (false === $task->save()) {
            return self::errNil(self::err());
        }
        return $task;
    }

    public static function parser($str, $min, $max): ?string
    {
        $okVal = function ($val) use ($min, $max) {
            if (!is_numeric($val)) {
                return false;
            }
            $val = (int)$val;
            return $val >= $min && $val <= $max;
        };
        if (strpos($str, ',')) { //多个 | 范围
            $vals = explode(',', $str);
            foreach ($vals as $val) {
                if (!$okVal($val)) {
                    return null;
                }
            }
            return $str;
        } elseif (strpos($str, '-')) { //多个 | 范围
            $vals = explode('-', $str);
            foreach ($vals as $val) {
                if (!$okVal($val)) {
                    return null;
                }
            }
            return $str;
        } elseif (strpos($str, '~')) { //随机
            $vals = explode('~', $str);
            foreach ($vals as $k => $val) {
                $vals[$k] = (int)$vals[$k];
                if (!$okVal($val)) {
                    return null;
                }
            }
            return (string)mt_rand($vals[0], $vals[1]);
        } elseif ($str) {
            if (!$okVal($str)) {
                return null;
            }
            return $str;
        }
        return '*';
    }
    public static function makeTimer(array &$data): string
    {
        if (empty($data['timer_type'])) {
            throw new \RuntimeException('定时配置方式无效');
        }
        if ($data['timer_type'] == 'fixed') {
            if (empty($data['run_time'])) {
                throw new \RuntimeException('定时时间无效');
            }
            $data['next_time'] = strtotime($data['run_time']);
            if ($data['next_time'] <= time()) {
                throw new \RuntimeException('定时时间已过');
            }
            return ltrim(date('s', $data['next_time']), '0')
                . ' ' . ltrim(date('i', $data['next_time']), '0') //分
                . ' ' . date('G', $data['next_time']) //小时
                . ' ' . date('j', $data['next_time']) //天
                . ' ' . date('n', $data['next_time']) //月
                . ' *'; //周  . date('w', $data['next_time'])
        }
        $sec = self::parser($data['sec'], 0, 59);
        if ($sec === null) {
            throw new \RuntimeException('秒配置项无效');
        }
        $min = self::parser($data['min'], 0, 59);
        if ($min === null) {
            throw new \RuntimeException('分钟配置项无效');
        }
        $hour = self::parser($data['hour'], 0, 23);
        if ($hour === null) {
            throw new \RuntimeException('小时配置项无效');
        }
        $week = self::parser($data['week'], 0, 6);
        if ($week === null) {
            throw new \RuntimeException('周配置项无效');
        }
        $month = self::parser($data['month'], 1, 12);
        if ($month === null) {
            throw new \RuntimeException('月份配置项无效');
        }
        $day = self::parser($data['day'], 1, 31);
        if ($day === null) {
            throw new \RuntimeException('日期配置项无效');
        }

        $timer = $min . ' ' . $hour . ' ' . $day . ' ' . $month . ' ' . $week;
        if ($sec != '*') {
            $timer = $sec . ' ' . $timer;
        }
        return $timer;
    }

    public static function toCopy(int $id): ?bool
    {
        $data = self::where(['id' => $id])->one();
        if ($data) {
            $data['name'] = $data['name'] . '_copy';
            $data['last_res'] = '';
            $data['last_status'] = 0;
            $data['last_time'] = 0;
            $data['status'] = 0;
            $data['ctime'] = time();
            unset($data['id']);
            self::insert($data);
        }
        return true;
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

    public static function ant(string $type): ?AntInterface
    {
        $typeList = self::typeList();
        if (!isset($typeList[$type])) {
            return self::errNil('任务类型不存在');
        }
        try {
            $class = $typeList[$type]['class'];
            $ant = new $class();
        } catch (\Exception|\Error $e) {
            return self::errNil('任务类型无效'.$class.': '.$e->getMessage());
        }
        if (!$ant instanceof AntInterface) { //不是指定的接口类
            return self::errNil('任务类型不匹配AntInterface接口类');
        }
        return $ant;
    }

    /**
     * 执行任务
     * @param int $id
     * @return void
     */
    public static function run(int $id)
    {
        $res = '';
        try {
            $task = Task::create()->fields('id,type,name,json')->where(['id' => $id])->one();
            if (!$task || $task->status != self::STATUS_OK) {
                throw new \Exception('任务不存在或已启用');
            }
            $task->last_time = time();

            $ant = Task::ant($task->type);
            if ($ant === null) {
                throw new \Exception(Task::err());
            }

            $ant->before($task);
            $task->last_status = (int)$ant->run($task, $res);
            $ant->after($task, $res, $task->last_status);
        } catch (\Exception|\Error $e) {
            toLog($id . ': ' . $e->getMessage());
            if (isset($task)) {
                $task->last_status = 0;
            }
        }
        if (isset($task)) {
            try {
                $task->save(null, null);
                TaskLog::toSave($task->id, $task->name, $res, $task->last_status);
            } catch (\Exception|\Error $e) {
                toLog($id . ': 更新报错 ' . $e->getMessage());
            }
        }
    }

    private static function newCrontab(int $id, string $timer): int
    {
        $crontab = new \Workerman\Crontab\Crontab($timer, function () use ($id) {
            self::run($id);
        }, $id); //把任务id记录到定时名称里
        return $crontab->getId();
    }

    /**
     * 任务定时
     * @param int|null $workerId
     * @return void
     */
    public static function toCrontab(int $workerId = null): void
    {
        if ($workerId !== 0) { //仅在第一进程里处理定时
            return;
        }
        $tasks = self::fields('id,timer,next_time')->where(['status' => self::STATUS_OK])->idx('id')->all();
        $crontabAll = Crontab::getAll();
        //检测已有定时
        foreach ($crontabAll as $timerId => $crontab) {
            $id = (int)$crontab->getName();
            if (isset($tasks[$id])) {
                if ($tasks[$id]['timer'] != $crontab->getRule()) { //定时规则有变动
                    Crontab::remove($timerId); //移除旧的定时

                    self::newCrontab($id, $tasks[$id]['timer']); //生成新的定时
                }
                unset($tasks[$id]); //移除已有任务数据
            } else { //移除定时
                Crontab::remove($timerId);
            }
        }
        //添加新的定时
        foreach ($tasks as $id => $task) {
            self::newCrontab($id, $task['timer']);
        }
    }
}
