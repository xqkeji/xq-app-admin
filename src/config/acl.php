<?php
return [
    'admin' => [
        'auth' => [
            'user' => [
                'admin',
                'add',
                'edit',
                'delete',
                'change',
                'b_delete',
                'twofactorunbind',
            ],
            'user_role' => [
                'admin',
                'add',
                'edit',
                'delete',
                'change',
                'b_delete',
            ],
            'config' => [
                'update_config',
                'update_cache',
            ],
            'email' => [
                'admin',
                'add',
                'edit',
                'delete',
                'change',
                'b_delete',
                'batch_test',
            ],
            'loger' => [
                'admin',
            ],
            'attach' => [
                'admin',
                'delete',
                'b_delete',
            ],
            'editor' => [
                'admin',
                'delete',
                'b_delete',
            ],
            'ip_whitelist' => [
                'add',
                'edit',
                'admin',
                'delete',
                'change',
                'b_delete',
            ],
            'dept' => [
                'add',
                'edit',
                'admin',
                'delete',
                'change',
                'move',
                'subnode',
            ],
        ],
        'login' => [
            'user' => [
                'change_password',
                'index',
                'logout',
                'twofactor',
            ],
            'admin' => [
                'welcome',
            ],
            'doc' => [
                'upload',
                'delete',
            ],
            'image' => [
                'upload',
                'delete',
            ],
            'editor' => [
                'upload',
                'browse',
            ],
        ],
    ],
    'guest' => [
        'user' => [
            'login',
			'emailcode',
			'captchadata',
			'captchacheck',
			'twofactorcheck',
        ],
        'install' => [
            'index',
        ],
    ],
];