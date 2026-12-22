<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }

function th_lab_pages() {
    $p = th_lab_pages_base();

    $p['orthopedic-homecare-products-kenya'] = array(
        'menu' => 'Orthopedic &amp; Homecare', 'img' => 'aboutbg.png', 'cats' => array( 'rehabilitation-homecare-and-orthopedic-products' ),
        'h1' => 'Orthopedic and Homecare Products in Nairobi, Kenya', 'kw' => 'orthopedic products in Kenya',
        'title' => 'Orthopedic Products in Kenya | Homecare & Rehab Supplies Nairobi',
        'desc' => 'Affordable orthopedic, rehabilitation and homecare products in Kenya: supports, braces and mobility aids from a Nairobi supplier.',
        'answer' => 'Travotech Agencies supplies orthopedic, rehabilitation and homecare products from Nairobi, with delivery across Kenya. Browse the products below or ask for a quote on WhatsApp.',
        'intro' => 'Find affordable orthopedic products in Kenya for recovery at home, physiotherapy clinics, hospitals and care homes. Tell us who the item is for and we will help you choose a suitable size and type.',
        'sections' => array(
            'Orthopedic supports and braces' => '<ul><li>Knee, ankle and wrist supports</li><li>Back and lumbar belts</li><li>Cervical collars</li><li>Arm slings and splints</li></ul>',
            'Mobility aids and homecare equipment' => '<ul><li>Wheelchairs and commode chairs</li><li>Crutches, walking sticks and walking frames</li><li>Home care beds and pressure relief mattresses</li><li>Physiotherapy and rehabilitation aids</li></ul>',
            'Best and affordable orthopedic supplier in Nairobi' => '<p>Looking for the best price or cheap orthopedic products in Nairobi? Compare size, material, weight limit and fit as well as cost. A trusted supplier confirms availability and price in writing before you pay. Ask your doctor or physiotherapist which support suits your condition.</p>',
            'Orthopedic product delivery across Kenya' => '<p>We serve Nairobi, Thika, Kiambu, Machakos, Nakuru, Eldoret, Kisumu, Mombasa, Meru and Nyeri. Delivery time and cost are confirmed with your order.</p>' ),
        'faq' => array(
            'Where can I buy orthopedic products in Nairobi?' => 'Order from Travotech Agencies online, by phone or on WhatsApp at +254 720 737 151.',
            'How much do orthopedic supports cost in Kenya?' => 'Price depends on the type, size and material. Listed products show their current price.',
            'Where can I get affordable wheelchairs in Kenya?' => 'Send us the user weight and intended use, and we will quote the options available.',
            'How do I choose the right knee brace size?' => 'Measure as the product instructions show, often around the knee or thigh, or ask a physiotherapist.',
            'Should I use crutches or a walking frame?' => 'It depends on balance, strength and how much weight you may bear. Follow your clinician\'s advice.',
            'Do you supply physiotherapy clinics in bulk?' => 'Yes. Send your list and quantities for an itemised quotation.',
            'Can I order homecare equipment for an elderly relative?' => 'Yes. Tell us about their mobility and the space at home so we can suggest suitable items.',
            'Do you deliver outside Nairobi?' => 'Yes, across Kenya.',
            'Can I return a support that does not fit?' => 'Check our Return and Refund Policy and confirm the size before ordering.',
            'Do you have home care beds?' => 'Ask us to confirm current models, features and availability.',
            'How should I look after an orthopedic support?' => 'Follow the label. Many are hand washed and air dried.',
            'What are your opening hours?' => 'Monday to Friday 8am to 6pm and Saturday 8:30am to 1pm. Closed Sundays and holidays.' ) );

    $more = array(
        'school-laboratory-equipment-kenya' => array( 'Best and affordable school lab equipment in Nairobi',
            '<p>Schools searching for top, affordable or cheap science lab equipment in Kenya should compare quality, quantity and delivery, not price alone. A trusted school lab supplier in Nairobi gives an itemised quote for microscopes, glassware and physics apparatus.</p>',
            array( 'Who is a trusted school lab equipment supplier in Kenya?' => 'Choose one that quotes in writing and confirms stock. Travotech Agencies does this from Nairobi.',
                   'Do you supply microscopes for schools?' => 'Yes. Tell us the class level and quantity for a quotation.' ) ),
        'hospital-laboratory-equipment-kenya' => array( 'Affordable medical laboratory equipment in Nairobi',
            '<p>Whether you want the best analyzer, a low cost centrifuge or an affordable autoclave in Kenya, match the machine to your sample load and check servicing. Clinics in Nairobi can ask us for a written quote before buying.</p>',
            array( 'Where can I find affordable lab machines in Kenya?' => 'Ask Travotech Agencies for options that fit your budget and tests.',
                   'What should I ask a medical equipment supplier?' => 'Ask about price, warranty, spare parts, training and delivery time.' ) ),
        'school-laboratory-chemicals-reagents-kenya' => array( 'Affordable school lab chemicals and reagents in Kenya',
            '<p>For cheap but properly labelled school chemicals in Nairobi, send one complete list early in the term. Compare pack sizes and grades, and buy from a trusted supplier that can provide safety information.</p>',
            array( 'What is the cheapest way to buy school reagents?' => 'Order a full term list at once and choose pack sizes that match your class numbers.',
                   'Do you supply KCSE practical chemicals?' => 'Send your school requirement list and we will confirm what is available.' ) ),
        'hospital-laboratory-chemicals-reagents-kenya' => array( 'Trusted laboratory reagent supplier in Nairobi',
            '<p>Laboratories looking for affordable reagents and chemistry kits in Kenya should compare cost per test, expiry date and analyzer compatibility. The best value kit is one that suits your method and is stored correctly.</p>',
            array( 'Where can I get affordable chemistry kits in Kenya?' => 'Request a quote from Travotech Agencies with your monthly test volumes.',
                   'Do you supply blood grouping reagents in Nairobi?' => 'Yes. Ask us to confirm pack size and expiry date.' ) ),
        'theatre-icu-equipment-kenya' => array( 'Best value theatre and ICU equipment in Kenya',
            '<p>Hospitals comparing top or affordable ICU beds, patient monitors and theatre lights in Nairobi should check servicing and spare parts alongside price. Cheap equipment without support can cost more later.</p>',
            array( 'Who supplies affordable ICU equipment in Nairobi?' => 'Travotech Agencies quotes ICU equipment to match your budget and needs.',
                   'Do you supply theatre lights in Kenya?' => 'Yes. Tell us whether you need a ceiling or mobile light.' ) ),
    );
    foreach ( $more as $slug => $m ) {
        if ( ! isset( $p[ $slug ] ) ) { continue; }
        $p[ $slug ]['sections'][ $m[0] ] = $m[1];
        $p[ $slug ]['faq'] += $m[2];
    }
    return $p;
}