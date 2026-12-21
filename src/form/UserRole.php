<?php
namespace xqkeji\app\admin\form;
use xqkeji\form\TabForm;
class UserRole extends TabForm
{
	protected $name = 'role_form';
	protected $el=[
		[
			'$Tab',
			'name'=>'role_info',
			'text'=>'基本信息',
			'el'=>[
				[
					'@Username',
					'name'=>'rolename',
					'text'=>'角色名',
				],
				[
					'@Desc',
					'name'=>'desc',
					'text'=>'角色描述',
				],
				'@SwitchCheck',
			],
		],
		[
			'$Tab',
			'name'=>'role_auth',
			'text'=>'授权信息',
			'el'=>[
				'@Auth',
			],
		],
		[
			'$Tab',
			'name'=>'role_scope',
			'text'=>'数据权限',
			'el'=>[
				'@Scope',
			],
		],
		'@Csrf',
		'@SubmitReset'
	];
}

