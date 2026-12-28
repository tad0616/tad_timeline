<?php
use XoopsModules\Tadtools\Utility;

defined('XOOPS_ROOT_PATH') || exit('Restricted access');
if (file_exists(dirname(__DIR__) . '/preloads/autoloader.php')) {
    require_once dirname(__DIR__) . '/preloads/autoloader.php';
}
if (!class_exists('XoopsModules\Tadtools\Utility')) {
    require XOOPS_ROOT_PATH . '/modules/tadtools/preloads/autoloader.php';
}

//重要紀事搜尋程式
function tad_timeline_search($queryarray, $andor, $limit, $offset, $userid)
{
    global $xoopsDB;

    $queryarray = is_array($queryarray) ? array_values($queryarray) : [];
    //只允許 AND / OR，其餘（含 exact）一律視為 AND
    $andor = ('OR' === strtoupper((string) $andor)) ? 'OR' : 'AND';
    $userid = (int) $userid;

    $sql = 'SELECT `timeline_sn`, `text_headline`, `year`, `month`, `day`, `timeline_uid` FROM `' . $xoopsDB->prefix('tad_timeline') . '` WHERE 1';
    $types = '';
    $params = [];
    if (0 !== $userid) {
        $sql .= ' AND `timeline_uid` = ?';
        $types .= 'i';
        $params[] = $userid;
    }

    $conds = [];
    foreach ($queryarray as $keyword) {
        $like = '%' . addcslashes((string) $keyword, '\\%_') . '%';
        $conds[] = '(`text_headline` LIKE ? OR `text_text` LIKE ?)';
        $types .= 'ss';
        $params[] = $like;
        $params[] = $like;
    }
    if ($conds) {
        $sql .= ' AND (' . implode(" {$andor} ", $conds) . ')';
    }
    $sql .= ' ORDER BY `year` DESC, `month` DESC, `day` DESC';

    $limit = (int) $limit;
    $offset = (int) $offset;
    if ($limit > 0) {
        $sql .= " LIMIT {$offset}, {$limit}";
    }

    $result = Utility::query($sql, $types, $params) or Utility::web_error($sql, __FILE__, __LINE__);

    $ret = [];
    $i = 0;
    while (false !== ($myrow = $xoopsDB->fetchArray($result))) {
        $month = max(1, (int) $myrow['month']);
        $day = max(1, (int) $myrow['day']);
        $ret[$i]['image'] = 'images/application_form.png';
        $ret[$i]['link'] = 'index.php?timeline_sn=' . (int) $myrow['timeline_sn'];
        $ret[$i]['title'] = $myrow['text_headline'];
        $ret[$i]['time'] = mktime(0, 0, 0, $month, $day, (int) $myrow['year']);
        $ret[$i]['uid'] = $myrow['timeline_uid'];
        $i++;
    }

    return $ret;
}
