<?php

namespace process;

use Webman\Channel\Client;
use Workerman\Connection\TcpConnection;
use Workerman\Timer;

class Luckysheet
{

    protected $connections = [];

    public function __construct()
    {
    }

    public function onConnect(TcpConnection $connection)
    {
        echo "onConnect\n";
    }

    public function onWebSocketConnect(TcpConnection $connection, $http_buffer)
    {
        echo "onWebSocketConnect\n";
        $data1 = '{"message":"连接成功","type":"0","status":"0"}';
        $connection->send($data1);
        $data2 = '{"data":"","message":"反馈以前操作信息","type":"4","status":"0"}';
        $connection->send($data2);

        $key = $this->getUid($connection->getLocalIp(), $connection->getLocalPort(), $connection->worker->workerId, $connection->worker->id, $connection->id);

        $this->connections[$key] = $connection;
    }

    /*
     * {
    createTime: 命令发送时间
    data:{} 修改的命令
    id: "7a"   websocket的id
    returnMessage: "success"
    status: "0"  0告诉前端需要根据data的命令修改  1无意义
    type: 0：连接成功，1：发送给当前连接的用户，2：发送信息给其他用户，3：发送选区位置信息，999：用户连接断开
    username: 用户名
    }

     * mAÂ EOÃ^¨¸´r.*â¥ôúqÁ¼?ïgR èÎ8c._uÁ*efý ÞââfvÍñ@+[¸&Ï¬#àA@*^ò.Ü<òD¬t²ûWØßÖþT· ÷?a«×kDZô 5Þk(KOâ8Ã´¾hC·R bl±Ý uÛW
     */
    public function onMessage(TcpConnection $connection, $data)
    {

        $key = $this->getUid($connection->getLocalIp(), $connection->getLocalPort(), $connection->worker->workerId, $connection->worker->id, $connection->id);

        $return = [];
        $return['createTime'] = time();
        $return['data'] = null;
        $return['returnMessage'] = 'success';
        $return['status'] = '1';
        $return['type'] = 0;
        $return['id'] = $key;
        $return['username'] = $key;

        if ($data == 'rub') {
            //心跳不回复
        } else {
            //字符集编码错误
            $content = mb_convert_encoding($data, 'ISO-8859-1', 'utf-8');
            // $out是json格式
            $out = urldecode(gzdecode($content));
            var_dump($out);

            //单线程版本写法，多线程需要channel通信
            $this->broadcast($key, $out);

            $connection->send(json_encode($return));
        }
    }

    public function onClose(TcpConnection $connection)
    {
        echo "onClose\n";
    }

    public function getUid($local_ip, $local_port, $workerId, $worker_id, $connection_id)
    {
        $str = $local_ip . $local_port . $workerId . $worker_id . $connection_id;
        return md5($str);
    }

    public function broadcast($key, $data)
    {
        foreach ($this->connections as $k => $connection) {
            if ($k !== $key) {
                $connection->send($data);
            }
        }
    }
}
