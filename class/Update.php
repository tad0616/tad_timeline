<?php

namespace XoopsModules\Tad_timeline;

defined('XOOPS_ROOT_PATH') || exit('Restricted access');

/*
Update Class Definition

You may not change or alter any portion of this comment or credits of
supporting developers from this source code or any supporting source code
which is considered copyrighted (c) material of the original comment or credit
authors.

This program is distributed in the hope that it will be useful, but
WITHOUT ANY WARRANTY; without even the implied warranty of
MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.
 */

/**
 * @license      http://www.fsf.org/copyleft/gpl.html GNU public license
 * @copyright    https://xoops.org 2001-2017 &copy; XOOPS Project
 * @author       Mamba <mambax7@gmail.com>
 */

/**
 * Class Update
 */
class Update
{
    //新增檔案欄位
    public static function chk_fc_tag()
    {
        global $xoopsDB;
        //以 SHOW COLUMNS 判斷欄位是否存在，避免以查詢錯誤（可能拋出例外）判斷
        $sql = 'SHOW COLUMNS FROM `' . $xoopsDB->prefix('tad_timeline_files_center') . "` LIKE 'tag'";
        $result = $xoopsDB->query($sql);
        if ($result && $xoopsDB->getRowsNum($result) > 0) {
            return false;
        }

        return true;
    }

    public static function go_fc_tag()
    {
        global $xoopsDB;
        $sql = 'ALTER TABLE ' . $xoopsDB->prefix('tad_timeline_files_center') . "
        ADD `upload_date` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT '上傳時間',
        ADD `uid` MEDIUMINT(8) UNSIGNED NOT NULL DEFAULT 0 COMMENT '上傳者',
        ADD `tag` VARCHAR(255) NOT NULL DEFAULT '' COMMENT '註記'
        ";
        $xoopsDB->queryF($sql) or redirect_header(XOOPS_URL . '/modules/system/admin.php?fct=modulesadmin', 30, $xoopsDB->error());
    }

    //檢查選單檔是否存在
    public static function chk_chk1()
    {
        return file_exists(XOOPS_ROOT_PATH . '/modules/tad_timeline/interface_menu.php');
    }

    //執行更新
    public static function go_update1()
    {
        unlink(XOOPS_ROOT_PATH . '/modules/tad_timeline/interface_menu.php');

        return true;
    }

    //檢查year欄位是否為year類型
    public static function chk_chk2()
    {
        global $xoopsDB;
        $sql = "SELECT DATA_TYPE FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = '" . $xoopsDB->prefix('tad_timeline') . "' AND COLUMN_NAME = 'year'";
        $result = $xoopsDB->query($sql);
        if (!$result) {
            return false;
        }
        $row = $xoopsDB->fetchRow($result);
        $type = $row ? $row[0] : '';
        if ('year' === $type) {
            return true;
        }

        return false;
    }

    //執行更新
    public static function go_update2()
    {
        global $xoopsDB;
        //不指定定序，沿用資料表預設（之後會統一轉為 utf8mb4）
        $sql = 'ALTER TABLE `' . $xoopsDB->prefix('tad_timeline') . "` CHANGE `year` `year` char(4) NOT NULL DEFAULT '0000' AFTER `timeline_sn`";
        $xoopsDB->queryF($sql) or redirect_header(XOOPS_URL, 3, $xoopsDB->error());

        return true;
    }

    //本模組的資料表
    public static function tables()
    {
        return ['tad_timeline', 'tad_timeline_files_center'];
    }

    //檢查資料表是否尚未轉為 utf8mb4_unicode_ci
    public static function chk_utf8mb4($table)
    {
        global $xoopsDB;
        $sql = "SELECT TABLE_COLLATION FROM INFORMATION_SCHEMA.TABLES WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = '" . $xoopsDB->prefix($table) . "'";
        $result = $xoopsDB->query($sql);
        if (!$result) {
            return false;
        }
        $row = $xoopsDB->fetchRow($result);
        if (!$row) {
            return false;
        }

        return 'utf8mb4_unicode_ci' !== $row[0];
    }

    //將資料表與所有字串欄位轉為 utf8mb4_unicode_ci
    public static function go_utf8mb4($table)
    {
        global $xoopsDB;
        $sql = 'ALTER TABLE `' . $xoopsDB->prefix($table) . '` CONVERT TO CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci';
        $xoopsDB->queryF($sql) or redirect_header(XOOPS_URL . '/modules/system/admin.php?fct=modulesadmin', 30, $xoopsDB->error());

        return true;
    }

    //檢查索引是否不存在
    public static function chk_index($table, $index_name)
    {
        global $xoopsDB;
        $sql = 'SHOW INDEX FROM `' . $xoopsDB->prefix($table) . "` WHERE `Key_name` = '" . $index_name . "'";
        $result = $xoopsDB->query($sql);
        if (!$result) {
            return false;
        }

        return 0 === (int) $xoopsDB->getRowsNum($result);
    }

    //新增排序與查詢用索引
    public static function go_index($table, $index_name, $columns)
    {
        global $xoopsDB;
        $sql = 'ALTER TABLE `' . $xoopsDB->prefix($table) . "` ADD INDEX `{$index_name}` ({$columns})";
        $xoopsDB->queryF($sql) or redirect_header(XOOPS_URL . '/modules/system/admin.php?fct=modulesadmin', 30, $xoopsDB->error());

        return true;
    }
}
