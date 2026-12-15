<?php
if (!isset($app_config)) exit;

/**
 * Lens — DouPress 图片展示主题
 * 瀑布流图片墙：点击图片弹出 lightbox 大图
 * 支持左右按钮 / 方向键 / 鼠标滚轮切图、点击大图新窗口查看原图、Esc 关闭
 */

/**
 * 提取文章内容中的全部图片地址（列表页聚合用）
 * 直接读取文章数据文件，不污染当前页面的全局状态
 */
function lens_post_images($id)
{
  static $cache = array();
  if (isset($cache[$id])) {
    return $cache[$id];
  }

  $imgs = array();
  $file = PATH_ROOT . '/data/posts/data/' . $id . '.dat';
  if (is_file($file)) {
    $data = unserialize(file_get_contents($file));
    $content = is_array($data) && isset($data['content']) ? $data['content'] : '';
    if ($content != '') {
      // 数据文件中内容为 HTML 转义存储（与 app_post_content 输出管线一致），先解码再提取
      $content = htmlspecialchars_decode($content);
      preg_match_all('/<img[^>]*src=([\'"])([^\'"]+)\\1/i', $content, $m);
      foreach ($m[2] as $src) {
        $src = trim(htmlspecialchars_decode($src));
        if ($src != '') {
          $imgs[] = $src;
        }
      }
    }
  }

  $cache[$id] = $imgs;
  return $imgs;
}

/** 转义文本（列表标题等） */
function lens_esc($text)
{
  return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="zh-CN">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="description" content="<?php app_seo_description(); ?>" />
  <meta name="keywords" content="<?php app_seo_keywords(); ?>" />
  <meta name="generator" content="DouPress" />
  <link rel="icon" href="<?php app_site_link(); ?>/favicon.ico" />
  <title><?php app_seo_title(); ?></title>
  <link href="<?php app_theme_url('style.css'); ?>" rel="stylesheet" />
  <?php app_header_code(); ?>
</head>

<body>

<header class="site-header">
  <div class="header-inner">
    <a class="brand" href="<?php app_site_link(); ?>"><?php app_site_name(); ?></a>
    <nav class="header-nav">
      <a href="<?php app_get_url('archive'); ?>">归档</a>
      <a href="<?php app_get_url('rss'); ?>" target="_blank">RSS</a>
    </nav>
  </div>
</header>

<?php if (app_is_tag()) { ?>
  <div class="filter-bar"><span class="filter-chip">分类：<?php app_tag_name(); ?></span></div>
<?php } else if (app_is_date()) { ?>
  <div class="filter-bar"><span class="filter-chip">归档：<?php app_date_name(); ?></span></div>
<?php } else if ($app_path_type == 'index' && $app_page_no != 1) { ?>
  <div class="filter-bar"><span class="filter-chip">第 <?php echo $app_page_no; ?> 页</span></div>
<?php } ?>

<main class="main">

  <?php if (app_is_post()) { ?>
    <article class="single">
      <h1 class="single-title"><?php app_post_title(); ?></h1>
      <div class="meta">
        <time><?php app_post_date(); ?></time>
        <span class="meta-tags"><?php app_post_tags('', '', '', true); ?></span>
        <span><?php app_post_hits(); ?> 次浏览</span>
        <?php if (app_mod_time_has()) { ?><span>更新于 <?php app_mod_time(); ?></span><?php } ?>
      </div>
      <div class="content">
        <?php app_post_content(); ?>
      </div>
    </article>
    <?php if (app_can_comment()) { ?>
      <section class="comments"><?php app_comment_code(); ?></section>
    <?php } ?>

  <?php } else if (app_is_page()) { ?>
    <article class="single">
      <h1 class="single-title"><?php app_post_title(); ?></h1>
      <div class="meta">
        <span><?php app_post_hits(); ?> 次浏览</span>
        <?php if (app_mod_time_has()) { ?><span>更新于 <?php app_mod_time(); ?></span><?php } ?>
      </div>
      <div class="content">
        <?php app_post_content(); ?>
      </div>
    </article>
    <?php if (app_can_comment()) { ?>
      <section class="comments"><?php app_comment_code(); ?></section>
    <?php } ?>

  <?php } else if (app_is_archive()) { ?>
    <article class="single">
      <h1 class="single-title">图片归档</h1>
      <div class="archive-cols">
        <div class="archive-col">
          <h2>按月份</h2>
          <ul class="archive-list"><?php app_date_list(); ?></ul>
        </div>
        <div class="archive-col">
          <h2>按分类</h2>
          <ul class="archive-list"><?php app_tag_list(); ?></ul>
        </div>
      </div>
    </article>

  <?php } else { ?>
    <?php $lens_grid_open = false; ?>
    <?php while (app_next_post()) { ?>
      <?php $lens_imgs = lens_post_images($app_post_id); ?>
      <?php if (!empty($lens_imgs)) { ?>
        <?php if (!$lens_grid_open) { echo '<div class="gallery">'; $lens_grid_open = true; } ?>
        <?php foreach ($lens_imgs as $lens_src) { ?>
          <a class="gallery-item" href="<?php echo lens_esc($lens_src); ?>"
             data-caption="<?php echo lens_esc($app_post['title']); ?>"
             title="<?php echo lens_esc($app_post['title']); ?>">
            <img src="<?php echo lens_esc($lens_src); ?>" alt="<?php echo lens_esc($app_post['title']); ?>" loading="lazy" />
            <span class="gallery-item-caption"><?php echo lens_esc($app_post['title']); ?></span>
          </a>
        <?php } ?>
      <?php } ?>
    <?php } ?>
    <?php if ($lens_grid_open) { echo '</div>'; } else { ?>
      <p class="empty-tip">暂无图片内容。</p>
    <?php } ?>

    <?php if (app_has_new() || app_has_old()) { ?>
      <nav class="pager">
        <?php if (app_has_new()) { app_goto_new('« 上一页'); } ?>
        <?php if (app_has_old()) { app_goto_old('下一页 »'); } ?>
      </nav>
    <?php } ?>
  <?php } ?>

</main>

<footer class="site-footer">
  <p>Powered by <a href="http://doupress.org" target="_blank">DouPress</a>
    <?php if (isset($app_config['site_icpno']) && $app_config['site_icpno'] != '') { ?>
      · <?php echo $app_config['site_icpno']; ?>
    <?php } ?>
  </p>
</footer>

<!-- Lightbox 大图查看层 -->
<div class="lightbox" id="lightbox" aria-hidden="true">
  <div class="lightbox-backdrop" data-lightbox-close></div>
  <div class="lightbox-body">
    <button class="lightbox-close" type="button" title="关闭 (Esc)" data-lightbox-close>&times;</button>
    <button class="lightbox-prev" type="button" title="上一张 (←)">&lsaquo;</button>
    <figure class="lightbox-figure">
      <img class="lightbox-img" id="lightbox-img" src="" alt="" />
      <figcaption class="lightbox-caption">
        <span id="lightbox-caption-text"></span>
        <span class="lightbox-counter" id="lightbox-counter"></span>
      </figcaption>
    </figure>
    <button class="lightbox-next" type="button" title="下一张 (→)">&rsaquo;</button>
  </div>
</div>

<script>
(function () {
  'use strict';

  var lightbox = document.getElementById('lightbox');
  var lightboxImg = document.getElementById('lightbox-img');
  var captionText = document.getElementById('lightbox-caption-text');
  var counterEl = document.getElementById('lightbox-counter');
  if (!lightbox || !lightboxImg) {
    return;
  }

  var items = [];       // { src, caption }
  var current = -1;
  var lastFocus = null;

  function openLightbox(index) {
    if (index < 0 || index >= items.length) {
      return;
    }
    current = index;
    lastFocus = document.activeElement;
    lightboxImg.src = items[index].src;
    lightboxImg.alt = items[index].caption;
    captionText.textContent = items[index].caption;
    counterEl.textContent = items.length > 1 ? (index + 1) + ' / ' + items.length : '';
    lightbox.classList.add('lightbox-open');
    lightbox.setAttribute('aria-hidden', 'false');
    document.body.style.overflow = 'hidden';
  }

  function closeLightbox() {
    lightbox.classList.remove('lightbox-open');
    lightbox.setAttribute('aria-hidden', 'true');
    document.body.style.overflow = '';
    lightboxImg.src = '';
    current = -1;
    if (lastFocus && lastFocus.focus) {
      lastFocus.focus();
    }
  }

  function step(dir) {
    if (current < 0 || items.length < 2) {
      return;
    }
    openLightbox((current + dir + items.length) % items.length);
  }

  function collect() {
    /* 1) 图片墙卡片 */
    var cards = document.querySelectorAll('.gallery-item');
    for (var i = 0; i < cards.length; i++) {
      var img = cards[i].querySelector('img');
      items.push({
        src: cards[i].getAttribute('href') || (img ? img.getAttribute('src') : ''),
        caption: cards[i].getAttribute('data-caption') || cards[i].title || ''
      });
    }
    /* 2) 正文中的图片（单篇页） */
    if (items.length === 0) {
      var imgs = document.querySelectorAll('.content img');
      for (var j = 0; j < imgs.length; j++) {
        var src = imgs[j].getAttribute('src') || '';
        if (src != '') {
          items.push({ src: src, caption: imgs[j].alt || '' });
        }
      }
    }
  }

  collect();

  /* 点击图片墙卡片 → 打开对应图片（阻止默认跳转原图） */
  var grid = document.querySelector('.gallery');
  if (grid) {
    grid.addEventListener('click', function (e) {
      var card = e.target.closest('.gallery-item');
      if (!card) {
        return;
      }
      e.preventDefault();
      var src = card.getAttribute('href') || '';
      for (var i = 0; i < items.length; i++) {
        if (items[i].src === src) {
          openLightbox(i);
          return;
        }
      }
      openLightbox(0);
    });
  }

  /* 正文图片点击 → 弹出查看 */
  var contents = document.querySelectorAll('.content');
  for (var k = 0; k < contents.length; k++) {
    contents[k].addEventListener('click', function (e) {
      var img = e.target.closest('img');
      if (!img) {
        return;
      }
      e.preventDefault();
      var src = img.getAttribute('src') || '';
      for (var i = 0; i < items.length; i++) {
        if (items[i].src === src) {
          openLightbox(i);
          return;
        }
      }
      items.push({ src: src, caption: img.alt || '' });
      openLightbox(items.length - 1);
    });
  }

  /* 按钮：关闭 / 前后切换 */
  var closers = lightbox.querySelectorAll('[data-lightbox-close]');
  for (var c = 0; c < closers.length; c++) {
    closers[c].addEventListener('click', closeLightbox);
  }
  lightbox.querySelector('.lightbox-prev').addEventListener('click', function () { step(-1); });
  lightbox.querySelector('.lightbox-next').addEventListener('click', function () { step(1); });

  /* 键盘：方向键切换、Esc 关闭 */
  document.addEventListener('keydown', function (e) {
    if (current < 0) {
      return;
    }
    if (e.key === 'Escape') {
      closeLightbox();
    } else if (e.key === 'ArrowLeft') {
      step(-1);
    } else if (e.key === 'ArrowRight') {
      step(1);
    }
  });

  /* 鼠标滚轮切换图片 */
  lightbox.addEventListener('wheel', function (e) {
    if (current < 0) {
      return;
    }
    e.preventDefault();
    if (e.deltaY > 0 || e.deltaX > 0) {
      step(1);
    } else if (e.deltaY < 0 || e.deltaX < 0) {
      step(-1);
    }
  }, { passive: false });

  /* 双击/点击大图 → 新窗口查看原图（按钮区域除外） */
  lightboxImg.addEventListener('click', function (e) {
    if (current < 0) {
      return;
    }
    e.stopPropagation();
    window.open(items[current].src, '_blank');
  });

  /* 触屏滑动切换 */
  var touchX = null;
  lightbox.addEventListener('touchstart', function (e) {
    touchX = e.touches[0].clientX;
  }, { passive: true });
  lightbox.addEventListener('touchend', function (e) {
    if (touchX === null || current < 0) {
      return;
    }
    var dx = e.changedTouches[0].clientX - touchX;
    if (Math.abs(dx) > 50) {
      step(dx < 0 ? 1 : -1);
    }
    touchX = null;
  }, { passive: true });
})();
</script>

<?php app_footer_code(); ?>
</body>

</html>
