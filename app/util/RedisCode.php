<?php


namespace App\util;


interface RedisCode
{
    //登录ttl存活时间
    const LOGIN_TTL = 3600 * 24 * 7;
    //token名称
    const TOKEN_NAME = 'YDToken';
    //token ttl自动刷新时间
    const TOKEN_TTL_REFRESH = 3600;
    //微信token名称
    const WX_TOKEN = 'wx_token';
    //微信token存活时间,微信是默认是7200秒，避免问题
    const WX_TOKEN_TIME = 7000;
    //五分钟存活时间
    const FIVE_TTL = 5 * 60;
    //短信存活时间
    const SURVIVAL = 60;

    //登录 redis的key
    const LOGIN = 'login:';
    //登录redis 注册key
    const REGISTER = 'register:';
    /*
     * 阿里短信基础头
     * 不同类型短信相关key头
     */
    const ALI_BASE = 'alisms:';
    //阿里短信模板签名
    const ALI_SIGN = '上海医大';
    //提交预约短信验证
    const APPOINT = 'appoint:';
    //绑定身份证号短信
    const IDCARD = 'idcard:';
    //体检身份手机认证
    const TIJIAN = 'tijian:';
    //金蝶互联网医院代发短信
    const KINGDEE = 'kingdee:';
}
