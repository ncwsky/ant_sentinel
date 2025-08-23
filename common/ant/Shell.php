<?php

declare(strict_types=1);

namespace common\ant;

use common\model\Task;
use myphp\Helper;
use myphp\View;

/**
 * 脚本
 */
class Shell implements AntInterface
{
    //表单渲染
    public function form(string $json, View $view = null): string
    {
        $data = ['json' => $json ? (array)json_decode($json, true) : []];
        $data['json']['data'] = isset($data['json']['data']) ? html_encode($data['json']['data']) : '';
        return $view->fetch('/ant_form/shell.html', $data);
    }

    //处理表单数据
    public function json(array $data): string
    {
        return is_array($data['json']) ? toJson($data['json']) : $data['json'];
    }

    //执行
    public function run(Task $task, string &$res = null): ?bool
    {
        $json = $task->json ? (array)json_decode($task->json, true) : [];

        $data = $json['data'] ?? null;

        if (!$data) {
            $res = null;
            return false;
        }
        //todo  执行

        $res = shell_exec($data);

        $ok = false;
        if ($res !== false) {
            //字符串匹配  正则匹配 todo
            if (!empty($json['fail_mark'])) {
                if (strpos($res, $json['fail_mark']) !== false) {
                    //todo 失败
                }
            } elseif (!empty($json['ok_mark'])) {
                if (strpos($res, $json['ok_mark']) !== false) {
                    //todo 成功  回调处理 可调用其他任务处理 这类标识 调用@task_id:111
                    $ok = true;
                }
            }
        } else {
            //todo 失败 请求失败
            $res = '';
            $ok = null;
        }
        return $ok;
    }

    public function after(Task $task, ?string $res, int $status)
    {

    }
    public function before(Task $task)
    {
        // TODO: Implement before() method.
    }
}
