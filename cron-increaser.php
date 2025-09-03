<?php
/**
 * Plugin Name:  Cron Increaser
 * Plugin URI:   https://pinbn.com
 * Description:  Increases simultaneous cron queue to 6
 * Author:       PIN Business Network
 * Author URI:   http://pinbn.com
 * Version:      1.0.0
 *
 * @package cron-increaser
 * @version 1.0.0
 */

function cron_increaser_increase_action_scheduler_concurrent_batches( $value ) {
        return 6;
}
add_filter( 'action_scheduler_queue_runner_concurrent_batches', 'cron_increaser_increase_action_scheduler_concurrent_batches' );