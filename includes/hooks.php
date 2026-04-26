<?php

if (!defined('ABSPATH')) exit;

// Init hooks
add_action('init', 'educore_register_cpt');
add_action('init', 'educore_register_taxonomy');

// ACF
add_action('acf/init', 'educore_register_acf_fields');

# Checking ACF Installed or not
add_action('admin_init', 'educore_check_acf_dependency');

#save Product Price
add_action('acf/save_post', 'educore_auto_set_price', 20);

// add_action('wp_login', function ($user_login, $user) {

//     if (!is_object($user) || is_wp_error($user)) return;

//     $roles = (array) $user->roles;

//     error_log('LOGIN ROLE FINAL: ' . print_r($roles, true));

//     if (in_array('teacher', $roles)) {

//         wp_redirect(admin_url());
//         exit;
//     }

//     if (in_array('student', $roles)) {

//         wp_redirect(home_url('/student-dashboard'));
//         exit;
//     }
// }, 1, 2);

/********************************************************* */
// ১. Provide Admin Access to the teachers
add_filter('woocommerce_prevent_admin_access', function ($prevent_access) {
    if (current_user_can('teacher')) {
        return false;
    }
    return $prevent_access;
}, 20);

// ২. Show Admin bar for teachers
/*add_filter('show_admin_bar', function ($show) {
    if (current_user_can('teacher')) {
        return true;
    }
    return $show;
}, 20);*/

// ৩. After login direcly redirect to the Admin Dashboard
add_filter('woocommerce_login_redirect', function ($redirect, $user) {
    if (isset($user->roles) && is_array($user->roles)) {
        if (in_array('teacher', $user->roles)) {
            return admin_url();
        } elseif (in_array('student', $user->roles)) {
            return home_url('/student-dashboard');
        }
    }
    return $redirect;
}, 30, 2);

// ৪. ফোর্স রিডাইরেক্ট (যদি কেউ ম্যানুয়ালি /wp-admin লিখে ঢুকতে চায়)
add_action('admin_init', function () {
    if (defined('DOING_AJAX') && DOING_AJAX) return;

    if (current_user_can('teacher')) {
        //If teacher no issue
        return;
    }

    // স্টুডেন্ট বা কাস্টমার হলে তাদের বের করে দেওয়া হবে (অ্যাডমিন বাদে)
    if (! current_user_can('administrator')) {
        // এখানে আপনার কাস্টম রিডাইরেক্ট লজিক দিতে পারেন
    }
}, 1);

/********************************************************************************** */

remove_action('template_redirect', 'wp_safe_redirect');

add_action('wp_login', function ($user_login, $user) {
    error_log(print_r($user->roles, true));
}, 10, 2);


# Hide menus from Teacher
add_action('admin_menu', 'educore_teacher_menu_restriction');


#Hide Admin Bar from Teacher
add_action('after_setup_theme', function () {

    if (current_user_can('teacher')) {
        show_admin_bar(false);
    }
});