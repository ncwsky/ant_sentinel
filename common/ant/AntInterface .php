<?php

declare(strict_types=1);

namespace common\ant;

use common\model\Task;

/**
 * 任务类型接口
 */
interface AntInterface
{
    //表单渲染
    public function form(string $json): string;

    //处理表单数据
    public function data(Task $task): string;

    //执行
    public function run(Task $task, string &$res): bool;

    public function atfer(Task $task, string $res, int $status, int $time = 0);
    public function before(Task $task);
}
