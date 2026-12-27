<?php
use Xmf\Request;
use XoopsModules\Tadtools\BootstrapTable;
use XoopsModules\Tadtools\FormValidator;
use XoopsModules\Tadtools\SweetAlert2;
use XoopsModules\Tadtools\TadFiles;
use XoopsModules\Tadtools\TadFiles\TadFilesException;
use XoopsModules\Tadtools\Utility;

/********************* 自訂函數 ********************
 * @param string $timeline_sn
 */

//取得目前操作頁面的固定網址（不使用 PHP_SELF，避免路徑注入）
function tad_timeline_self_url()
{
    $script = (string) Request::getString('SCRIPT_NAME', '', 'SERVER');
    $page = false !== strpos($script, '/admin/') ? 'admin/main.php' : 'index.php';

    return XOOPS_URL . '/modules/tad_timeline/' . $page;
}

//判斷目前是否在後台頁面
function tad_timeline_is_admin_page()
{
    $script = (string) Request::getString('SCRIPT_NAME', '', 'SERVER');

    return false !== strpos($script, '/admin/');
}

//附件工具，TadTools 版本不足時提示升級
function tad_timeline_files()
{
    if (!class_exists(TadFiles::class)) {
        $autoloader = XOOPS_ROOT_PATH . '/modules/tadtools/preloads/autoloader.php';
        if (is_file($autoloader)) {
            require $autoloader;
        }
    }
    if (!class_exists(TadFiles::class)) {
        xoops_loadLanguage('main', 'tad_timeline');
        redirect_header(XOOPS_URL . '/', 5, _MD_TAD_TIMELINE_NEED_TADTOOLS);
    }

    return TadFiles::module('tad_timeline');
}

//儲存事件的附件並更新時間軸；有檔案不符規定時，其他資料仍會存入，再說明原因
function tad_timeline_save_files($timeline_sn)
{
    $error = '';
    try {
        tad_timeline_files()->item('timeline_sn', $timeline_sn, 1)->saveForm('up_timeline_sn', maxWidth: 1280, thumbWidth: 320, description: '');
    } catch (TadFilesException $e) {
        $error = TadFiles::escape($e->getMessage());
    }

    mk_json();

    if ('' !== $error) {
        redirect_header(tad_timeline_self_url() . '?timeline_sn=' . (int) $timeline_sn, 5, $error);
    }
}

//取得模組偏好設定網址
function tad_timeline_pref_url()
{
    global $xoopsModule;
    $mid = 0;
    if ($xoopsModule && 'tad_timeline' === $xoopsModule->getVar('dirname')) {
        $mid = (int) $xoopsModule->getVar('mid');
    } else {
        $moduleHandler = xoops_getHandler('module');
        $module = $moduleHandler->getByDirname('tad_timeline');
        $mid = $module ? (int) $module->getVar('mid') : 0;
    }

    return $mid ? XOOPS_URL . '/modules/system/admin.php?fct=preferences&op=showmod&mod=' . $mid : '';
}

//載入模組專屬 CSS（帶 filemtime 破快取參數）
function tad_timeline_add_css()
{
    global $xoTheme;
    if (!$xoTheme) {
        return;
    }
    $css_file = __DIR__ . '/css/module.css';
    $ver = is_file($css_file) ? (int) filemtime($css_file) : 1;
    $xoTheme->addStylesheet('modules/tad_timeline/css/module.css?v=' . $ver);
}

//產生刪除確認的 JS（以 POST 送出並帶 XOOPS Token）
function tad_timeline_delete_js()
{
    $token = $GLOBALS['xoopsSecurity']->createToken();
    $SweetAlert2 = new SweetAlert2();
    $SweetAlert2->setVar('method', 'post');
    $SweetAlert2->render(
        'delete_tad_timeline_func',
        tad_timeline_self_url() . '?op=delete_tad_timeline&XOOPS_TOKEN_REQUEST=' . $token . '&timeline_sn=',
        'timeline_sn'
    );
}

//檢查表單送出的 XOOPS Token
function tad_timeline_check_token()
{
    if (!$GLOBALS['xoopsSecurity']->check()) {
        $error = implode('<br>', $GLOBALS['xoopsSecurity']->getErrors());
        redirect_header(tad_timeline_self_url(), 3, $error);
    }
}

//讀取並驗證事件表單欄位
function tad_timeline_post_data()
{
    //year 欄位為 char(4) 且以字串排序，一律補足 4 位數（例：500 → 0500）
    $year = Request::getInt('year', 0, 'POST');
    if ($year < 0 || $year > 9999) {
        $year = 0;
    }
    $month = Request::getInt('month', 0, 'POST');
    $month = ($month >= 1 && $month <= 12) ? $month : 0;
    $day = Request::getInt('day', 0, 'POST');
    $day = ($day >= 1 && $day <= 31) ? $day : 0;

    return [
        'timeline_sn' => Request::getInt('timeline_sn', 0, 'POST'),
        'year' => sprintf('%04d', $year),
        'month' => $month,
        'day' => $day,
        'text_headline' => Request::getString('text_headline', '', 'POST'),
        'text_text' => Request::getText('text_text', '', 'POST'),
    ];
}

//tad_timeline編輯表單
function tad_timeline_form($timeline_sn = '')
{
    global $xoopsTpl, $xoopsUser;
    $edit_event = Utility::power_chk('tad_timeline', 1);
    if (!$edit_event) {
        redirect_header(tad_timeline_self_url(), 3, _TAD_PERMISSION_DENIED);
    }

    //抓取預設值（編輯既有事件須為管理員或發布者本人）
    if (!empty($timeline_sn)) {
        $DBV = tad_timeline_chk_owner($timeline_sn);
    } else {
        $DBV = [];
    }

    //預設值設定

    //設定 timeline_sn 欄位的預設值
    $timeline_sn = !isset($DBV['timeline_sn']) ? $timeline_sn : $DBV['timeline_sn'];
    $xoopsTpl->assign('timeline_sn', $timeline_sn);
    //設定 year 欄位的預設值
    $year = !isset($DBV['year']) ? '' : $DBV['year'];
    $xoopsTpl->assign('year', $year);
    //設定 month 欄位的預設值
    $month = !isset($DBV['month']) ? '' : $DBV['month'];
    $xoopsTpl->assign('month', $month);
    //設定 day 欄位的預設值
    $day = !isset($DBV['day']) ? '' : $DBV['day'];
    $xoopsTpl->assign('day', $day);
    //設定 text_headline 欄位的預設值
    $text_headline = !isset($DBV['text_headline']) ? '' : $DBV['text_headline'];
    $xoopsTpl->assign('text_headline', $text_headline);
    //設定 text_text 欄位的預設值
    $text_text = !isset($DBV['text_text']) ? '' : $DBV['text_text'];
    $xoopsTpl->assign('text_text', $text_text);
    //設定 timeline_uid 欄位的預設值
    $user_uid = $xoopsUser ? $xoopsUser->uid() : '';
    $timeline_uid = !isset($DBV['timeline_uid']) ? $user_uid : $DBV['timeline_uid'];
    $xoopsTpl->assign('timeline_uid', $timeline_uid);

    $op = empty($timeline_sn) ? 'insert_tad_timeline' : 'update_tad_timeline';
    //$op = "replace_tad_timeline";

    $FormValidator = new FormValidator('#myForm', true);
    $FormValidator->render();

    $attachment = tad_timeline_files()->item('timeline_sn', $timeline_sn ?: '', 1);
    $xoopsTpl->assign('up_timeline_sn_form', $attachment->form('up_timeline_sn', maxFiles: 1));

    //加入Token安全機制
    require_once XOOPS_ROOT_PATH . '/class/xoopsformloader.php';
    $token = new \XoopsFormHiddenToken();
    $token_form = $token->render();
    $xoopsTpl->assign('token_form', $token_form);
    $xoopsTpl->assign('action', tad_timeline_self_url());
    $xoopsTpl->assign('next_op', $op);
    $xoopsTpl->assign('is_admin_page', tad_timeline_is_admin_page());
    $xoopsTpl->assign('cancel_url', tad_timeline_is_admin_page() ? tad_timeline_self_url() : tad_timeline_self_url() . '?op=list_tad_timeline');
}

//產生json檔
function mk_json()
{
    global $xoopsDB;
    $json['title']['media']['url'] = XOOPS_URL . '/modules/tad_timeline';
    $json['title']['media']['caption'] = _MD_TAD_TIMELINE_SMNAME1;
    $json['title']['text']['headline'] = _MD_TAD_TIMELINE_JOSN_TITLE;
    $json['title']['text']['text'] = _MD_TAD_TIMELINE_JOSN_TEXT;

    $sql = 'SELECT * FROM `' . $xoopsDB->prefix('tad_timeline') . '` ORDER BY `year`, `month`, `day`';
    $result = Utility::query($sql) or Utility::web_error($sql, __FILE__, __LINE__);

    while (false !== ($all = $xoopsDB->fetchArray($result))) {
        //以下會產生這些變數： $timeline_sn, $year, $month, $day, $text_headline, $text_text, $timeline_uid
        foreach ($all as $k => $v) {
            $$k = $v;
        }

        //過濾讀出的變數值
        $year = (int) $year;
        $month = (int) $month;
        $day = (int) $day;
        $text_headline = strip_tags($text_headline);
        $text_text = strip_tags($text_text);

        $image = tad_timeline_files()->item('timeline_sn', $timeline_sn, 1)->first();
        $media_url = $image?->url() ?? '';
        $media_thumb = $image?->thumbUrl() ?? '';

        $m = empty($month) ? '' : $month;
        $d = empty($day) ? '' : $day;

        $event['media']['url'] = $media_url;
        $event['media']['caption'] = $text_headline;
        $event['media']['thumbnail'] = $media_thumb;

        $event['start_date']['month'] = $m;
        $event['start_date']['day'] = $d;
        $event['start_date']['year'] = $year;
        $event['text']['headline'] = $text_headline;
        $event['text']['text'] = $text_text;

        $json['events'][] = $event;
    }
    $json_code = json_encode($json, 256);

    //先寫入暫存檔再改名取代，寫入失敗時保留原本的 JSON
    $file = XOOPS_ROOT_PATH . '/uploads/tad_timeline/tad_timeline.json';
    $tmp_file = $file . '.tmp';
    if (false === file_put_contents($tmp_file, $json_code) || !rename($tmp_file, $file)) {
        if (file_exists($tmp_file)) {
            unlink($tmp_file);
        }
        redirect_header(tad_timeline_self_url(), 3, _MD_TAD_TIMELINE_JSON_ERROR);
    }
}

//判斷目前使用者能否修改或刪除某筆事件（模組管理員或發布者本人）
function tad_timeline_can_edit($timeline_uid = 0)
{
    global $xoopsUser, $xoopsModule;
    if (!$xoopsUser || !Utility::power_chk('tad_timeline', 1)) {
        return false;
    }

    $mid = 0;
    if ($xoopsModule && 'tad_timeline' === $xoopsModule->getVar('dirname')) {
        $mid = (int) $xoopsModule->getVar('mid');
    } else {
        $moduleHandler = xoops_getHandler('module');
        $module = $moduleHandler->getByDirname('tad_timeline');
        $mid = $module ? (int) $module->getVar('mid') : 0;
    }
    if ($mid && $xoopsUser->isAdmin($mid)) {
        return true;
    }

    return (int) $timeline_uid === (int) $xoopsUser->uid();
}

//檢查能否修改某筆事件，不行就導回
function tad_timeline_chk_owner($timeline_sn = 0)
{
    $data = get_tad_timeline((int) $timeline_sn);
    if (empty($data) || !tad_timeline_can_edit($data['timeline_uid'])) {
        redirect_header(tad_timeline_self_url(), 3, _TAD_PERMISSION_DENIED);
    }

    return $data;
}

//TimelineJS 使用的語系代碼
function tad_timeline_lang()
{
    $langcode = defined('_LANGCODE') ? strtolower((string) _LANGCODE) : '';

    return 0 === strpos($langcode, 'zh') ? 'zh-tw' : 'en';
}

//以流水號取得某筆tad_timeline資料
function get_tad_timeline($timeline_sn = '')
{
    global $xoopsDB;

    if (empty($timeline_sn)) {
        return;
    }

    $sql = 'SELECT * FROM `' . $xoopsDB->prefix('tad_timeline') . '` WHERE `timeline_sn` =?';
    $result = Utility::query($sql, 'i', [$timeline_sn]) or Utility::web_error($sql, __FILE__, __LINE__);

    $data = $xoopsDB->fetchArray($result);

    return $data;
}

//新增資料到tad_timeline中
function insert_tad_timeline()
{
    global $xoopsDB, $xoopsUser;
    $edit_event = Utility::power_chk('tad_timeline', 1);
    if (!$edit_event) {
        redirect_header(tad_timeline_self_url(), 3, _TAD_PERMISSION_DENIED);
    }

    //取得使用者編號
    $uid = ($xoopsUser) ? (int) $xoopsUser->uid() : 0;
    //XOOPS表單安全檢查
    tad_timeline_check_token();

    $data = tad_timeline_post_data();
    $year = $data['year'];
    $month = $data['month'];
    $day = $data['day'];
    $text_headline = $data['text_headline'];
    $text_text = $data['text_text'];
    $sql = 'INSERT INTO `' . $xoopsDB->prefix('tad_timeline') . '` ( `year`, `month`, `day`, `text_headline`, `text_text`, `timeline_uid` ) VALUES( ?, ?, ?, ?, ?, ? )';
    Utility::query($sql, 'siissi', [$year, $month, $day, $text_headline, $text_text, $uid]) or Utility::web_error($sql, __FILE__, __LINE__);

    //取得最後新增資料的流水編號
    $timeline_sn = $xoopsDB->getInsertId();

    tad_timeline_save_files($timeline_sn);

    return $timeline_sn;
}

//更新tad_timeline某一筆資料
function update_tad_timeline($timeline_sn = '')
{
    global $xoopsDB;
    $edit_event = Utility::power_chk('tad_timeline', 1);
    if (!$edit_event) {
        redirect_header(tad_timeline_self_url(), 3, _TAD_PERMISSION_DENIED);
    }

    //XOOPS表單安全檢查
    tad_timeline_check_token();

    $data = tad_timeline_post_data();
    $timeline_sn = $data['timeline_sn'];
    $year = $data['year'];
    $month = $data['month'];
    $day = $data['day'];
    $text_headline = $data['text_headline'];
    $text_text = $data['text_text'];
    if (empty($timeline_sn)) {
        redirect_header(tad_timeline_self_url(), 3, _TAD_PERMISSION_DENIED);
    }
    //須為管理員或發布者本人
    tad_timeline_chk_owner($timeline_sn);

    //保留原發布者，不因他人編輯而改變
    $sql = 'UPDATE `' . $xoopsDB->prefix('tad_timeline') . '` SET `year` = ?, `month` = ?, `day` = ?, `text_headline` = ?, `text_text` = ? WHERE `timeline_sn` = ?';
    Utility::query($sql, 'siissi', [$year, $month, $day, $text_headline, $text_text, $timeline_sn]) or Utility::web_error($sql, __FILE__, __LINE__);

    tad_timeline_save_files($timeline_sn);

    return $timeline_sn;
}

//刪除tad_timeline某筆資料資料
function delete_tad_timeline($timeline_sn = '')
{
    global $xoopsDB;
    $edit_event = Utility::power_chk('tad_timeline', 1);
    if (!$edit_event) {
        redirect_header(tad_timeline_self_url(), 3, _TAD_PERMISSION_DENIED);
    }

    //刪除只接受 POST，並驗證 XOOPS Token
    if ('POST' !== Request::getMethod()) {
        redirect_header(tad_timeline_self_url(), 3, _TAD_PERMISSION_DENIED);
    }
    tad_timeline_check_token();

    $timeline_sn = (int) $timeline_sn;
    if (empty($timeline_sn)) {
        return;
    }
    //須為管理員或發布者本人
    tad_timeline_chk_owner($timeline_sn);

    $sql = 'DELETE FROM `' . $xoopsDB->prefix('tad_timeline') . '` WHERE `timeline_sn` = ?';
    Utility::query($sql, 'i', [$timeline_sn]) or Utility::web_error($sql, __FILE__, __LINE__);

    //前面已確認可以刪除整筆事件，其他人上傳的附件也一併刪除
    tad_timeline_files()->item('timeline_sn', $timeline_sn)->deleteAll(force: true);

    mk_json();
}

//列出所有tad_timeline資料
function list_tad_timeline()
{
    global $xoopsDB, $xoopsTpl;
    BootstrapTable::render(false, false, true);

    //判斷目前使用者是否有：發布權限
    $edit_event = Utility::power_chk('tad_timeline', 1);
    $xoopsTpl->assign('edit_event', $edit_event);
    if ($edit_event) {
        tad_timeline_form();
        tad_timeline_delete_js();
    }
    $myts = \MyTextSanitizer::getInstance();

    $attachments = tad_timeline_files();
    $sql = 'SELECT * FROM `' . $xoopsDB->prefix('tad_timeline') . '` ORDER BY `year`, `month`, `day`';
    $result = Utility::query($sql) or Utility::web_error($sql, __FILE__, __LINE__);

    $all_content = [];
    $i = 0;
    while (false !== ($all = $xoopsDB->fetchArray($result))) {
        //以下會產生這些變數： $timeline_sn, $year, $month, $day, $text_headline, $text_text, $timeline_uid
        foreach ($all as $k => $v) {
            $$k = $v;
        }

        //過濾讀出的變數值
        $year = $myts->htmlSpecialChars($year);
        $month = $myts->htmlSpecialChars($month);
        $day = $myts->htmlSpecialChars($day);
        $text_headline = $myts->htmlSpecialChars($text_headline);
        $text_text = $myts->displayTarea($text_text, 1, 1, 0, 1, 0);

        $all_content[$i]['timeline_sn'] = $timeline_sn;
        $all_content[$i]['year'] = $year;
        $all_content[$i]['month'] = $month;
        $all_content[$i]['day'] = $day;
        $all_content[$i]['text_headline'] = $text_headline;
        $all_content[$i]['text_text'] = $text_text;
        $all_content[$i]['timeline_uid'] = $timeline_uid;
        $all_content[$i]['can_edit'] = $edit_event && tad_timeline_can_edit($timeline_uid);
        $all_content[$i]['list_file'] = $attachments->item('timeline_sn', $timeline_sn, 1)->render('small', description: true);
        $i++;
    }

    $item_count = count($all_content);
    $is_admin_page = tad_timeline_is_admin_page();

    $xoopsTpl->assign('bar', '');
    $xoopsTpl->assign('item_count', $item_count);
    $xoopsTpl->assign('item_count_label', sprintf(_MD_TAD_TIMELINE_TOTAL_COUNT, $item_count));
    $xoopsTpl->assign('is_admin_page', $is_admin_page);
    $xoopsTpl->assign('pref_url', $is_admin_page ? tad_timeline_pref_url() : '');
    $xoopsTpl->assign('action', tad_timeline_self_url());
    $xoopsTpl->assign('edit_event', $edit_event);
    $xoopsTpl->assign('all_content', $all_content);
    $xoopsTpl->assign('now_op', 'list_tad_timeline');
    $xoopsTpl->assign('mode_url', XOOPS_URL . '/modules/tad_timeline/index.php');
}
