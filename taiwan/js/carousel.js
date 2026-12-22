// 手動輪播：整個元件只靠一個數字 index
class Carousel {
  constructor(el, photos) {
    this.$el = $(el);
    this.photos = photos;
    this.index = 0;
    this.render();
    this.show(0);
  }

  render() {
    this.$slides = this.photos.map(p =>
      $('<figure class="slide">').append(
        $('<img>').attr({ src: 'images/' + p.image, alt: p.title_zh }),
        $('<figcaption>').text(p.title_zh)
      )
    );
    this.$el.empty().append(
      $('<div class="track">').append(this.$slides),
      $('<button class="prev" aria-label="上一張">‹</button>').on('click', () => this.prev()),
      $('<button class="next" aria-label="下一張">›</button>').on('click', () => this.next())
    );
  }

  show(i) {
    const n = this.photos.length;
    this.index = (i + n) % n;
    this.$el.find('.track')
      .css('transform', `translateX(${-100 * this.index}%)`);
  }

  next() { 
    this.show(this.index + 1); 
  }
  
  prev() { 
    this.show(this.index - 1); 
  }

  destroy() { 
    this.$el.empty().off(); 
  }
}

// 自動輪播 = 手動輪播 + 計時器
class AutoCarousel extends Carousel {
  constructor(el, photos) {
    super(el, photos);
    this.start();
    this.$el.on('mouseenter', () => this.stop());
    this.$el.on('mouseleave', () => this.start());
  }

  start() {
    this.stop();
    this.timer = setInterval(() => this.next(), 2500);
  }
  stop() { clearInterval(this.timer); }

  destroy() { this.stop(); super.destroy(); }
}

// 3D 輪播 = 自動輪播，只換掉 show() 的擺法
class Carousel3D extends AutoCarousel {
  show(i) {
    const n = this.photos.length;
    this.index = (i + n) % n;
    this.$slides.forEach(($slide, k) => {
      let d = (k - this.index + n) % n;   // 離中間幾張
      if (d > n / 2) d -= n;              // 太遠就改從左邊算
      $slide.css({
        transform: `translateX(${d * 65}%) rotateY(${d * -35}deg)
                    scale(${1 - Math.abs(d) * 0.15})`,
        zIndex: n - Math.abs(d),
        opacity: Math.abs(d) > 2 ? 0 : 1,
      });
    });
  }
}

// 展示方式對應到哪個類別
const MODES = {
  manual: Carousel,
  auto: AutoCarousel,
  '3d': Carousel3D,
};
