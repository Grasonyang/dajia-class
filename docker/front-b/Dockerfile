# 前端 B（另一個外場）：Node.js，送出 React 版
FROM node:22-alpine

# 放我們的小伺服器。它沒有用到任何套件，所以不用 npm install
COPY server.js /server.js

# 容器一啟動就執行它
CMD ["node", "/server.js"]
