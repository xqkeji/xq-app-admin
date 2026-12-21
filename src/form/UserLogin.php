<?php
namespace xqkeji\app\admin\form;
use xqkeji\form\Form;
class UserLogin extends Form
{
	protected $name = 'login_form';

	protected $el = [
		[
			'@Username',
			'vt'=>[
				'$required',
			],
			'vars'=>[
				'icon'=>'bi bi-person-circle',
			],
			'attrs'=>[
				'placeholder'=>'请输入登录账号或邮箱',
			],
			'template'=>'@AdminLogin',
		],
		[
			'@Password',
			'vars'=>[
				'icon'=>'bi bi-key-fill',
			],
			'attrs'=>[
				'placeholder'=>'请输入登录密码',
			],
			'template'=>'@AdminLogin',
		],
		[
			'@Captcha',
			'vars'=>[
				'icon'=>'bi bi-file-code-fill',
			],
			'attrs'=>[
				'placeholder'=>'请输入验证码',
			],
			'template'=>'@AdminLogin',
		],
		[
			'~Emailcode',
			'vars'=>[
				'icon'=>'bi bi-envelope-fill',
			],
			'attrs'=>[
				'placeholder'=>'请输入邮箱码',
			],
			'template'=>'@AdminLogin',
		],
		// 二次验证口令：框架元素 $Twofactor 自带校验器，且只在后台开关打开时才渲染，
		// 关掉时元素连同校验器一起不进表单，站点不需要再写 vt
		[
			'$Twofactor',
			'vars'=>[
				'icon'=>'bi bi-shield-lock-fill',
			],
			'attrs'=>[
				'placeholder'=>'请输入二次验证码',
			],
			'template'=>'@AdminLogin',
		],
		'@Csrf',
		[
			'$Submit',
			'name'=>'submit',
			'attrs'=>[
				'value'=>'登录',
				'class'=>'btn btn-success',
				'style'=>'',
			],
			'template'=>'@AdminLoginBtn',
		]
	];
}

