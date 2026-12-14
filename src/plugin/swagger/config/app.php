<?php

return [
    'debug' => true,
    'controller_suffix' => 'Controller',
    'controller_reuse' => false,
    'version' => '1.0.0',
    // swagger配置
    'swagger' => [
        // swagger应用分组，支持插件和主应用，下面两个demo可删除
        'groups' => [
            [
                // 分组标题
                'title' => 'admin',
                // 分组描述
                'description' => '让开发变得更简单、更通用、更流行。',
                // 扫描指定应用目录，每个应用的OA\Info信息，必须且只能存在一个，所以建议写在每个应用控制器继承的 BaseController.php 上
                'scan_path' => base_path('app/admin'),
            ],
        ],
        // 是否登录功能
        'login' => [
            // 是否开启
            'enable' => false,
            // 登录验证接口, 为空时使用默认。支持内链（/v1/core/login）和外链(http://xxx.com/v1/core/login)
            'check_url' => '',
            // 登录验证接口为空时，默认登录用户名
            'username' => 'cdyun',
            // 登录验证接口为空时，默认登录密码
            'password' => 'swagger'
        ],
        // 自定义 Processor 配置
        'processor' => [
            // 响应
            'response' => [
                //  返回码
                'code' => [
                    'success' => (int)env('code.success_code', 0),
                    'error' => (int)env('code.error_code', -1),
                ],
            ],
            // 认证
            'auth' => [
                'type' => 'bearer', // 类型：[bearer（默认值）, basic, apiKey]
                'apiKey' => 'X-Api-Key', // apiKey认证字段名称
            ],
            // 分页
            'pagination' => [
                'page_field' => 'page', // 页码字段名称
                'page_default' => 1, // 页码默认值
                'size_field' => 'size', // 每页数量字段名称
                'size_default' => 20, // 每页数量默认值
            ]
        ]
    ],
];
