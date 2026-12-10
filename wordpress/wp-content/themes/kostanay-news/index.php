<?php get_header(); ?>
<div class="wrap layout"><main>
<h1><?php if (is_search()) { echo 'Поиск: '.esc_html(get_search_query(false)); } elseif (is_archive()) { the_archive_title(); } else { echo 'Последние публикации'; } ?></h1>
<?php if (have_posts()): $i=0; $grid=false; while(have_posts()): the_post(); $lead=is_home() && !is_paged() && $i===0; if (!$lead && !$grid) { echo '<div class="news-grid">'; $grid=true; } ?>
<article <?php post_class($lead?'lead':'news-card'); ?>><a class="visual" href="<?php the_permalink(); ?>" aria-label="<?php echo esc_attr(get_the_title()); ?>"><?php qn_visual(); ?></a><div class="summary"><div class="meta"><?php the_category(', '); ?> · <?php echo esc_html(get_the_date()); ?></div><h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2><?php the_excerpt(); ?><a href="<?php the_permalink(); ?>">Читать далее</a></div></article>
<?php $i++; endwhile; if ($grid) echo '</div>'; the_posts_pagination(['prev_text'=>'Назад','next_text'=>'Далее']); else: ?><p class="empty">Публикации не найдены.</p><?php get_search_form(); endif; ?>
</main><?php get_sidebar(); ?></div><?php get_footer(); ?>
