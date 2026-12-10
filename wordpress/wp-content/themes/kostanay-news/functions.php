<?php
if (!defined('ABSPATH')) exit;
function qn_setup() {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('automatic-feed-links');
    add_theme_support('html5', ['search-form', 'gallery', 'caption']);
    register_nav_menus(['primary' => 'Основное меню']);
}
add_action('after_setup_theme', 'qn_setup');
function qn_styles() { wp_enqueue_style('qn-style', get_stylesheet_uri(), [], '1.0'); }
add_action('wp_enqueue_scripts', 'qn_styles');
function qn_fallback_menu() {
    echo '<ul><li><a href="' . esc_url(home_url('/')) . '">Главная</a></li>';
    wp_list_categories(['title_li'=>'', 'hide_empty'=>true]);
    wp_list_pages(['title_li'=>'', 'depth'=>1]);
    echo '</ul>';
}
function qn_visual() {
    if (has_post_thumbnail()) { the_post_thumbnail('large'); return; }
    $categories = get_the_category();
    $slug = $categories ? $categories[0]->slug : '';
    $design = [
        'qn-city'=>['#dce7ef','#55768c','city'],
        'qn-education'=>['#e8e4d9','#8c7956','book'],
        'qn-tech'=>['#dbe7e6','#4a7974','tech'],
        'qn-sport'=>['#e1eadc','#5f8054','sport'],
        'qn-culture'=>['#e8e1eb','#81688e','culture'],
    ];
    [$bg,$fg,$type] = $design[$slug] ?? ['#dce7ef','#55768c','city'];
    $shapes = [
        'city'=>'<path d="M55 190V96h78v94m18 0V61h91v129m18 0v-74h65v74M38 190h324"/><path d="M76 117h36m-36 24h36m64-57h42m-42 25h42m-42 25h42m63 5h23m-23 23h23"/>',
        'book'=>'<path d="M200 76c-42-30-87-24-124-11v111c46-12 87-10 124 16 37-26 78-28 124-16V65c-37-13-82-19-124 11v116M99 92h65m-65 22h65m-65 22h65m72-44h65m-65 22h65m-65 22h65"/>',
        'tech'=>'<rect x="81" y="52" width="238" height="126" rx="6"/><path d="M169 178v23m62-23v23m-91 0h120M113 83h174m-174 20h117m-117 20h146"/>',
        'sport'=>'<circle cx="200" cy="125" r="78"/><path d="M122 125h156M200 47v156M144 69c67 22 67 90 0 112m112-112c-67 22-67 90 0 112"/>',
        'culture'=>'<path d="M77 91l123-43 123 43H77zm13 100h220M102 106v65m52-65v65m46-65v65m46-65v65m52-65v65M78 176h244"/>',
    ];
    echo '<svg aria-hidden="true" viewBox="0 0 400 250" xmlns="http://www.w3.org/2000/svg"><rect width="400" height="250" fill="'.esc_attr($bg).'"/><g fill="none" stroke="'.esc_attr($fg).'" stroke-width="4" stroke-linejoin="round" stroke-linecap="round">'.$shapes[$type].'</g></svg>';
}
function qn_admin_menu() {
    add_theme_page('Настройка Qostanay News', 'Настройка Qostanay News', 'manage_options', 'qn-setup', 'qn_admin_page');
}
add_action('admin_menu', 'qn_admin_menu');
function qn_admin_page() {
    if (!current_user_can('manage_options')) return;
    echo '<div class="wrap"><h1>Настройка Qostanay News</h1>';
    if (get_option('qn_demo_ready')) {
        echo '<p>Учебный портал создан. Редактируйте материалы через разделы «Записи» и «Страницы».</p><p><a class="button button-primary" href="'.esc_url(home_url('/')).'">Открыть сайт</a></p>';
    } else {
        echo '<p>Будут созданы 5 рубрик, 10 демонстрационных статей, 2 страницы и меню. Название сайта изменится на Qostanay News, главная станет лентой записей. Существующие записи и страницы не удаляются.</p><form method="post" action="'.esc_url(admin_url('admin-post.php')).'"><input type="hidden" name="action" value="qn_create_demo">';
        wp_nonce_field('qn_create_demo'); submit_button('Создать новостной сайт'); echo '</form>';
    }
    echo '</div>';
}
function qn_check($value) {
    if (is_wp_error($value)) wp_die(esc_html($value->get_error_message()));
    if (!$value) wp_die('Не удалось сохранить данные.');
    return $value;
}
function qn_create_demo() {
    if (!current_user_can('manage_options')) wp_die('Недостаточно прав.', '', ['response'=>403]);
    check_admin_referer('qn_create_demo');
    if (get_option('qn_demo_ready')) { wp_safe_redirect(admin_url('themes.php?page=qn-setup')); exit; }
    $topics = [
        'qn-city'=>'Город', 'qn-education'=>'Образование', 'qn-tech'=>'Технологии', 'qn-sport'=>'Спорт', 'qn-culture'=>'Культура'
    ];
    $cats = [];
    foreach ($topics as $slug=>$name) {
        $term = get_term_by('slug', $slug, 'category');
        if ($term) $cats[$slug] = (int)$term->term_id;
        else { $new = qn_check(wp_insert_term($name, 'category', ['slug'=>$slug])); $cats[$slug] = (int)$new['term_id']; }
    }
    $articles = [
        ['qn-city','city-walk','Город пешком: идеи для прогулки по Костанаю','Прогулка по знакомым улицам помогает замечать детали, на которые обычно не хватает времени. Для маршрута можно выбрать несколько общественных пространств и сделать остановку в парке.','Перед выходом стоит проверить погоду, подобрать удобную обувь и заранее определить время возвращения. Такой маршрут не требует особой подготовки и подходит для свободного дня.'],
        ['qn-education','study-plan','Как организовать подготовку к занятиям','Систематическая подготовка помогает распределять учебную нагрузку. Начать можно с простого списка задач на неделю и определения приоритетов.','Большие задания удобнее разбивать на небольшие этапы. После каждого этапа полезно проверить результат и записать вопросы, которые нужно разобрать на занятии.'],
        ['qn-tech','digital-security','Цифровая безопасность: простые правила','Для защиты учётных записей полезно использовать разные пароли и двухфакторную аутентификацию. Не стоит вводить данные на незнакомых страницах.','Регулярно обновляйте программы и создавайте резервные копии важных файлов. Перед открытием ссылки проверяйте адрес сайта и отправителя сообщения.'],
        ['qn-sport','daily-activity','Движение в повседневной жизни','Прогулка, разминка и активный отдых помогают добавить движение в обычный день. Начать можно с небольших регулярных занятий.','Выбирайте нагрузку с учётом своего самочувствия, не забывайте об отдыхе и постепенно увеличивайте активность.'],
        ['qn-culture','reading','Как выбрать книгу для свободного вечера','Чтение позволяет познакомиться с новыми идеями и отвлечься от повседневных дел. Можно начать с коротких рассказов или произведений любимого жанра.','Обсуждение прочитанного с друзьями помогает посмотреть на сюжет с другой стороны. Ведите небольшой список книг, которые хочется прочитать.'],
        ['qn-city','public-space','Почему важно бережно относиться к городским пространствам','Парки, улицы и дворы — общие пространства для жителей. Чистота и уважительное отношение к окружающим делают прогулки комфортнее.','Соблюдение простых правил поведения и забота об общей территории помогают сохранять городскую среду.'],
        ['qn-education','student-project','От идеи к студенческому проекту','Работу над учебным проектом удобно начинать с определения цели и составления списка требований. После этого можно подготовить небольшой прототип.','Проверка каждого этапа помогает своевременно находить ошибки. Итогом становится работающий проект с понятной инструкцией запуска.'],
        ['qn-tech','website-cms','Что такое CMS и зачем она нужна','CMS — система управления содержимым сайта. Она позволяет добавлять страницы, публиковать статьи и изменять меню без ручного редактирования каждой страницы.','WordPress разделяет содержимое и оформление: записи хранятся в базе данных, а тема определяет внешний вид сайта. Это удобно для учебных и редакционных проектов.'],
        ['qn-sport','team-sport','Командные игры и взаимопонимание','Командные игры учат распределять роли, обсуждать тактику и поддерживать участников. Важен не только результат, но и взаимодействие.','Перед тренировкой полезна разминка. Соблюдение правил игры и уважение к соперникам помогают сделать занятие безопасным и интересным.'],
        ['qn-culture','local-history','Знакомство с историей родного города','Историю города можно изучать через книги, архивные материалы и музейные экспозиции. Полезно сравнивать сведения из разных источников.','Записывайте интересные факты и проверяйте даты по надёжным публикациям. Так постепенно складывается представление о прошлом родного края.'],
    ];
    foreach ($articles as [$cat,$slug,$title,$p1,$p2]) {
        if (get_page_by_path('qn-'.$slug, OBJECT, 'post')) continue;
        qn_check(wp_insert_post(['post_type'=>'post','post_status'=>'publish','post_name'=>'qn-'.$slug,'post_title'=>$title,'post_content'=>'<!-- wp:paragraph --><p>'.esc_html($p1).'</p><!-- /wp:paragraph --><!-- wp:paragraph --><p>'.esc_html($p2).'</p><!-- /wp:paragraph -->','post_excerpt'=>$p1,'post_category'=>[$cats[$cat]],'comment_status'=>'closed'], true));
    }
    $pages = [];
    foreach (['qn-about'=>['О портале','Qostanay News — учебный новостной портал на CMS WordPress. Материалы созданы для демонстрации рубрик, публикаций, поиска и управления содержимым. Это не редакция реального СМИ и не источник оперативных новостей.'],'qn-contact'=>['Контакты','Учебный проект. Выполнили: Тамирлан и Айбек. Демонстрационный адрес: editor@qostanay-news.test. Отправка писем не настроена.']] as $slug=>[$title,$body]) {
        $existing = get_page_by_path($slug, OBJECT, 'page');
        $pages[$slug] = $existing ? $existing->ID : qn_check(wp_insert_post(['post_type'=>'page','post_status'=>'publish','post_name'=>$slug,'post_title'=>$title,'post_content'=>'<!-- wp:paragraph --><p>'.esc_html($body).'</p><!-- /wp:paragraph -->','comment_status'=>'closed'],true));
    }
    $menu = wp_get_nav_menu_object('Qostanay News — меню');
    $mid = $menu ? (int)$menu->term_id : qn_check(wp_create_nav_menu('Qostanay News — меню'));
    $items = wp_get_nav_menu_items($mid) ?: [];
    $seen = []; foreach ($items as $item) $seen[$item->type.'-'.$item->object.'-'.$item->object_id] = true;
    $has_home = false; foreach ($items as $item) if ($item->type==='custom' && $item->url===home_url('/')) $has_home=true;
    if (!$has_home) qn_check(wp_update_nav_menu_item($mid,0,['menu-item-title'=>'Главная','menu-item-url'=>home_url('/'),'menu-item-type'=>'custom','menu-item-status'=>'publish']));
    foreach ($cats as $id) if (!isset($seen['taxonomy-category-'.$id])) qn_check(wp_update_nav_menu_item($mid,0,['menu-item-object'=>'category','menu-item-object-id'=>$id,'menu-item-type'=>'taxonomy','menu-item-status'=>'publish']));
    foreach ($pages as $id) if (!isset($seen['post_type-page-'.$id])) qn_check(wp_update_nav_menu_item($mid,0,['menu-item-object'=>'page','menu-item-object-id'=>$id,'menu-item-type'=>'post_type','menu-item-status'=>'publish']));
    $locations = (array)get_theme_mod('nav_menu_locations', []); $locations['primary']=$mid; set_theme_mod('nav_menu_locations',$locations);
    update_option('blogname','Qostanay News'); update_option('blogdescription','Учебный новостной портал');
    update_option('show_on_front','posts'); update_option('page_on_front',0); update_option('page_for_posts',0);
    update_option('qn_demo_ready',1);
    wp_safe_redirect(admin_url('themes.php?page=qn-setup')); exit;
}
add_action('admin_post_qn_create_demo','qn_create_demo');
