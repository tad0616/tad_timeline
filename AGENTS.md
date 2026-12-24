# Tad Timeline 開發指引

## 模組概述

- 用途：以 TimelineJS3 呈現大事記時間軸，具發布權限者可在前台新增、編輯、刪除事件並附加圖片／檔案；另提供列表模式與「時間軸／列表」區塊。
- 重要入口與目錄：
  - `index.php`：前台入口，`op` 分派（`insert_` / `update_` / `delete_tad_timeline`、`list_tad_timeline`、`tad_timeline_form`、`timeline_mode`），預設模式由偏好設定 `default_display_mode` 決定。
  - `function.php`：CRUD 與 `mk_json()`；`header.php`、`interface.php`：前台共用載入與選單。
  - `admin/`：`main.php`（後台首頁）、`groupperm.php`（發布權限）、`menu.php`。
  - `blocks/tad_timeline_list.php` 與 `templates/blocks/tad_timeline_list.tpl`：區塊。
  - `class/Update.php`（升級檢查）、`class/Helper.php`；`include/onInstall.php`、`onUpdate.php`、`onUninstall.php`。
  - `class/timeline/`：內含的 TimelineJS3 3.9.3 函式庫（壓縮檔，不要修改）。
  - `sql/mysql.sql`：資料表 `tad_timeline`、`tad_timeline_files_center`。

## 上層 XOOPS 開發指引

- 網站層共用規範：`../../CLAUDE.md`（相對於本檔）。已在 context 中就不重讀；否則在修改程式／樣板／資料表或安排測試前先讀。
- 讀不到時明確回報；與本檔規則衝突時先指出，不自行取捨。

## 開工前讀什麼

| 任務主題 | 先讀文件 |
|---|---|
| 事件新增／編輯／刪除、JSON 產生 | `function.php`、`index.php` |
| 時間軸顯示 | `templates/op_get_start_at_slide.tpl`、`templates/tad_timeline_index.tpl` |
| 區塊 | `blocks/tad_timeline_list.php`、`templates/blocks/tad_timeline_list.tpl` |
| 資料表與升級 | `sql/mysql.sql`、`class/Update.php`、`include/onUpdate.php` |
| 權限 | `admin/groupperm.php`（發布權限 id = 1，以 `Utility::power_chk('tad_timeline', 1)` 檢查） |

## 編碼慣例

- **時間軸資料來源是靜態 JSON**：前台與區塊都由 TimelineJS 讀取 `uploads/tad_timeline/tad_timeline.json`。凡異動 `tad_timeline` 資料（含附檔）後都必須呼叫 `mk_json()` 重新產生，否則畫面不會更新。
- 事件附檔用 `function.php` 的 `tad_timeline_files()`（tadtools `TadFiles`，需要 TadTools 4.1.3 以上，用法見 `../tadtools/docs/TadFiles.md`），以 `item('timeline_sn', $sn, 1)` 綁定；新增、編輯時呼叫 `tad_timeline_save_files()`，刪除事件時一併 `deleteAll()`。
- 資料庫存取沿用 `Utility::query($sql, $types, $params)` 參數化寫法，排序依 `year`, `month`, `day`。
- **無障礙修正 API**：程式中凡有呼叫 `Wcag::amend()` 者，一律改用 `AccessibilityFixer::of()`；新增程式也不得再使用 `Wcag::amend()`。改寫時一併確認 `use` 匯入與命名空間正確，並核對參數與回傳值的用法與原呼叫相符。

## 驗證

- 以具發布權限的帳號開 `http://localhost/modules/tad_timeline/`，新增一筆事件（含圖片），確認時間軸出現該事件，且 `uploads/tad_timeline/tad_timeline.json` 內容已更新。
- 開 `index.php?op=list_tad_timeline` 確認列表模式；編輯、刪除後再確認時間軸與 JSON 同步。
- 有區塊時，確認「時間軸」與「列表」兩種區塊顯示模式皆正常。

## 瀏覽網站

需要瀏覽或操作網頁時使用 ego-browser skill。需要登入時記下 TaskSpace ID，呼叫 `handOff()` 後停下（不呼叫 `finish()`），等我回覆「已登入」或「登入完成」再接回同一個 TaskSpace。

## 修補追蹤與交接

若模組根目錄有 `MODULE-CHECK.md`，接手稽核或修補前先讀問題清單與最近一筆紀錄（最新在最上方），再依問題編號核對原始碼及驗證結果。「已修正但未驗證」不等於結案。追蹤檔不是開發指引，也不構成修改授權。
