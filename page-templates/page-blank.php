<?php
/**
 * Template Name: Blank Full-Bleed Canvas
 * @package Denim_Yard
 */
if (!defined('ABSPATH')) exit;
get_header();
while (have_posts()) : the_post();
    the_content();
endwhile;
get_footer();
