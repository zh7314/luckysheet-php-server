<?php

namespace process;

use Workerman\Timer;
use Webman\Channel\Client;

class ChannelClient
{
    public function __construct()
    {
        Client::connect('127.0.0.1', 2206);
        // 要订阅的事件名称（名称可以为任意的数字和字符串组合）
        $event_name = 'event_luckysheet';
        // 订阅某个自定义事件并注册回调，收到事件后会自动触发此回调
        Client::on($event_name, function ($event_data) {
            var_dump($event_data);
        });
        // 每秒发布一次事件
        Timer::add(3, function () {
            // 要发布的事件名称
            $event_name = 'event_luckysheet';
            // 事件数据（数据格式可以为数字、字符串、数组），会传递给客户端回调函数作为参数
            // $event_data = array('some data.', 'some data..');
            $event_data = uniqid().'------'.date('Y-m-d H:i:s');
            // 发布某个自定义事件，订阅这个事件的客户端会收到事件数据，并触发客户端对应的事件回调
            Client::publish($event_name, $event_data);
        });
    }
}
