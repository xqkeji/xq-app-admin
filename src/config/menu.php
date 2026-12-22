<?php
return [
    'admin' => [
        'title' => '系统管理',
        'children' => [
			[
                'url' => 'dept/admin',
                'title' => '部门管理',
                'icon' => 'bi bi-building',
            ],
            [
                'url' => 'user/admin',
                'title' => '管理员管理',
                'icon' => 'bi bi-person-fill',
            ],
            [
                'url' => 'user_role/admin',
                'title' => '角色管理',
                'icon' => 'bi bi-people-fill',
            ],
            [
                'url' => 'loger/admin',
                'title' => '日志管理',
                'icon' => 'bi bi-activity',
            ],
            [
                'url' => 'config/update_config',
                'title' => '系统配置',
                'icon' => 'bi bi-gear-fill',
            ],
            [
                'url' => 'email/admin',
                'title' => '邮箱配置',
                'icon' => 'bi bi-envelope-paper',
            ],
			[
                'url' => 'ip_whitelist/admin',
                'title' => 'IP白名单管理',
                'icon' => 'bi bi-emoji-smile',
            ],
            [
                'url' => 'config/update_cache',
                'title' => '更新缓存',
                'icon' => 'bi bi-arrow-repeat',
            ],
            
            [
                'url' => '#',
                'title' => '附件管理',
                'icon' => 'bi bi-paperclip',
                'open' => true,
                'children' => [
                    [
                        'url' => 'attach/admin',
                        'title' => '文档/封面图附件管理',
                        'icon' => 'bi bi-file-earmark-text',
                    ],
                    [
                        'url' => 'editor/admin',
                        'title' => '编辑器附件管理',
                        'icon' => 'bi bi-pencil-square',
                    ],
                ],
            ],
            [
                'url' => 'user/change_password',
                'title' => '修改密码',
                'icon' => 'bi bi-key-fill',
            ],
            [
                'url' => 'user/twofactor',
                'title' => '二次验证',
                'icon' => 'bi bi-shield-lock-fill',
            ],
			[
                'url' => 'user/twofactorunbind',
                'title' => '解绑二次验证',
                'icon' => 'bi bi-shield-slash-fill',
            ],
            [
                'url' => 'user/logout',
                'title' => '退出登录',
                'class' => 'xq-logout',
                'icon' => 'bi bi-sign-turn-left-fill',
            ],
            
        ],
    ],
];