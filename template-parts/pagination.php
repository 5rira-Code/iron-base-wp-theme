<?php
/**
 * ページネーション
 * 前へ・次へを常に表示（無効時は押せない状態）
 * 前/次にページがないときは非表示
 */
global $wp_query;
if ($wp_query->max_num_pages <= 1) {
  return;
}

$pagination_args = [
  'mid_size' => 1,
  'prev_text' => '<svg
    xmlns="http://www.w3.org/2000/svg" width="11" height="17.813" viewBox="0 0 11 17.813" >
    <path data-name="Icon material-navigate-next"
      d="M21.792,9l2.093,2.093-6.8,6.814,6.8,6.814-2.093,2.093-8.907-8.907Z"
      transform="translate(-12.885 -9)" fill="currentColor" class="previouspostslink"></path>
  </svg>',
  'next_text' => '<svg xmlns="http://www.w3.org/2000/svg"
    width="11" height="17.813" viewBox="0 0 11 17.813">
    <path data-name="Icon material-navigate-next"
      d="M14.978,9l-2.093,2.093,6.8,6.814-6.8,6.814,2.093,2.093,8.907-8.907Z"
      transform="translate(-12.885 -9)" fill="currentColor" class="nextpostslink"></path>
  </svg>',
];

$disabled_prev = '<span class="prev page-numbers is-disabled" aria-disabled="true">' . $pagination_args['prev_text'] . '</span>';
$disabled_next = '<span class="next page-numbers is-disabled" aria-disabled="true">' . $pagination_args['next_text'] . '</span>';

$max_num_pages = (int) $wp_query->max_num_pages;
$paged = max(1, (int) get_query_var('paged'));

ob_start();
the_posts_pagination($pagination_args);
$output = ob_get_clean();

if ($paged <= 1) {
  $output = preg_replace('/(<div class="nav-links">)/', '$1' . $disabled_prev, $output, 1);
}
if ($paged >= $max_num_pages) {
  $output = preg_replace('/(<\/div>)(\s*<\/nav>)/s', $disabled_next . '$1$2', $output, 1);
}
?>
<div class="wp-pagenavi layout-pagination" role="navigation" aria-label="ページネーション">
  <?php echo $output; ?>
</div>
