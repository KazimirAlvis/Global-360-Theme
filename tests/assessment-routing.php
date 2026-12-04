<?php
// Standalone test with WordPress hooks and data stubbed; loads actual resolver.
function add_action() {}
function add_filter() {}
function add_shortcode() {}
function shortcode_exists() { return false; }
function get_the_ID() { return 1; }
function get_post_meta( $id, $key, $single ) { return $GLOBALS['metadata'][$id][$key] ?? ''; }
function get_option( $name, $default = array() ) { return $GLOBALS['settings'] ?? $default; }

require dirname( __DIR__ ) . '/inc/meta-boxes/clinic-meta.php';

$GLOBALS['settings'] = array( 'assessment_id' => 'global-assessment' );
$GLOBALS['metadata'] = array(
	1 => array( '_cpt360_assessment_id' => 'clinic-a', '_360_organization_id_mode' => 'global' ),
	2 => array( '_cpt360_assessment_id' => 'clinic-b', '_360_organization_id_mode' => 'global' ),
	3 => array( '_cpt360_assessment_id' => 'clinic-c', '_360_organization_id_mode' => 'api' ),
	4 => array( '_cpt360_assessment_id' => 'legacy-clinic' ),
	5 => array(),
);
foreach ( array( 1 => 'global-assessment', 2 => 'global-assessment', 3 => 'clinic-c', 4 => 'legacy-clinic', 5 => 'global-assessment' ) as $id => $expected ) {
	if ( $expected !== cpt360_get_assessment_id( $id ) ) {
		throw new RuntimeException( 'Routing failed for post ' . $id );
	}
}
$GLOBALS['metadata'][1]['_360_organization_id_mode'] = 'api';
if ( 'clinic-a' !== cpt360_get_assessment_id() ) {
	throw new RuntimeException( 'Switch back to API mode failed.' );
}
$GLOBALS['metadata'][1]['_360_organization_id_mode'] = 'global';
$GLOBALS['settings'] = array();
if ( '' !== cpt360_get_assessment_id() ) {
	throw new RuntimeException( 'Global mode must not silently route to clinic when global ID is absent.' );
}
echo "Assessment routing tests passed.\n";
