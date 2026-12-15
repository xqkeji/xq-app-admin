<?php
namespace xqkeji\app\admin\form\element;

use xqkeji\form\element\Select;
use xqkeji\mvc\builder\Model;

/**
 * 负责人行的「用户」字段：候选来源与文案都在这里，控件基类只负责取 getItems()。
 *
 * 实测 Select::setItems 不转义 option 文本，故文案在此处 htmlspecialchars。
 */
class LeaderUser extends Select
{
    protected $name = 'uid';
    protected $text = '用户姓名';
    protected $attrs = [
        'class' => 'form-select mb-3',
        'required' => 'true',
    ];

    public function __construct(array $config = [])
    {
        parent::__construct($config);
        $items = [];
        $model = Model::getModel('user')->where('status', 1)->order('username');
        foreach ($model->select() as $user) {
            $uid = (string) $user->getKey();
            $username = (string) $user->getAttr('username');
            $fullname = (string) $user->getAttr('fullname');
            $items[$uid] = htmlspecialchars($fullname !== '' && $fullname !== $username
                ? $fullname . '（' . $username . '）' : ($fullname !== '' ? $fullname : $username), ENT_QUOTES);
        }
        $this->setItems($items);
    }
}
