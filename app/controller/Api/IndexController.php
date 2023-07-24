<?php

namespace app\controller\Api;


use support\Request;
use support\Redis;
use Exception;
use app\controller\Api\BaseController;
use app\model\Admin;
use support\Db;

class IndexController extends BaseController
{
    public function test(Request $request)
    {
        try {

//            Redis::

            $key = 'zx_5';

            Redis::zAdd($key, 1, 11);
            Redis::zAdd($key, 2, 22);
            Redis::zAdd($key, 3, 33);
            Redis::zAdd($key, 4, 44);
            Redis::zAdd($key, 5, 55);
            Redis::zAdd($key, 6, 66);

            $queue_name = '彩超检查';
            $queue_key = md5($queue_name);

            $key_name = 'his_queue:' . $queue_key . ':' . date('Ymd');
            Redis::set($key_name, 1);

            p('队列数为：' . Redis::zCard($key));
            Redis::ZREM($key, 66);
            p('队列数为：' . Redis::zCard($key));
            p('队列位置：' . Redis::zRevRank($key, 22));
            Redis::ZREM($key, 22);
            p('队列位置：' . Redis::zRevRank($key, 22));


            $tj = DB::connection('sqlsrv')->table('VW_HIS_TJXMZTJK');
            $tj = $tj->forPage(1, 10);
            return json($tj->get()->toArray()) ;

//            if(apcu_enabled()){
//                p('ok');
//            }else{
//                p('no');
//            }
//            echo '写入apuc前内存：' . (memory_get_usage() / 1024 / 1024) . 'M' . PHP_EOL;
//            #写入十万数据缓存并取出，看内存消耗
//            for ($i = 0; $i <= 100000; $i++) {
//                apcu_add('key' . $i, $i);
//            }
//            echo '写入apuc后内存：' . (memory_get_usage() / 1024 / 1024) . 'M' . PHP_EOL;
//            for ($i = 0; $i <= 100000; $i++) {
////                echo apcu_fetch('key' . $i);
//            }
//            echo '读取apuc后内存：' . (memory_get_usage() / 1024 / 1024) . 'M' . PHP_EOL;

        } catch (Exception $e) {
            return json(['msg' => $e->getMessage()]);
        }
    }

    public function index(Request $request)
    {
        return response('hello webman');
    }

    public function view(Request $request)
    {
        return view('index/view', ['name' => 'webman']);
    }

    public function json(Request $request)
    {
        $in = $request->rawBody();
        $res = json_decode(urldecode(gzdecode($in)), true);
        return json($res);
    }
}
