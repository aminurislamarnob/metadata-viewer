<?php

namespace WeLabs\MetadataViewer;

// don't call the file directly
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Helpers class
 *
 * @class Helpers The class that holds common functions
 */
class Helpers {
    /**
     * The constructor.
     */
    public function __construct() {
    }

    /**
     * Include template of metadata table
     *
     * @param object $post_meta
     * @return void
     */
    public static function get_metadata_table_view( $post_meta ) {
        require_once METADATA_VIEWER_TEMPLATE_DIR . '/metadata-viewer-table.php';
    }

    /**
     * Check if current admin screen is comment edit page.
     *
     * @return bool
     */
    public static function is_comment_edit_screen() {
        if ( ! function_exists( 'get_current_screen' ) ) {
            return false;
        }

        $current_screen = get_current_screen();
        return isset( $current_screen->id ) && 'comment' === $current_screen->id;
    }

    /**
     * Check if the current user may see protected metadata, i.e. keys that
     * WordPress hides from its own Custom Fields box (they start with "_").
     *
     * Administrators always may. Shop managers may on WooCommerce objects,
     * where they already manage the same data.
     *
     * @param string $meta_type      Object type: post, comment or term.
     * @param int    $object_id      Object ID.
     * @param bool   $is_woocommerce Whether the object belongs to WooCommerce.
     * @return bool
     */
    public static function can_view_protected_metadata( $meta_type, $object_id, $is_woocommerce = false ) {
        $can_view = current_user_can( 'manage_options' ) || ( $is_woocommerce && current_user_can( 'manage_woocommerce' ) ); // phpcs:ignore WordPress.WP.Capabilities.Unknown -- WooCommerce capability.

        /**
         * Filters whether the current user may see protected metadata.
         *
         * @param bool   $can_view  Whether protected keys are shown.
         * @param string $meta_type Object type: post, comment or term.
         * @param int    $object_id Object ID.
         */
        return (bool) apply_filters( 'metadata_viewer_can_view_protected_metadata', $can_view, $meta_type, $object_id );
    }

    /**
     * Leave out the metadata the current user may not see.
     *
     * @param array|mixed $metadata       Metadata grouped by key, as returned by get_metadata().
     * @param string      $meta_type      Object type: post, comment or term.
     * @param int         $object_id      Object ID.
     * @param bool        $is_woocommerce Whether the object belongs to WooCommerce.
     * @return array
     */
    public static function get_visible_metadata( $metadata, $meta_type, $object_id, $is_woocommerce = false ) {
        $metadata = is_array( $metadata ) ? $metadata : array();

        if ( ! self::can_view_protected_metadata( $meta_type, $object_id, $is_woocommerce ) ) {
            $metadata = array_filter(
                $metadata,
                function ( $key ) use ( $meta_type ) {
                    return ! is_protected_meta( (string) $key, $meta_type );
                },
                ARRAY_FILTER_USE_KEY
            );
        }

        /**
         * Filters the metadata shown to the current user.
         *
         * @param array  $metadata  Metadata grouped by key.
         * @param string $meta_type Object type: post, comment or term.
         * @param int    $object_id Object ID.
         */
        return (array) apply_filters( 'metadata_viewer_visible_metadata', $metadata, $meta_type, $object_id );
    }

    /**
     * Recursive function to unserialize metadata array
     *
     * @param array $meta_value
     * @return void
     */
    public static function unserialize_metadata_recursive( array $meta_value ) {
        foreach ( $meta_value as $key => $value ) {
            $meta_value[ $key ] = is_array( $value ) ? self::unserialize_metadata_recursive( $value ) : maybe_unserialize( $value );
        }
        return $meta_value;
    }
}
