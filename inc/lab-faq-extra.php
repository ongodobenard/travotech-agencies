<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }

function th_lab_more_faq( $slug ) {
    $hours = 'Monday to Friday 8am to 6pm and Saturday 8:30am to 1pm. We are closed on Sundays and holidays.';
    $all = array(
        'school-laboratory-equipment-kenya' => array(
            'Do you supply both junior and senior school laboratories?' => 'Yes. Tell us the level and subjects so we can quote suitable items.',
            'Can you help set up a new school laboratory?' => 'Send us your plan, subjects and class size, and we will advise on the equipment to start with.',
            'Can we get a quotation for our board or bursar?' => 'Yes. Request an itemised quotation by email or WhatsApp.',
            'Can a school order only a few items?' => 'Yes. Send the list, even if it is short, and we will confirm availability.',
            'When should a school order lab equipment?' => 'Order before the term begins and well ahead of examination practicals.',
            'What are your opening hours?' => $hours ),
        'hospital-laboratory-equipment-kenya' => array(
            'Can I get a quotation for a new clinic laboratory?' => 'Yes. Send us the tests you plan to offer and your expected daily samples.',
            'What is an autoclave used for?' => 'An autoclave uses pressurised steam to sterilise suitable instruments and laboratory items.',
            'What does an ESR analyzer measure?' => 'It measures the erythrocyte sedimentation rate, a general indicator that can suggest inflammation.',
            'Do your machines come with a warranty?' => 'Warranty terms depend on the product. Ask us to confirm them in writing before you order.',
            'Can I order through WhatsApp?' => 'Yes. Message +254 720 737 151 with the product name.',
            'What are your opening hours?' => $hours ),
        'school-laboratory-chemicals-reagents-kenya' => array(
            'Which reagent is used to test for starch?' => 'Iodine solution. A blue-black colour shows that starch is present.',
            'What is Benedict&#8217;s solution used for?' => 'It is used with heating to test for reducing sugars.',
            'Which test is used for proteins?' => 'The Biuret test. A purple colour shows that protein is present.',
            'What are indicators used for?' => 'Indicators change colour to show acidity or alkalinity, for example during titration.',
            'How should a school store laboratory chemicals?' => 'In a locked, ventilated store with labelled containers, following each safety data sheet.',
            'What are your opening hours?' => $hours ),
        'hospital-laboratory-chemicals-reagents-kenya' => array(
            'What is in a lipid profile test?' => 'It usually measures total cholesterol, HDL, LDL and triglycerides.',
            'What is blood grouping reagent used for?' => 'It is used to identify a blood sample&#8217;s ABO and Rh group.',
            'How should laboratory reagents be stored?' => 'Follow the temperature and handling instructions on the kit insert and label.',
            'Can laboratories order reagents regularly?' => 'Yes. Ask for a quotation based on your monthly test volumes.',
            'How do I check the expiry date before ordering?' => 'Ask us to confirm the expiry date and pack size when you order.',
            'What are your opening hours?' => $hours ),
        'theatre-icu-equipment-kenya' => array(
            'Can you set up a full operating theatre?' => 'Yes. Send us your theatre plan and we will quote the equipment and furniture needed.',
            'What is the difference between an ICU bed and a regular hospital bed?' => 'An ICU bed usually has electric positioning, side rails and features that support critically ill patients.',
            'Do you service theatre and ICU equipment after purchase?' => 'Ask us about servicing and spare parts for the specific equipment you order.',
            'Can a hospital get a quotation for a bulk order?' => 'Yes. Share your list and quantities for an itemised quotation.',
            'Can I order theatre equipment on WhatsApp?' => 'Yes. Message +254 720 737 151 with the product name.',
            'What are your opening hours?' => $hours ),
    );
    $out = array();
    foreach ( isset( $all[ $slug ] ) ? $all[ $slug ] : array() as $q => $a ) {
        $out[ html_entity_decode( $q, ENT_QUOTES, 'UTF-8' ) ] = html_entity_decode( $a, ENT_QUOTES, 'UTF-8' );
    }
    return $out;
}