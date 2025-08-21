<?php

declare(strict_types=1);

namespace common\ant;

use common\model\Task;
use myphp\Helper;
use myphp\View;

/**
 * 任务类型接口
 */
class Http implements AntInterface
{
    //表单渲染
    public function form(string $json, View $view = null): string
    {
        $data = ['json' => json_decode($json, true)];
        return $view->fetch('/ant_form/http.html', $data);
    }

    //处理表单数据
    public function json(array $data): string
    {
        $json = is_array($data['json']) ? toJson($data['json']) : $data['json'];
        return $json;
    }

    //执行
    public function run(Task $task, string &$res = null): ?bool
    {
        $json = $task->json ? (array)json_decode($task->json, true) : [];
        $method = $json['method'] ?? 'get';
        $url = $json['url'] ?? '';
        $data = $json['data'] ?? null;
        $timeout = isset($json['timeout'] ) ? (int)$json['timeout'] : 30;
        $redirect = isset($json['redirect'] ) ? (int)$json['redirect'] : 0;
        $header = $json['header'] ?? '';
        if (!$url) {
            $res = null;
            return false;
        }
        $opt = [];
        if ($redirect > 0) {
            $opt['redirect'] = $redirect;
        }
        $res = \Http::curlSend($url, $method, $data, $timeout, $header, $opt);

        $ok = false;
        if ($res !== false) {
            //字符串匹配   json解析处理匹配  正则匹配 todo
            $resType = $json['res_type'] ?? '';
            if ($resType == 'json') {
                $ret = json_decode($res, true);
                if (!empty($json['fail_mark']) && isset($json['fail_val']) && $json['fail_val'] !== '') {
                    if (Helper::getValue($ret, $json['fail_mark']) == $json['fail_val']) {
                        //todo 失败
                    }
                } elseif (!empty($json['ok_mark']) && isset($json['ok_val']) && $json['ok_val'] !== '') {
                    if (Helper::getValue($ret, $json['ok_mark']) == $json['ok_val']) {
                        //todo 成功  回调处理 可调用其他任务处理 这类标识 调用@task_id:111
                        $ok = true;
                    }
                }
            } else {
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
            }
        } else {
            //todo 失败 请求失败
            $res = '';
            $ok = null;
        }
        return $ok;
    }

    public function after(Task $task, ?string $res, int $status, int $time = 0)
    {

    }
    public function before(Task $task)
    {
        // TODO: Implement before() method.
    }
}
