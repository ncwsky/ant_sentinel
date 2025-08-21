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
    //表单渲染
    public function form(string $json, View $view = null): string;

    //处理表单数据
    public function json(array $data): string;

    //执行
    public function run(Task $task, string &$res = null): ?bool;

    public function after(Task $task, ?string $res, int $status, int $time = 0);
    public function before(Task $task);
}
