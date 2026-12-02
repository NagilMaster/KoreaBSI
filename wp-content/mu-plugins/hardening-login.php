<?php
/**
 * Plugin Name: Nagil WP Login & Enumeration Hardening
 * Description: 비로그인 사용자 계정 목록 조회 차단 및 관리자 계정 비밀번호 초기화 이메일 폭탄 방지
 */

if (!defined('ABSPATH')) {
    exit;
}

// 1. 관리자(Administrator) 계정은 웹 폼을 통한 비밀번호 초기화(이메일 발송) 원천 차단
add_filter('allow_password_reset', function ($allow, $user_id) {
    if (user_can($user_id, 'manage_options')) {
        return false;
    }
    return $allow;
}, 10, 2);

// 2. 비로그인 상태에서 /wp-json/wp/v2/users 로 아이디 긁어가는 것 차단 (로그인한 관리자 에디터는 정상 작동)
add_filter('rest_endpoints', function ($endpoints) {
    if (!is_user_logged_in()) {
        unset($endpoints['/wp/v2/users']);
        unset($endpoints['/wp/v2/users/(?P<id>[\d]+)']);
    }
    return $endpoints;
});

// 3. 기본 사이트맵(/wp-sitemap-users-1.xml)에서 계정 아이디 노출 제거
add_filter('wp_sitemaps_add_provider', function ($provider, $name) {
    return ($name === 'users') ? false : $provider;
}, 10, 2);
