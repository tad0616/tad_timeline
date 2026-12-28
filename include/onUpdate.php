<?php
defined('XOOPS_ROOT_PATH') || exit('Restricted access');
use XoopsModules\Tad_timeline\Update;
if (!class_exists('XoopsModules\Tadtools\Utility') && defined('XOOPS_ROOT_PATH') && file_exists(XOOPS_ROOT_PATH . '/modules/tadtools/preloads/autoloader.php')) {
    require_once XOOPS_ROOT_PATH . '/modules/tadtools/preloads/autoloader.php';
}
if (!class_exists('XoopsModules\Tad_timeline\Update')) {
    include dirname(__DIR__) . '/preloads/autoloader.php';
}

function xoops_module_update_tad_timeline($module, $old_version)
{
    global $xoopsDB;

    if (Update::chk_chk1()) {
        Update::go_update1();
    }

    if (Update::chk_chk2()) {
        Update::go_update2();
    }

    if (Update::chk_fc_tag()) {
        Update::go_fc_tag();
    }

    //3.1：資料表轉為 utf8mb4
    foreach (Update::tables() as $table) {
        if (Update::chk_utf8mb4($table)) {
            Update::go_utf8mb4($table);
        }
    }

    //3.1：新增排序與附檔查詢用索引
    if (Update::chk_index('tad_timeline', 'event_date')) {
        Update::go_index('tad_timeline', 'event_date', '`year`, `month`, `day`');
    }
    if (Update::chk_index('tad_timeline_files_center', 'col_name_sn')) {
        Update::go_index('tad_timeline_files_center', 'col_name_sn', '`col_name`(100), `col_sn`');
    }

    return true;
}
