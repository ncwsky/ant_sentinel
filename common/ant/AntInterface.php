<?php

declare(strict_types=1);

namespace common\ant;

use common\model\Task;
use myphp\View;

/**
 * 任务类型接口
 */
interface AntInterface
{
    /**
     * 表单渲染
     * @param string $json 配置内容
     * @param View|null $view html解析渲染
     * @return string
     */
    public function form(string $json, View $view = null): string;

    /**
     * 处理表单数据
     * @param array $data 表单提交数据
     * @return string
     */
    public function json(array $data): string;

    /**
     * 执行
     * @param Task $task 任务数据对象 id,timer_type,type,week,month,day,hour,min,sec,name,json,last_time
     * @param string|null $res 执行的结果 用于日志记录
     * @return bool|null
     */
    public function run(Task $task, string &$res = null): ?bool;

    /**
     * 执行后处理
     * @param Task $task 任务数据对象
     * @param string|null $res 执行的结果
     * @param int $status 执行的结果状态
     * @return mixed
     */
    public function after(Task $task, ?string $res, int $status);

    /**
     * 执行前处理
     * @param Task $task 任务数据对象
     * @return mixed
     */
    public function before(Task $task);
}
