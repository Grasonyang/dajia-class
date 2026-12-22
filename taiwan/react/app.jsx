import React, { useState, useEffect, createRoot } from './lib/react-19.2.0.js';

/*
  跟 jQuery 版對照
  - 拿資料：$.getJSON(...) 換成 fetch(...)，呼叫的 API 完全一樣
  - 記住第幾張：this.index 換成 useState(0)
  - 換一張：jQuery 要自己找到 .track 再改 transform；
            React 只要 setIndex(新的數字)，畫面會自己重畫
  - 錯誤訊息：jQuery 要自己把文字塞進 <span>；React 寫好 {errors.name}，資料變了就會跟著變
  一句話：jQuery 是「我去改畫面」，React 是「我改資料，畫面跟著資料走」
*/

// 一樣只靠一個數字 index；改了數字，React 會自己更新畫面
function Carousel({ photos }) {
  const [index, setIndex] = useState(0);
  const n = photos.length;
  const show = i => setIndex((i + n) % n);

  return (
    <div className="carousel">
      <div className="track" style={{ transform: `translateX(${-100 * index}%)` }}>
        {photos.map(p => (
          <figure className="slide" key={p.id}>
            <img src={'../images/' + p.image} alt={p.title_zh} />
            <figcaption>{p.title_zh}</figcaption>
          </figure>
        ))}
      </div>
      <button className="prev" aria-label="上一張" onClick={() => show(index - 1)}>‹</button>
      <button className="next" aria-label="下一張" onClick={() => show(index + 1)}>›</button>
    </div>
  );
}

// 把表單送到 API，回傳 { ok, data }
async function post(path, form) {
  const res = await fetch('../api/' + path, { method: 'POST', body: new FormData(form) });
  return { ok: res.ok, data: await res.json() };
}

function FeedbackForm() {
  const [errors, setErrors] = useState({});
  const [done, setDone] = useState(false);

  async function send(e) {
    e.preventDefault();
    const form = e.target;
    const { ok, data } = await post('submissions', form);
    setDone(ok);
    setErrors(ok ? {} : data);
    if (ok) form.reset();
  }

  return (
    <form className="feedback" noValidate onSubmit={send}>
      <label>姓名 <input name="name" /></label>
      <span className="error">{errors.name}</span>
      <label>電子郵件 <input name="email" /></label>
      <span className="error">{errors.email}</span>
      <label>訊息 <textarea name="message" rows="4" /></label>
      <span className="error">{errors.message}</span>
      <button className="send">送出</button>
      {done && <p className="result">謝謝！我們已收到您的請求。</p>}
    </form>
  );
}

// 看全部意見；還沒登入就先顯示登入表單
function Submissions() {
  const [rows, setRows] = useState(null);
  const [failed, setFailed] = useState(false);

  async function load() {
    const res = await fetch('../api/submissions?sort=submitted_at&dir=DESC');
    if (res.ok) setRows(await res.json());
  }
  useEffect(() => { load(); }, []);

  async function login(e) {
    e.preventDefault();
    const { ok } = await post('login', e.target);
    setFailed(!ok);
    if (ok) load();
  }

  if (!rows) return (
    <form className="feedback" onSubmit={login}>
      <label>帳號 <input name="user" /></label>
      <label>密碼 <input name="password" type="password" /></label>
      <span className="error">{failed && '帳號或密碼錯誤'}</span>
      <button className="send">登入後看意見</button>
    </form>
  );
  return (
    <>
      <button onClick={load}>重新整理</button>
      <table>
        <tbody>
          {rows.map(r => (
            <tr key={r.id}>
              <td>{r.id}</td><td>{r.name}</td><td>{r.message}</td><td>{r.status}</td><td>{r.submitted_at}</td>
            </tr>
          ))}
        </tbody>
      </table>
    </>
  );
}

function App() {
  const [photos, setPhotos] = useState([]);
  useEffect(() => {
    fetch('../api/photos').then(res => res.json()).then(setPhotos);
  }, []);

  return (
    <>
      <h1>文化美食（React 版）</h1>
      {photos.length > 0 && <Carousel photos={photos} />}
      <h1>聯絡我們</h1>
      <FeedbackForm />
      <h1>全部意見</h1>
      <Submissions />
    </>
  );
}

createRoot(document.getElementById('root')).render(<App />);
