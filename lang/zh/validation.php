<?php

return [
    'email' => ':attribute 必须是有效的电子邮箱地址。',
    'max' => [
        'string' => ':attribute 不能超过 :max 个字符。',
        'numeric' => ':attribute 不能大于 :max。',
        'file' => ':attribute 不能超过 :max KB。',
        'array' => ':attribute 不能超过 :max 项。',
    ],
    'min' => [
        'string' => ':attribute 至少需要 :min 个字符。',
        'numeric' => ':attribute 不能小于 :min。',
        'file' => ':attribute 至少为 :min KB。',
        'array' => ':attribute 至少需要 :min 项。',
    ],
    'required' => ':attribute 为必填项。',
    'string' => ':attribute 必须是文本。',
    'regex' => ':attribute 格式不正确。',

    'attributes' => [
        'name' => '姓名',
        'email' => '电子邮箱',
        'phone' => '电话号码',
        'subject' => '主题',
        'message' => '留言内容',
    ],
];
