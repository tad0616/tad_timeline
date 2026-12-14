<?php
use Xmf\Request;
use XoopsModules\Tadtools\FancyBox;
use XoopsModules\Tadtools\TadUpFiles;
use XoopsModules\Tadtools\Utility;
/*-----------引入檔案區--------------*/
require __DIR__ . '/header.php';
$xoopsOption['template_main'] = 'tad_timeline_index.tpl';
require_once XOOPS_ROOT_PATH . '/header.php';

/*-----------執行動作判斷區----------*/
$op = Request::getString('op');
$timeline_sn = Request::getInt('timeline_sn');
$files_sn = Request::getInt('files_sn');

switch ($op) {

    //新增資料
    case 'insert_tad_timeline':
        $timeline_sn = insert_tad_timeline();
        header("location: {$_SERVER['PHP_SELF']}?timeline_sn={$timeline_sn}");
        exit;

    //更新資料
    case 'update_tad_timeline':
        update_tad_timeline($timeline_sn);
        header("location: {$_SERVER['PHP_SELF']}?timeline_sn={$timeline_sn}");
        exit;

    case 'delete_tad_timeline':
        delete_tad_timeline($timeline_sn);
        header("location: {$_SERVER['PHP_SELF']}");
        exit;

    //下載檔案
    case 'tufdl':
        $TadUpFiles = new TadUpFiles('tad_timeline');
        $TadUpFiles->add_file_counter($files_sn, false);
        exit;

    case 'list_tad_timeline':
        list_tad_timeline();
        break;

    case 'tad_timeline_form':
        tad_timeline_form($timeline_sn);
        break;

    case 'timeline_mode':
        get_start_at_slide($timeline_sn);
        $op = 'get_start_at_slide';
        break;

    default:
        if ('list' === ($xoopsModuleConfig['default_display_mode'] ?? '') && empty($timeline_sn)) {
            header("location: {$_SERVER['PHP_SELF']}?op=list_tad_timeline");
            exit;
        }
        get_start_at_slide($timeline_sn);
        $op = 'get_start_at_slide';

        break;

}

/*-----------秀出結果區--------------*/
tad_timeline_add_css();
$xoopsTpl->assign('toolbar', Utility::toolbar_bootstrap($interface_menu, false, $interface_icon));
$xoopsTpl->assign('now_op', $op);
$xoopsTpl->assign('mode_url', XOOPS_URL . '/modules/tad_timeline/index.php');
require_once XOOPS_ROOT_PATH . '/footer.php';

/*-----------功能函數區--------------*/

function get_start_at_slide($def_timeline_sn = '')
{
    global $xoopsDB, $xoopsTpl, $xoTheme;
    $xoTheme->addStylesheet('modules/tad_timeline/class/timeline/timeline.css');
    $xoTheme->addScript('modules/tad_timeline/class/timeline/timeline.js');

    //判斷目前使用者是否有：發布權限
    $edit_event = Utility::power_chk('tad_timeline', 1);
    $xoopsTpl->assign('edit_event', $edit_event);
    if ($edit_event) {
        tad_timeline_form();
        tad_timeline_delete_js();
    }

    $sql = 'SELECT `timeline_sn` FROM `' . $xoopsDB->prefix('tad_timeline') . '` ORDER BY `year`, `month`, `day`';
    $result = Utility::query($sql) or Utility::web_error($sql, __FILE__, __LINE__);

    $i = 1;
    $order = [];
    $have_content = false;
    while (list($timeline_sn) = $xoopsDB->fetchRow($result)) {
        $order[$timeline_sn] = $i;
        $have_content = true;
        $i++;
    }
    $item_count = count($order);
    $xoopsTpl->assign('have_content', $have_content);
    $xoopsTpl->assign('item_count', $item_count);
    $xoopsTpl->assign('item_count_label', sprintf(_MD_TAD_TIMELINE_TOTAL_COUNT, $item_count));
    $xoopsTpl->assign('is_admin_page', false);

    $FancyBox = new FancyBox('.media_image', '100%');
    $FancyBox->render(false);
    $xoopsTpl->assign('timeline_lang', tad_timeline_lang());

    //目前指定的事件（供時間軸下方的編輯／刪除按鈕使用，不與表單的 timeline_sn 共用）
    $current_sn = 0;
    $current_headline = '';
    $def_timeline_sn = (int) $def_timeline_sn;
    if ($edit_event && $def_timeline_sn && isset($order[$def_timeline_sn])) {
        $current = get_tad_timeline($def_timeline_sn);
        if ($current && tad_timeline_can_edit($current['timeline_uid'])) {
            $current_sn = $def_timeline_sn;
            $current_headline = (string) $current['text_headline'];
        }
    }
    $xoopsTpl->assign('current_sn', $current_sn);
    $xoopsTpl->assign('current_headline', $current_headline);

    $xoopsTpl->assign('start_at_slide', $order[$def_timeline_sn] ?? 1);
}
