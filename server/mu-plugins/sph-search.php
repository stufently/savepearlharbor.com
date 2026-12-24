<?php
/**
 * Plugin Name: SPH search by title
 * Description: Search looks in post titles only and sorts by date.
 *
 * Core search runs LIKE over 8.8 GB of post_content: from 2026-12-10 to
 * 2026-12-24 every /?s= request ended in 499/504 after up to 300 s, each one
 * holding a PHP worker. Titles alone take about 2 s.
 *
 * Both filters are needed: for two or more words the default relevance order
 * reads post_excerpt and post_content even when only titles are searched
 * (100+ s measured on 2026-12-24).
 *
 * Applies to every search on purpose (site, admin, REST, explicit
 * search_columns): content search cannot finish on this table anyway.
 *
 * Rollback: delete this file.
 */

defined('ABSPATH') || exit;

add_filter('post_search_columns', static function () {
    return ['post_title'];
});

add_filter('posts_search_orderby', '__return_empty_string');
