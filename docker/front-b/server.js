// 前端 B 的伺服器：送出 React 的檔案，API 和照片轉給後端
const http = require('http');
const fs = require('fs');
const path = require('path');

const ROOT = '/site';
const TYPES = {
  '.html': 'text/html',
  '.js': 'text/javascript',
  '.jsx': 'text/javascript',
  '.css': 'text/css' 
};

// 把請求原封不動轉給後端容器 back，再把回應轉回來
function forward(req, res) {
  const options = {
    host: 'back',
    path: req.url,
    method: req.method,
    headers: req.headers 
  };
  const toBack = http.request(options, answer => {
    res.writeHead(answer.statusCode, answer.headers);
    answer.pipe(res);
  });
  toBack.on('error', () => res.writeHead(502).end('後端沒有回應'));
  req.pipe(toBack);
}

http.createServer((req, res) => {
  if (/^\/(api|images)\//.test(req.url))
    return forward(req, res);

  const url = path.normalize(req.url.split('?')[0]);
  const file = path.join(ROOT, url === '/' ? 'index.html' : url);
  fs.readFile(file, (error, content) => {
    if (error)
      return res.writeHead(404).end('找不到檔案');
    res.writeHead(200, { 
      'Content-Type': `${TYPES[path.extname(file)] ?? 'application/octet-stream'}; charset=utf-8` 
    });
    res.end(content);
  });
}).listen(3000);
