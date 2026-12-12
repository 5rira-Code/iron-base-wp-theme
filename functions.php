<?php
function my_setup()
{
    add_theme_support('post-thumbnails'); // アイキャッチ画像を有効化
    add_theme_support('automatic-feed-links'); // 投稿とコメントのRSSフィードのリンクを有効化
    add_theme_support('title-tag'); // titleタグ自動生成
    add_theme_support('html5', array( // HTML5による出力
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
    ));
}
add_action('after_setup_theme', 'my_setup');

/**
 * CSS / JS の読み込み
 *
 * トップページは旧 style.css を一切読み込まない「クリーンルーム」構成にしている。
 * 旧CSSは122KBあり、詳細度の衝突を潰しながら上書きするより、
 * 読み込まないほうが結果も保守性も確実に良い。
 * 下層ページは従来どおり旧CSSで表示し、共通シェル（ヘッダー・フッター）だけ
 * 新デザインを後勝ちで被せる。
 */
function iron_base_assets()
{
    $uri = get_template_directory_uri();
    $dir = get_template_directory();
    $ver = function ($rel) use ($dir) {
        $path = $dir . $rel;
        return file_exists($path) ? (string) filemtime($path) : '1.0.0';
    };

    // Google Fonts: Archivo（可変幅・見出し）/ Zen Kaku Gothic New（和文見出し）/ Noto Sans JP（本文）
    wp_enqueue_style(
        'iron-fonts',
        'https://fonts.googleapis.com/css2?family=Archivo:wdth,wght@100..125,400..900&family=Noto+Sans+JP:wght@400;500;700&family=Zen+Kaku+Gothic+New:wght@700;900&display=swap',
        array(),
        null
    );

    if (is_front_page()) {
        // --- トップページ: 新デザインのみ ---
        wp_enqueue_style('iron-shell', $uri . '/assets/css/iron-shell.css', array('iron-fonts'), $ver('/assets/css/iron-shell.css'));
        wp_enqueue_style('iron-front', $uri . '/assets/css/iron-front.css', array('iron-shell'), $ver('/assets/css/iron-front.css'));
        wp_enqueue_script('iron-js', $uri . '/assets/js/iron.js', array(), $ver('/assets/js/iron.js'), true);
        return;
    }

    // --- 下層ページ: 旧テーマ資産 + 共通シェルを後勝ちで ---
    wp_deregister_script('jquery');
    wp_enqueue_script('jquery', '//code.jquery.com/jquery-3.6.1.min.js', array(), '3.6.1', false);

    wp_enqueue_script('gsap', 'https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js', array(), '3.12.5', true);
    wp_enqueue_script('gsap-scrolltrigger', 'https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js', array('gsap'), '3.12.5', true);

    wp_enqueue_style('swiper-css', $uri . '/assets/css/lib/swiper-bundle.min.css', array(), '1.0.0');
    wp_enqueue_script('swiper-js', $uri . '/assets/js/lib/swiper-bundle.min.js', array(), '1.0.0', true);

    wp_enqueue_style('font-awesome', 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css', array(), '6.5.1');

    wp_enqueue_script('main-js', $uri . '/assets/js/main.js', array('jquery', 'gsap', 'gsap-scrolltrigger', 'swiper-js'), '1.0.1', true);
    wp_enqueue_style('style-css', $uri . '/assets/css/style.css', array('swiper-css'), '1.0.1');

    // 旧CSSの後に読み込むことで、共通シェルと下層ページの配色が後勝ちになる
    wp_enqueue_style('iron-shell', $uri . '/assets/css/iron-shell.css', array('style-css', 'iron-fonts'), $ver('/assets/css/iron-shell.css'));
    wp_enqueue_style('iron-pages', $uri . '/assets/css/iron-pages.css', array('iron-shell'), $ver('/assets/css/iron-pages.css'));
    wp_enqueue_script('iron-js', $uri . '/assets/js/iron.js', array(), $ver('/assets/js/iron.js'), true);
}
add_action('wp_enqueue_scripts', 'iron_base_assets');

// カスタム投稿の表示件数を指定
function custom_posts_per_page($query)
{
    if (!is_admin() && $query->is_main_query()) {
        // カスタム投稿のスラッグを記述
        if (is_post_type_archive('voice')) {
            // 表示件数を指定
            $query->set('posts_per_page', 6);
        }
    }
}
add_action('pre_get_posts', 'custom_posts_per_page');

/**
 * 前へ・次へボタンを常に表示するカスタムページネーション
 * 前のページ/次のページがない場合は無効化（押せない状態）で表示
 * ページがないとき（投稿0件）は前へ・次へを非表示
 *
 * @param array $args the_posts_pagination と同じ引数
 */
function custom_the_posts_pagination($args = [])
{
    global $wp_query;

    $defaults = [
        'mid_size'           => 1,
        'prev_text'          => '&laquo; Previous',
        'next_text'          => 'Next &raquo;',
        'screen_reader_text' => __('Posts pagination', 'textdomain'),
        'aria_label'         => __('Posts pagination', 'textdomain'),
        'class'              => 'pagination',
    ];
    $args = wp_parse_args($args, $defaults);

    $max_num_pages = (int) $wp_query->max_num_pages;
    $paged         = max(1, (int) get_query_var('paged'));

    // ページがないとき（投稿0件）：前へ・次へどちらもないので非表示
    if ($max_num_pages < 1) {
        return;
    }

    $prev_svg = $args['prev_text'];
    $next_svg = $args['next_text'];

    $disabled_prev = '<span class="prev page-numbers is-disabled" aria-disabled="true">' . $prev_svg . '</span>';
    $disabled_next = '<span class="next page-numbers is-disabled" aria-disabled="true">' . $next_svg . '</span>';

    $links = '';

    if ($max_num_pages <= 1) {
        // ページが1つだけ：前へ・次へ両方無効で表示
        $links = $disabled_prev . $disabled_next;
    } else {
        $paginate_args = [
            'mid_size'  => isset($args['mid_size']) ? $args['mid_size'] : 1,
            'prev_text' => $args['prev_text'],
            'next_text' => $args['next_text'],
            'total'     => $max_num_pages,
            'current'  => $paged,
            'base'      => str_replace(999999999, '%#%', esc_url(get_pagenum_link(999999999))),
        ];
        $links = paginate_links($paginate_args);
        $links = $links ?: '';

        if ($paged <= 1) {
            // 1ページ目：前へを無効で先頭に追加
            $links = $disabled_prev . $links;
        }
        if ($paged >= $max_num_pages) {
            // 最終ページ：次へを無効で末尾に追加
            $links = $links . $disabled_next;
        }
    }

    echo _navigation_markup($links, $args['class'], $args['screen_reader_text'], $args['aria_label']);
}

/**
 * サイトのワードマークを出力する
 *
 * 旧実装はSVG内で Bebas Neue / Oswald を指定していたが、どちらも読み込んでいないため
 * 実際には Arial Black にフォールバックしていた。テキストで出して Archivo（可変幅900）を
 * 効かせるほうが、拡大しても崩れず選択・検索もできる。
 */
function portfolio_logo_svg()
{
    echo '<span class="wordmark">IRON&nbsp;BASE</span>';
}

