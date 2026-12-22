// 意見表單：畫面在前端，資料要送去後端
const MESSAGES = {
  name: '請輸入您的姓名',
  email: '請輸入有效的電子郵件',
  message: '請簡述您的計畫',
};

class FeedbackForm {
  constructor(el, url) {
    this.$form = $(el);
    this.url = url;
    this.$form.on('input', () => this.validate());
    this.$form.on('submit', e => {
      e.preventDefault();
      this.send();
    });
  }

  // 規則寫在 HTML（required、type="email"），這裡只問 input 合不合格
  validate() {
    const errors = {};
    for (const f in MESSAGES) {
      if (!this.$form[0].elements[f].validity.valid) errors[f] = MESSAGES[f];
    }
    this.showErrors(errors);
  }

  send() {
    $.post(this.url, this.$form.serialize())
      .done(() => this.finish())
      .fail(xhr => this.showErrors(xhr.responseJSON ?? {}));
  }

  finish() {
    this.$form[0].reset();
    this.showErrors({});
    this.$form.find('.result').text('謝謝！我們已收到您的請求。');
  }

  showErrors(errors) {
    this.$form.find('.result').text('');
    ['name', 'email', 'message'].forEach(f => {
      this.$form.find(`[name=${f}]`).toggleClass('bad', f in errors);
      this.$form.find(`[data-error=${f}]`).text(errors[f] ?? '');
    });
  }
}
