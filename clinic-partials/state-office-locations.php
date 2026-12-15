<?php
/**
 * Public office directory below the state practice cards.
 */

$office_groups = array();

foreach ($args['clinics'] as $clinic) {
    $clinic_view = global360_theme_clinic($clinic->ID);
    $addresses = array();

    foreach ($clinic_view['addresses'] ?? array() as $address) {
        if (! is_array($address)) {
            continue;
        }

        $full_address = trim((string) ($address['full_address'] ?? ''));
        $state = trim((string) ($address['state'] ?? ''));
        if ('' === $state && function_exists('global360_extract_state_from_address')) {
            $state = global360_extract_state_from_address($full_address);
        }
        if (0 !== strcasecmp($state, $args['state_code']) && 0 !== strcasecmp($state, $args['state_name'])) {
            continue;
        }

        $street = trim((string) ($address['street'] ?? ''));
        $street_line = $full_address;
        $city_line = '';
        if ('' !== $street) {
            $locality = trim(($address['state'] ?? '') . ' ' . ($address['zip'] ?? ''));
            $street_line = implode(', ', array_filter(array($street, $address['line2'] ?? '')));
            $city_line = implode(', ', array_filter(array($address['city'] ?? '', $locality)));
            $full_address = implode(', ', array_filter(array($street_line, $city_line)));
        }
        if ('' !== $full_address) {
            $addresses[$full_address] = array($street_line, $city_line);
        }
    }

    if ($addresses) {
        $office_groups[] = array(
            'name' => get_the_title($clinic->ID),
            'url' => get_permalink($clinic->ID),
            'addresses' => $addresses,
        );
    }
}

if (! $office_groups) {
    return;
}
?>
<section class="state-office-locations">
    <h2><?php printf(esc_html__('Office locations in %s', 'cpt360'), esc_html($args['state_name'])); ?></h2>
    <div class="state-office-locations__grid<?php echo count($office_groups) >= 4 ? ' state-office-locations__grid--list' : ''; ?>">
        <?php foreach ($office_groups as $group) : ?>
            <div class="state-office-locations__practice">
                <h3><a href="<?php echo esc_url($group['url']); ?>"><?php echo esc_html($group['name']); ?></a></h3>
                <ul>
                    <?php foreach ($group['addresses'] as $address => $lines) : ?>
                        <li>
                            <?php echo global_360_get_icon_svg('location-pin', 'state-office-locations__pin'); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                            <div>
                                <address>
                                    <?php echo esc_html($lines[0]); ?>
                                    <?php if ('' !== $lines[1]) : ?>
                                        <br><?php echo esc_html($lines[1]); ?>
                                    <?php endif; ?>
                                </address>
                                <a class="state-office-locations__directions"
                                    href="<?php echo esc_url('https://www.google.com/maps/dir/?api=1&destination=' . rawurlencode($address)); ?>"
                                    target="_blank" rel="noopener"
                                    aria-label="<?php echo esc_attr(sprintf(__('Get directions to %s (opens in a new tab)', 'cpt360'), $address)); ?>">
                                    <?php esc_html_e('Get Directions', 'cpt360'); ?> <span aria-hidden="true">↗</span>
                                </a>
                            </div>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endforeach; ?>
    </div>
</section>
