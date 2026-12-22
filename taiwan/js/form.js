// 意見表單：畫面在前端，資料要送去後端
class FeedbackForm {
  constructor(el, url) {
    this.$form = $(el);
    this.url = url;
    this.$form.on('input', () => this.validate());
    this.$form.on('submit', e => {
      e.preventDefault();
      if (this.validate()) this.send();
    });
  }

  validate() {
    const { name, email, message } = this.$form[0].elements;
    const errors = {};
    if (!name.value.trim()) errors.name = '請輸入您的姓名';
    if (!/^\S+@\S+\.\S+$/.test(email.value)) errors.email = '請輸入有效的電子郵件';
    if (!message.value.trim()) errors.message = '請簡述您的計畫';
    this.showErrors(errors);
    return Object.keys(errors).length === 0;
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
