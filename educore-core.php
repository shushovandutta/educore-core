<?php

/**
 * Plugin Name: EduCore LMS Core
 */

if (!defined('ABSPATH')) exit;

// Includes
require_once plugin_dir_path(__FILE__) . 'includes/acf-fields.php';
require_once plugin_dir_path(__FILE__) . 'includes/hooks.php';
require_once plugin_dir_path(__FILE__) . 'includes/roles.php';
require_once plugin_dir_path(__FILE__) . 'includes/cpt.php';
require_once plugin_dir_path(__FILE__) . 'includes/taxonomy.php';

#Registering Roles Option
register_activation_hook(__FILE__, 'educore_add_roles');


#Request to download ACF Plugin
function educore_check_acf_dependency()
{

    if (!is_admin()) return;

    if (!function_exists('acf_add_local_field_group')) {

        deactivate_plugins(plugin_basename(__FILE__));

        add_action('admin_notices', function () {
            echo '<div class="notice notice-error">
                    <p><strong>EduCore LMS:</strong> Advanced Custom Fields plugin is required. Please install and activate it.</p>
                  </div>';
        });
    }
}

# Save Automatic Product Price
function educore_auto_set_price($post_id)
{
    if (get_post_type($post_id) !== 'product') return;

    $courses = get_field('courses', $post_id);

    if (!$courses) return;

    // duplicate remove
    $courses = array_unique($courses);

    $total = 0;

    foreach ($courses as $course_id) {
        $total += (float) get_field('price', $course_id);
    }

    // 🔥 DISCOUNT PART
    $discount_type = get_field('discount_type', $post_id);
    $discount_value = (float) get_field('discount_value', $post_id);

    $final_price = $total;

    if ($discount_type === 'percentage' && $discount_value > 0) {

        $discount_amount = ($total * $discount_value) / 100;
        $final_price = $total - $discount_amount;
    } elseif ($discount_type === 'fixed' && $discount_value > 0) {

        $final_price = $total - $discount_value;
    }

    // negative prevent
    if ($final_price < 0) {
        $final_price = 0;
    }

    // WooCommerce save
    $product = wc_get_product($post_id);

    if ($product) {

        // original price
        $product->set_regular_price($total);

        // discounted price
        if ($final_price < $total) {
            $product->set_sale_price($final_price);
            $product->set_price($final_price);
        } else {
            $product->set_price($total);
        }

        $product->save();
    }
}

# Hide menus from Teacher

function educore_teacher_menu_restriction()
{

    if (!current_user_can('teacher')) return;

    // remove unwanted menus
    //remove_menu_page('index.php');                  // Dashboard (optional)
    remove_menu_page('edit.php');                   // Posts
    remove_menu_page('upload.php');                 // Media
    remove_menu_page('edit-comments.php');          // Comments
    remove_menu_page('themes.php');                 // Appearance
    remove_menu_page('plugins.php');                // Plugins
    remove_menu_page('users.php');                 // Users
    remove_menu_page('tools.php');                 // Tools
    remove_menu_page('options-general.php');        // Settings

    // keep only LMS menus
    // custom post types will remain if you want
}

//Permissions for the Teacher
add_action('init', function () {

    $role = get_role('teacher');

    if (!$role) return;

    // Course permissions

    //Remove Create option

    $role->remove_cap('create_courses');
    $role->add_cap('do_not_allow'); // অতিরিক্ত নিরাপত্তার জন্য

    // --- ২. Remove delete option ---
    $role->remove_cap('delete_course');
    $role->remove_cap('delete_courses');
    $role->remove_cap('delete_published_courses');
    $role->remove_cap('delete_others_courses');

    $role->add_cap('edit_course');
    $role->add_cap('read_course');
    $role->add_cap('edit_courses');
    $role->add_cap('edit_others_courses');
    //$role->add_cap('publish_courses');

    $role->add_cap('edit_published_courses');

    $role->add_cap('read');

    // Lesson permissions

    //Remove delete options
    $role->remove_cap('delete_lesson');
    $role->remove_cap('delete_lessons');
    $role->remove_cap('delete_published_lessons');
    $role->remove_cap('delete_others_lessons');

    $role->add_cap('publish_lessons');
    $role->add_cap('edit_lessons');
    $role->add_cap('edit_lesson');
    $role->add_cap('edit_published_courses');
    $role->add_cap('read_lesson');
}, 11);