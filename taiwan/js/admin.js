// 如果現場的 .htaccess 沒作用，改成 'api/index.php?path='，其他都不用動
const API = 'api/';

// 所有動作共用一個函式，差別只在 method 和網址
function call(method, url, data) {
  return $.ajax({ method, url: API + url, data })
    .fail(xhr => {
      if (xhr.status === 401) location.href = 'index.html';   // 沒登入就導回前台
      $('#message').text(xhr.responseJSON?.error ?? '操作失敗');
    });
}
$('#logout').on('click', () => call('DELETE', 'login').done(() => location.href = 'index.html'));

// 意見表單
const SORTS = { '': '不排序', name: '姓名', email: '電子郵件', submitted_at: '送出時間', status: '處理狀態' };
const STATUSES = ['未處理', '已處理', '無效'];
for (const [value, text] of Object.entries(SORTS)) $('#sort, #sort2').append(new Option(text, value));

function loadSubmissions() {
  const order = { sort: $('#sort').val(), dir: $('#dir').val(), sort2: $('#sort2').val(), dir2: $('#dir2').val() };
  call('GET', 'submissions', order).done(rows => {
    $('#submissions').empty().append(rows.map(row => {
      const $status = $('<select>').append(STATUSES.map(s => new Option(s, s))).val(row.status)
        .on('change', () => call('PUT', `submissions/${row.id}`, { status: $status.val() }));
      return $('<tr>').append(
        [row.id, row.name, row.email, row.message, $status, row.submitted_at].map(v => $('<td>').append(v instanceof $ ? v : document.createTextNode(v)))
      );
    }));
  });
}
$('#sort, #dir, #sort2, #dir2').on('change', loadSubmissions);

// 相簿：一列就是一個元件，新增和修改共用
class PhotoRow {
  constructor(photo) {
    this.photo = photo;
    this.$img = $('<img alt="">').attr('src', photo.image ? 'images/' + photo.image : '');
    this.$file = $('<input type="file" accept="image/*">');
    this.$zh = $('<input>').val(photo.title_zh);
    this.$en = $('<input>').val(photo.title_en);
    this.$el = $('<tr>').append(
      $('<td>').append(this.$img, this.$file), $('<td>').append(this.$zh), $('<td>').append(this.$en),
      $('<td>').append(
        $('<button class="save">儲存</button>').on('click', () => this.save()),
        $('<button class="remove">刪除</button>').on('click', () => this.remove())
      )
    );
  }

  async save() {
    const data = { title_zh: this.$zh.val(), title_en: this.$en.val() };
    try {
      if (this.$file[0].files.length) data.image = await this.upload();
      else if (!this.photo.id) return $('#message').text('請先選擇照片');
      if (this.photo.id) await call('PUT', `photos/${this.photo.id}`, data);
      else await call('POST', 'photos', data);
      loadPhotos();
    } catch { /* 錯誤訊息已經由 call 或 upload 顯示 */ }
  }

  async upload() {
    const body = new FormData();
    body.append('file', this.$file[0].files[0]);
    const res = await $.ajax({ method: 'POST', url: API + 'upload', data: body, processData: false, contentType: false })
      .fail(xhr => $('#message').text(xhr.responseJSON?.error ?? '上傳失敗'));
    return res.image;
  }

  remove() {
    if (!this.photo.id) return this.$el.remove();
    call('DELETE', `photos/${this.photo.id}`).done(loadPhotos);
  }
}

function loadPhotos() {
  $('#message').text('');
  call('GET', 'photos').done(rows => $('#photos').empty().append(rows.map(p => new PhotoRow(p).$el)));
}
$('#add').on('click', () => $('#photos').append(new PhotoRow({ title_zh: '', title_en: '' }).$el));

// 展示方式
call('GET', 'mode').done(mode => $('#mode').val(mode));
$('#mode').on('change', () => call('PUT', 'mode', { value: $('#mode').val() }));

loadSubmissions();
loadPhotos();
