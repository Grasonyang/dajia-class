# 大甲高工分區賽課程：範例程式

題目是第 56 屆分區賽 網頁技術 青年組的臺灣旅遊網站，這裡只做輪播、意見表單和後台。

## 下載和練習

1. 在 GitHub 這一頁按綠色的 **Code**，再按 **Download ZIP**，不用會 git
2. 把 ZIP 解壓縮。要先解壓縮再打開，不然圖片和程式會讀不到
3. 用瀏覽器打開 `taiwan/practice/index.html`，不用裝 XAMPP
4. 用編輯器打開 `taiwan/practice/practice.js`，完成三個 TODO，存檔後重新整理瀏覽器

## 用 Docker 執行（上課示範用，不用跟著做）

第 1 步需要網路，做完之後就不用。

1. 在這個資料夾執行 `docker compose pull --ignore-buildable`，再執行 `docker compose build`
2. 執行 `docker compose up -d`，等大約 10 秒讓資料庫準備好
3. 打開瀏覽器：
   - 前端 A（jQuery）：http://localhost:8080
   - 前端 B（React）：http://localhost:3000
   - phpMyAdmin：http://localhost:8081
4. 結束時執行 `docker compose down`。資料會清掉，下次啟動會重新匯入 `schema.sql`

示範「外場可以換」：在 A 送出一筆意見，到 B 登入後按「重新整理」，會看到同一筆。後台帳號 admin，密碼 1234。

## 用 XAMPP 執行（學生用）

1. 把 `taiwan` 資料夾的內容放進 `htdocs/web01`
2. 啟動 Apache 和 MySQL，在 phpMyAdmin 匯入 `schema.sql`。它會刪掉並重建 `taiwan_travel` 資料庫
3. 打開 http://localhost/web01/step1-carousel.html

如果 `http://localhost/web01/api/photos` 顯示找不到，代表 `.htaccess` 沒有作用：
- 打開 `apache/conf/httpd.conf`，確認 `LoadModule rewrite_module` 前面沒有 `#`，而且 htdocs 那段是 `AllowOverride All`，改完重開 Apache
- 來不及改就用備案：把前端的 `api/` 換成 `api/index.php?path=`，例如 `api/index.php?path=photos`。後端不用動

## 上課順序

| 檔案 | 內容 |
|---|---|
| `practice/index.html`、`practice.js` | 動手做：完成三個 TODO |
| `step1-carousel.html` | 輪播，照片寫死在前端，有三種展示方式 |
| `step2-form.html` | 意見表單，要跟後端溝通 |
| `step3-photos.html` | 同一個輪播，照片改從資料庫拿 |
| `index.html`、`login.html`、`admin.html` | 全部合在一起，加上後台 |
| `css-only.html` | 對照：不用 JavaScript 的輪播 |
| `react/` | 前端 B，只示範，不教 |

## 後端

- `api.php`：速成寫法，`api.php?code=0` 到 `code=9`
- `api/index.php` 加 `api/.htaccess`：整齊寫法，例如 `PUT api/photos/3`
- `Table.php`：一張資料表一個物件。兩種 API 都呼叫它
- `tables.php`、`common.php`、`db.php`：四張表、共用工具、連線
- `attractions.php`：從 phpMyAdmin 複製 SQL 再換成 `?` 的例子。`two-ways.php`：篩選、排序、關聯各用 SQL 和 PHP 做一次
- `attractions.sql`：景點表的備用檔。課堂上是用滑鼠建表，再匯入 `csv/attractions.csv`：檔案編碼用預設的 utf-8，略過的行數填 1（第一行是欄位名稱）。
- `csv/` 是 UTF-8 版，用編輯器打開不會亂碼；`csv-big5/` 是比賽原本的 Big5 版，匯入時檔案編碼要選 big5。內容一樣
- `test.php`：後端測試。Docker 裡執行 `docker compose exec back php test.php`，會改動資料

## 測過和沒測過的

- 測過：上面五個容器（PHP 8.2、MariaDB 10.4.32），兩種 API、後台、三種輪播、兩個前端；另外測過放在子資料夾 `web01`，以及 `.htaccess` 關掉時的備案
- 沒測過：真正的 Windows XAMPP 8.2.12、在 ARM 電腦上用 `docker compose` 執行
- 上傳照片寫不進去時：Dockerfile 假設你的使用者編號是 1000，用 `id -u` 確認，不同就改 `docker/back/Dockerfile` 最後一行

## 素材來源

照片、中文標題、區域的顏色和說明來自題目素材。區域名稱依試題改成四個城市。相簿的英文標題是我們自己翻的，意見表單的四筆是假資料。這份範例沒有做中英切換、互動地圖、手機版和拖球驗證。
