# 前端 A（外場）：最一般的 Ubuntu，裝一個網頁伺服器，送出 HTML 和 jQuery
FROM ubuntu:24.04

# 安裝 nginx，裝完順手清掉暫存檔
RUN apt-get update && apt-get install -y nginx && rm -rf /var/lib/apt/lists/*

# 換成我們自己的設定
COPY nginx.conf /etc/nginx/sites-enabled/default

# 容器一啟動就執行 nginx，並留在前景
CMD ["nginx", "-g", "daemon off;"]
