<?php
/*
Plugin Name: IGI Latest Posts Plugin
Description: Menampilkan postingan terbaru menggunakan shortcode [latest_posts] dengan pengaturan jumlah post.
Version: 1.0
Author: Fathmarch Puspa Negara
*/

if (!defined('ABSPATH')) exit; 

require_once plugin_dir_path(__FILE__) . 'includes/class-latest-posts.php';

// Inisialisasi Plugin
function run_igi_latest_posts() {
    $plugin = new IGILatestPosts();
    $plugin->init();
}
run_igi_latest_posts();