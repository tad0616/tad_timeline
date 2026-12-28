<?php
use XoopsModules\Tadtools\TadFiles;
use XoopsModules\Tadtools\Utility;
if (file_exists(dirname(__DIR__) . '/preloads/autoloader.php')) {
    require_once dirname(__DIR__) . '/preloads/autoloader.php';
}
if (!class_exists('XoopsModules\Tadtools\Utility')) {
    require XOOPS_ROOT_PATH . '/modules/tadtools/preloads/autoloader.php';
}

//區塊主函式 (tad_timeline_list)
function tad_timeline_list($options)
{
    global $xoopsDB, $xoTheme;
    if ($xoTheme) {
        $css_file = dirname(__DIR__) . '/css/module.css';
        $css_ver = is_file($css_file) ? (int) filemtime($css_file) : 1;
        $xoTheme->addStylesheet('modules/tad_timeline/css/module.css?v=' . $css_ver);
        $xoTheme->addStylesheet('modules/tad_timeline/class/timeline/timeline.css');
        $xoTheme->addScript('modules/tad_timeline/class/timeline/timeline.js');
    }

    $have_content = false;
    $block['mode'] = $options[0] ?? 'timeline';
    if ('list' === $block['mode']) {
        $myts = \MyTextSanitizer::getInstance();
        //區塊可能放在首頁，TadTools 版本不足時只是不顯示附件
        $attachments = class_exists(TadFiles::class) ? TadFiles::module('tad_timeline') : null;

        $sql = 'SELECT * FROM `' . $xoopsDB->prefix('tad_timeline') . '` ORDER BY `year`, `month`, `day`';
        $result = Utility::query($sql) or Utility::web_error($sql, __FILE__, __LINE__);

        $all_content = [];

        $i = 0;
        while (false !== ($all = $xoopsDB->fetchArray($result))) {
            //以下會產生這些變數： $timeline_sn, $year, $month, $day, $text_headline, $text_text, $timeline_uid
            foreach ($all as $k => $v) {
                $$k = $v;
            }
            $have_content = true;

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
            $all_content[$i]['list_file'] = $attachments ? $attachments->item('timeline_sn', $timeline_sn, 1)->render('small', description: true) : '';
            $i++;
        }

        $block['all_content'] = $all_content;
    } else {
        $sql = 'SELECT `timeline_sn` FROM `' . $xoopsDB->prefix('tad_timeline') . '` ORDER BY `year`, `month`, `day`';
        $result = Utility::query($sql) or Utility::web_error($sql, __FILE__, __LINE__);

        $i = 1;
        $order = [];
        while (list($timeline_sn) = $xoopsDB->fetchRow($result)) {
            $order[$timeline_sn] = $i;
            $have_content = true;
            $i++;
        }

        $block['start_at_slide'] = isset($options[1]) && isset($order[$options[1]]) ? $order[$options[1]] : 1;

    }
    $block['have_content'] = $have_content;
    //TimelineJS 使用的語系代碼
    $langcode = defined('_LANGCODE') ? strtolower((string) _LANGCODE) : '';
    $block['timeline_lang'] = 0 === strpos($langcode, 'zh') ? 'zh-tw' : 'en';

    return $block;
}

//區塊編輯函式 (tad_timeline_list_edit)
function tad_timeline_list_edit($options)
{
    global $xoopsDB;

    $sql = 'SELECT `timeline_sn`, `year`, `month`, `day`, `text_headline` FROM `' . $xoopsDB->prefix('tad_timeline') . '` ORDER BY `year`, `month`, `day`';
    $result = Utility::query($sql) or Utility::web_error($sql, __FILE__, __LINE__);

    $opt = '';
    $def_sn = (int) ($options[1] ?? 0);
    while (list($timeline_sn, $year, $month, $day, $text_headline) = $xoopsDB->fetchRow($result)) {
        $selected = $def_sn === (int) $timeline_sn ? 'selected' : '';
        $year = htmlspecialchars((string) $year, ENT_QUOTES, 'UTF-8');
        $text_headline = htmlspecialchars((string) $text_headline, ENT_QUOTES, 'UTF-8');
        $opt .= "<option value='{$timeline_sn}' $selected>{$year} {$text_headline}</option>";
    }

    //"顯示模式"預設值
    $mode = $options[0] ?? 'timeline';
    $checked_0_0 = ('timeline' === $mode) ? 'checked' : '';
    $checked_0_1 = ('list' === $mode) ? 'checked' : '';

    $form = "
    <ol class='my-form'>
        <li class='my-row'>
            <span class='my-label' id='tad_timeline_opt0_label'>" . _MB_TAD_TIMELINE_LIST_OPT0 . "</span>
            <div class='my-content' role='radiogroup' aria-labelledby='tad_timeline_opt0_label'>
                <label><input type='radio' name='options[0]' value='timeline' $checked_0_0> " . _MB_TAD_TIMELINE_LIST_OPT0_VAL0 . "</label>
                <label><input type='radio' name='options[0]' value='list' $checked_0_1> " . _MB_TAD_TIMELINE_LIST_OPT0_VAL1 . "</label>
            </div>
        </li>
        <li class='my-row'>
            <label class='my-label' for='tad_timeline_opt1'>" . _MB_TAD_TIMELINE_LIST_OPT1 . "</label>
            <div class='my-content'>
                <select name='options[1]' id='tad_timeline_opt1' class='my-input'>
                {$opt}
                </select>
            </div>
        </li>
    </ol>";

    return $form;
}
