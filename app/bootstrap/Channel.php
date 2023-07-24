<?php

namespace app\bootstrap;

use Webman\Bootstrap;
use Webman\Channel\Client;
use Workerman\Timer;

class Channel implements Bootstrap
{
    public static function start($worker)
    {
        // 只给webman进程设置订阅
        if (!$worker || $worker->name !== 'webman') return;
        Client::connect('127.0.0.1', 2206);
        // 要订阅的事件名称（名称可以为任意的数字和字符串组合）
        $event_name = 'event_luckysheet';
        // 订阅某个自定义事件并注册回调，收到事件后会自动触发此回调
        Client::on($event_name, function ($event_data) {
            var_dump($event_data);
        });
    }
}
