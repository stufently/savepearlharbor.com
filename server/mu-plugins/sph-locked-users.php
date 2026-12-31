<?php
/**
 * Plugin Name: SPH locked users
 * Временная блокировка с 31.12.2026: хэши паролей были в украденном архиве.
 * Снять: убрать логин из списка и задать пользователю новый пароль.
 */
defined('ABSPATH') || exit;

function sph_user_locked($user) {
    return $user instanceof WP_User && in_array($user->user_login, ['Semen', 'Nijest', 'artur'], true);
}
add_filter('authenticate', function ($user) {
    return sph_user_locked($user) ? new WP_Error('sph_locked', 'Учётная запись временно заблокирована.') : $user;
}, 1000);
add_filter('allow_password_reset', function ($allow, $id) {
    return sph_user_locked(get_userdata($id)) ? false : $allow;
}, 1000, 2);
add_filter('wp_is_application_passwords_available_for_user', function ($ok, $user) {
    return sph_user_locked($user) ? false : $ok;
}, 1000, 2);
