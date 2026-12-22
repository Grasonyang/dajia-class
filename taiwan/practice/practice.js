// 只要完成三個 TODO。按鈕已經接好了。
class Carousel {
  constructor(el) {
    this.$el = $(el);
    this.count = this.$el.find('.slide').length;
    this.index = 0;
    this.$el.find('.next').on('click', () => this.next());
    this.$el.find('.prev').on('click', () => this.prev());
  }

  show(i) {
    // TODO 1：算出新的 index，超過最後一張要回到第一張

    // TODO 2：把 .track 往左移 index 張，一張是 100%

  }

  // TODO 3：下一張和上一張，都只要呼叫 show()
  next() { }
  prev() { }
}

new Carousel('#album');
