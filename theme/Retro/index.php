<?php
if (!isset($app_config)) exit;

/**
 * Retro — DouPress 轻博客主题（重构版）
 * 保留原复古卡片风格：照片框、雪碧图导航、灰标题条
 * 重构点：修复失效链接、语义化结构、CSS 变量化、响应式、SEO 清理
 */

// 导航"联系方式"实际指向的页面：优先 contact / about，否则取第一个已发布页面
$blogmi_contact_path = '';
$blogmi_pages_index = PATH_ROOT . '/data/pages/index/publish.php';
if (is_file($blogmi_pages_index)) {
  require $blogmi_pages_index;
  foreach (array('contact', 'about') as $blogmi_prefer) {
    if (isset($app_pages[$blogmi_prefer])) {
      $blogmi_contact_path = $blogmi_prefer;
      break;
    }
  }
  if ($blogmi_contact_path == '') {
    foreach ($app_pages as $blogmi_path => $blogmi_page) {
      $blogmi_contact_path = $blogmi_path;
      break;
    }
  }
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
  <meta name="author" content="Retro" />
  <link rel="icon" href="<?php app_site_link(); ?>/favicon.ico" />
  <title><?php app_seo_title(); ?></title>
  <link href="<?php app_theme_url('style.css'); ?>" type="text/css" rel="stylesheet" />
  <?php app_header_code(); ?>
</head>

<body>
  <div id="main">
    <header id="header">
      <div id="sitename"><a href="<?php app_site_link(); ?>" title="<?php app_site_desc(); ?>"><?php app_site_name(); ?></a></div>
    </header>

    <div class="layout">
      <main id="content">
        <div id="content_box">

        <?php if (app_is_post()) { ?>
          <article class="post">
            <h1 class="title"><?php app_post_link(); ?></h1>
            <div class="content">
              <?php app_post_content(); ?>
            </div>
            <div class="post_meta">
              <div class="post_date"><?php app_post_date(); ?></div>
              <div class="post_tag"><?php app_post_tags('', '', '', true); ?></div>
              <div class="post_views">浏览量：<?php app_post_hits(); ?></div>
              <?php if (app_mod_time_has()) { ?><div class="post_mod">最后修改：<?php app_mod_time(); ?></div><?php } ?>
              <div class="post_comm"><a href="<?php app_post_url(); ?>#comm">评论</a></div>
            </div>
          </article>
          <?php if (app_can_comment()) { ?>
            <div id="comm"><?php app_comment_code(); ?></div>
          <?php } ?>

        <?php } else if (app_is_page()) { ?>
          <article class="post">
            <h1 class="title"><?php app_post_title(); ?></h1>
            <div class="post_meta">
              <div class="post_views">浏览量：<?php app_post_hits(); ?></div>
              <?php if (app_mod_time_has()) { ?><div class="post_mod">最后修改：<?php app_mod_time(); ?></div><?php } ?>
            </div>
            <div class="content">
              <?php app_post_content(); ?>
            </div>
          </article>
          <?php if (app_can_comment()) { ?>
            <div id="comm"><?php app_comment_code(); ?></div>
          <?php } ?>

        <?php } else if (app_is_archive()) { ?>
          <article class="post">
            <h1 class="title">文章存档</h1>
            <div class="content archive-cols">
              <div class="archive-col">
                <h2 class="date_list">月份</h2>
                <ul class="archive-list"><?php app_date_list(); ?></ul>
              </div>
              <div class="archive-col">
                <h2 class="tag_list">标签</h2>
                <ul class="archive-list"><?php app_tag_list(); ?></ul>
              </div>
            </div>
          </article>

        <?php } else { ?>
          <?php if (app_is_tag()) { ?>
            <div id="page_info"><span><?php app_tag_name(); ?></span></div>
          <?php } else if (app_is_date()) { ?>
            <div id="page_info"><span><?php app_date_name(); ?></span></div>
          <?php } else if ($app_page_no != 1) { ?>
            <div id="page_info"><span>第 <?php echo $app_page_no; ?> 页</span></div>
          <?php } ?>

          <?php while (app_next_post()) { ?>
            <article class="post">
              <h1 class="title"><?php app_post_link(); ?></h1>
              <div class="content">
                <?php app_post_content(); ?>
              </div>
              <div class="post_meta">
                <div class="post_date"><?php app_post_date(); ?></div>
                <div class="post_tag"><?php app_post_tags('', '', '', true); ?></div>
                <div class="post_comm"><a href="<?php app_post_url(); ?>#comm">评论</a></div>
              </div>
            </article>
          <?php } ?>
        <?php } ?>

        </div>
        <div class="clear"></div>

        <?php if (!app_is_post() && !app_is_page() && !app_is_archive()) { ?>
          <div id="page_bar">
            <?php if (app_has_new()) { app_goto_new('«'); } ?>
            <?php if (app_has_old()) { app_goto_old('»'); } ?>
          </div>
        <?php } ?>
      </main>

      <aside id="sidebar">
        <div class="photo"><img src="<?php app_theme_url('photo.jpg'); ?>" alt="Retro"></div>
        <div class="about"><?php app_site_desc(); ?></div>
        <nav id="navbar">
          <a href="<?php app_site_link(); ?>" class="home" title="首页">首页</a>
          <a href="<?php app_get_url('archive'); ?>" class="archive" title="文章存档">文章存档</a>
          <?php if ($blogmi_contact_path != '') { ?>
            <a href="<?php app_get_url('', $blogmi_contact_path); ?>" class="contact" title="联系方式">联系方式</a>
          <?php } ?>
          <a href="<?php app_get_url('rss'); ?>" class="rss" title="RSS订阅" target="_blank">RSS订阅</a>
        </nav>
        <div class="clear"></div>
        <footer id="footer">
          Powered by <a href="http://doupress.org" target="_blank">DouPress</a><br/>
          网站浏览量：<?php app_site_hits(); ?>
          <?php app_icp_no(); ?>
        </footer>
      </aside>
    </div>
  </div>
<?php app_footer_code(); ?>
</body>

</html>
