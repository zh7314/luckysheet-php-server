<?php


namespace App\util;


interface GlobalCode
{
    //接口返回成功
    const SUCCESS = 200;
    //返回错误
    const FAIL = 400;
    //需要授权
    const GRANT = 401;
    //数据库 状态定义 10 正常 99删除
    const NORMAL = 10;
    const DELETE = 99;

    //上传文件总路径
    const UPLOAD_URL = 'upload';

    const IS_DELETE = 'is_delete';
    //后台token名称
    const API_TOKEN = 'X-Token';
    const TOKEN_TIME = 10 * 3600;

    //订单状态相关 order_status 10默认 30支付成功 90退款成功 99取消 订单完成100
    const ORDER_DEFAULT = 10;
    const ORDER_PAY_OK = 30;
    const ORDER_REFUND_OK = 90;
    const ORDER_CANCEL = 99;
    const ORDER_OK = 100;

    //订单支付相关 pay_status 10默认未支付30成功99失败
    const PAY_DEFAULT = 10;
    const PAY_OK = 30;
    const PAY_CANCEL = 99;

    //定义debug开启判断的字符
    const DEBUG = 'yida';

    //银联accessToken存活时间是3600
    const UNIONPAY_TIME = 3600;
    const UNIONPAY_TOKEN = 'unionpay_token';
}
