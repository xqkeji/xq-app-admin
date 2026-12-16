<?php
namespace xqkeji\app\admin\table\element;

use xqkeji\form\element\ListItem;

class LeaderDept extends ListItem
{
    protected $name = 'leader';
    protected $text = '负责人';
    protected $attrs = [
        'style' => 'min-width:450px;white-space:nowrap;',
    ];

    public function getValue()
    {
        $value = parent::getValue();
        if (is_string($value)) {
            $decoded = json_decode($value, true);
            $value = is_array($decoded) ? $decoded : [['uid_text' => $value]];
        }
        $parts = [];
        foreach ((array) $value as $row) {
            if (!is_array($row)) {
                $row = ['uid_text' => $row];
            }
            $name = htmlspecialchars((string) ($row['uid_text'] ?? $row['uid'] ?? ''), ENT_QUOTES);
            if ($name === '') {
                continue;
            }
            // 类型文案存的是全称（主负责人/副负责人，见 form\element\LeaderType），列表里只留区分用的前缀
            $type = htmlspecialchars((string) ($row['type_text'] ?? ''), ENT_QUOTES);
            $type = preg_replace('/负责人$/u', '', $type);
            $parts[] = $type === '' ? $name : $type . '：' . $name;
        }
        return implode('，', $parts);
    }
}
