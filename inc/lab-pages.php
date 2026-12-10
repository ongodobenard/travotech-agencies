<?php
/* Travotech lab supply pages and header dropdown */
if ( ! defined( 'ABSPATH' ) ) { exit; }

function th_lab_pages() {
    /* menu, page heading, banner, meta description, browser title, intro, products, buying advice, why us, questions */
    return array(
    'school-laboratory-equipment-kenya' => array( 'School Lab Equipment', 'Affordable School Laboratory Equipment in Nairobi, Kenya', 'homebg.png',
        'Affordable school laboratory equipment in Nairobi and across Kenya for Physics, Chemistry and Biology. Request a school quote today.',
        'School Lab Equipment Suppliers in Nairobi, Kenya | Travotech',
        'Looking for affordable school laboratory equipment in Kenya? Travotech Agencies helps primary schools, junior schools, senior schools and colleges prepare their science rooms for practical lessons. Send one list for Physics, Chemistry and Biology and we will quote for the items we can supply.',
        array( 'Biology: microscopes, prepared slides, hand lenses and dissecting kits', 'Chemistry: beakers, conical flasks, test tubes, burettes, pipettes and measuring cylinders', 'Physics: metre rules, lenses, mirrors, ammeters, voltmeters and connecting wires', 'General: balances, Bunsen burners, tripod stands, wire gauze and test tube racks', 'Safety: goggles, gloves, lab coats and first aid boxes' ),
        'Count the learners in your largest practical class and decide how many will share each set of apparatus. Check what is broken or missing before the term starts. Order early ahead of examinations, when schools often need items at the same time. Ask whether glassware is borosilicate if it will be heated.',
        'You deal with one supplier for your list, get a written quote for your accounts office and can arrange delivery to your school.',
        array( 'Where can I buy cheap school lab equipment in Nairobi?' => 'Send Travotech Agencies your list and compare our quote. For a lower total, order as a school in one batch and tell us your budget.', 'Do you deliver to schools outside Nairobi?' => 'Yes. We deliver to Thika, Nakuru, Eldoret, Kisumu, Mombasa and other parts of Kenya.', 'Can you quote from a requirement list?' => 'Yes. Share it on WhatsApp or by email.' ) ),
    'hospital-laboratory-equipment-kenya' => array( 'Hospital Lab Equipment', 'Hospital Laboratory Equipment Suppliers in Nairobi, Kenya', 'shopbg.png',
        'Affordable hospital laboratory equipment in Nairobi, Kenya: ESR analyzers, autoclaves, balances and more for clinics and labs.',
        'Hospital Lab Equipment in Nairobi & Kenya | Travotech',
        'Travotech Agencies supplies hospital laboratory equipment in Nairobi and across Kenya to hospitals, clinics, medical centres and diagnostic laboratories. Whether you are opening a new lab or replacing one machine, we can help you match equipment to your tests, workload and budget.',
        array( 'ESR analyzers for haematology benches', 'Portable steam sterilizers and autoclaves', 'Electronic balances', 'Centrifuges and laboratory microscopes', 'Other diagnostic equipment on request' ),
        'Compare the full cost of owning a machine, including reagents, consumables and servicing, not only the purchase price. Confirm its power needs, bench space, sample capacity and warranty terms. Ask who will install it and train your staff before you pay.',
        'We give advice before you buy, publish prices for many items in our online shop and deliver to your facility.',
        array( 'How much does lab equipment cost in Kenya?' => 'It depends on the model and capacity. Check current prices in our shop or ask for a quote.', 'Do you supply affordable equipment for small clinics?' => 'Yes. Tell us your daily sample numbers so we can suggest a suitable size.', 'Do you deliver countrywide?' => 'Yes, including Thika, Nakuru, Kisumu, Eldoret and Mombasa.' ) ),
    'school-laboratory-chemicals-reagents-kenya' => array( 'School Lab Chemicals &amp; Reagents', 'School Lab Chemicals and Reagents in Nairobi, Kenya', 'homebg2.png',
        'Affordable school laboratory chemicals and reagents in Nairobi and across Kenya for Chemistry and Biology practicals. Request a quote.',
        'School Lab Chemicals & Reagents in Kenya | Travotech',
        'Plan your science practicals with school laboratory chemicals and reagents from Travotech Agencies in Nairobi. Schools across Kenya can send us their term or examination list and we will confirm availability, pack sizes and prices.',
        array( 'Dilute acids and alkalis for titration practicals', 'Indicators such as phenolphthalein and methyl orange', 'Food test reagents such as Benedict&rsquo;s, iodine and Biuret solutions', 'Common laboratory salts', 'Distilled water' ),
        'Orders should come from the school or a responsible adult. Buy only what you expect to use, check expiry dates and ask for a safety data sheet with each chemical. Keep chemicals labelled in a locked, ventilated store and use them under a trained teacher.',
        'Ordering from one list saves time, and a written quote helps you plan the science budget.',
        array( 'Can we get cheap lab reagents for our school?' => 'Ask us for a quote based on the quantities your classes need. Ordering the right pack size avoids waste.', 'When should we order for examinations?' => 'As soon as you have your list, so there is time to confirm stock and delivery.', 'Do you deliver outside Nairobi?' => 'Yes. Delivery arrangements for chemicals are confirmed with your quote.' ) ),
    'hospital-laboratory-chemicals-reagents-kenya' => array( 'Hospital Chemicals &amp; Reagents', 'Hospital Laboratory Reagents and Chemicals in Nairobi, Kenya', 'aboutbg.png',
        'Affordable hospital laboratory reagents, chemicals and chemistry kits in Nairobi and across Kenya for clinics and diagnostic labs.',
        'Hospital Lab Reagents & Chemistry Kits Kenya | Travotech',
        'Travotech Agencies supplies hospital laboratory reagents and chemistry kits in Nairobi and across Kenya. Clinics, hospitals and diagnostic laboratories can order single kits or request a quote for regular supplies.',
        array( 'Clinical chemistry kits such as GPT (ALT)', 'Haematology reagents', 'Stains for microscopy', 'Rapid test kits and other reagents on request' ),
        'Confirm that each kit is compatible with your analyzer and method. Check the number of tests per pack, storage temperature, expiry date and open-vial stability. Plan reorders early enough that testing is not interrupted.',
        'You can see prices for listed kits in our shop, order on WhatsApp and arrange delivery to your laboratory.',
        array( 'Where can I buy affordable lab reagents in Nairobi?' => 'Order from Travotech Agencies online or send us your list for a quote.', 'Will a kit work with my analyzer?' => 'Send us the analyzer model so we can check before you order.', 'Do you supply laboratories outside Nairobi?' => 'Yes. We confirm delivery and cold storage needs with each order.' ) ),
    );
}

/* Create or refresh the four pages once */
add_action( 'init', function () {
    if ( get_option( 'th_lab_pages_v2' ) ) { return; }
    foreach ( th_lab_pages() as $slug => $p ) {
        $body = '<p>' . $p[5] . '</p><h2>' . $p[0] . ' we can quote for</h2><ul><li>' . implode( '</li><li>', $p[6] ) . '</li></ul>';
        $body .= '<h2>Buying advice</h2><p>' . $p[7] . '</p><h2>Why order from Travotech Agencies</h2><p>' . $p[8] . '</p><h2>Frequently asked questions</h2>';
        foreach ( $p[9] as $q => $a ) { $body .= '<h3>' . $q . '</h3><p>' . $a . '</p>'; }
        $body .= '<h2>Request a quote</h2><p>Call <a href="tel:+254720737151">+254 720 737 151</a>, <a href="https://wa.me/254720737151">chat on WhatsApp</a>, email <a href="mailto:sales@travotechagencies.co.ke">sales@travotechagencies.co.ke</a> or <a href="' . esc_url( home_url( '/shop/' ) ) . '">visit our shop</a>.</p>';
        $data = array( 'post_type' => 'page', 'post_status' => 'publish', 'post_name' => $slug, 'post_title' => $p[1], 'post_content' => $body );
        $old  = get_page_by_path( $slug );
        if ( $old ) { $data['ID'] = $old->ID; wp_update_post( $data ); } else { wp_insert_post( $data ); }
    }
    update_option( 'th_lab_pages_v2', 1 );
} );

add_filter( 'pre_get_document_title', function ( $title ) {
    foreach ( th_lab_pages() as $slug => $p ) {
        if ( is_page( $slug ) ) { return $p[4]; }
    }
    return $title;
}, 99 );

function th_lab_url( $slug ) {
    $page = get_page_by_path( $slug );
    return $page ? get_permalink( $page ) : home_url( '/' . $slug . '/' );
}

function th_lab_menu( $where ) {
    $links = '';
    foreach ( th_lab_pages() as $slug => $p ) {
        $a = '<a href="' . esc_url( th_lab_url( $slug ) ) . '">' . $p[0] . '</a>';
        $links .= ( 'desktop' === $where ) ? '<li>' . $a . '</li>' : $a;
    }
    if ( 'desktop' === $where ) {
        echo '<li class="th-labs"><a href="#" onclick="return false;">Lab Supplies <i class="fa-solid fa-chevron-down" aria-hidden="true"></i></a><ul>' . $links . '</ul></li>';
    } else {
        echo '<details><summary>Lab Supplies</summary>' . $links . '</details>';
    }
}

add_action( 'wp_head', function () {
    echo '<style>
.th-labs{position:relative}
.th-labs ul{position:absolute;top:100%;left:0;min-width:270px;margin:0;padding:6px;list-style:none;background:#fff;border-top:3px solid #e53935;box-shadow:0 14px 36px rgba(0,0,0,.22);z-index:600;visibility:hidden;opacity:0;transition:.2s}
.th-labs:hover ul,.th-labs:focus-within ul{visibility:visible;opacity:1}
.th-labs ul a{display:block;padding:10px 12px;color:#093c3c;text-decoration:none;font-weight:600}
.th-labs ul a:hover{background:#e4fafa}
.th-lab-banner{background-size:cover;background-position:center;padding:80px 20px;text-align:center}
.th-lab-banner h1{color:#fff;margin:0;font-size:clamp(1.7rem,4vw,2.8rem)}
.th-lab-body{max-width:860px;margin:0 auto;padding:36px 20px;line-height:1.7}
</style>';
    foreach ( th_lab_pages() as $slug => $p ) {
        if ( is_page( $slug ) ) { echo '<meta name="description" content="' . esc_attr( $p[3] ) . '">'; }
    }
} );

add_filter( 'template_include', function ( $template ) {
    foreach ( array_keys( th_lab_pages() ) as $slug ) {
        if ( is_page( $slug ) ) { return get_template_directory() . '/inc/lab-template.php'; }
    }
    return $template;
} );