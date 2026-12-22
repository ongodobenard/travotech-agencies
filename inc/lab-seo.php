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
    /* lab-content-v2 */
    $rich = array(
        'school-laboratory-equipment-kenya' => array(
            'Where to buy school lab equipment in Nairobi' => 'You can buy school laboratory equipment in Nairobi from Travotech Agencies. We quote science lab apparatus for primary, junior secondary (JSS) and senior schools, including microscopes, beakers, test tubes, Bunsen burners and physics kits.',
            'School laboratory apparatus prices in Kenya' => 'Lab apparatus prices in Kenya depend on material, size and quantity. To get an affordable price list, send your school requirement list with quantities and ask for an itemised quotation.',
            'CBC and KCSE science practical equipment' => 'Preparing CBC lessons or KCSE Physics, Chemistry and Biology practicals? Share the official requirement list early so we can confirm which items are available before the term or exam dates.' ),
        'hospital-laboratory-equipment-kenya' => array(
            'Where to buy medical laboratory equipment in Nairobi' => 'Travotech Agencies is a medical laboratory equipment supplier in Nairobi serving clinics, hospitals and diagnostic labs. Ask for analyzers, centrifuges, microscopes, autoclaves and laboratory balances.',
            'Lab equipment prices in Kenya' => 'The price of laboratory machines in Kenya varies with brand, model and capacity. Compare the purchase price together with reagents, consumables, servicing and warranty.',
            'What does a new clinic laboratory need in Kenya?' => 'A new clinic lab usually starts with a microscope, centrifuge, sterilizer and test kits, then adds analyzers as patient numbers grow. Confirm licensing requirements with the relevant Kenyan regulators.' ),
        'school-laboratory-chemicals-reagents-kenya' => array(
            'Where to buy school laboratory chemicals in Nairobi' => 'Schools can order laboratory chemicals in Nairobi from Travotech Agencies, including acids, alkalis, salts, indicators and food test solutions, subject to availability.',
            'School chemicals and reagents price list in Kenya' => 'For a current school reagents price list, send the chemical names, grades, concentrations and quantities. Ordering the whole list together makes prices easier to compare.',
            'Which chemicals are used in KCSE Chemistry practicals?' => 'Common examples are hydrochloric acid, sodium hydroxide, indicators and various salts. Always follow the confidential requirement list issued to your school for each examination.' ),
        'hospital-laboratory-chemicals-reagents-kenya' => array(
            'Where to buy laboratory reagents in Nairobi' => 'Travotech Agencies supplies medical laboratory reagents and chemistry reagent kits in Nairobi for hospitals, clinics and diagnostic laboratories across Kenya.',
            'Chemistry reagent kit prices in Kenya' => 'Reagent kit prices depend on the test, pack size and brand. Ask for prices on LFT, UEC, lipid profile, blood grouping and serology products and compare the cost per test.',
            'How do laboratories choose a reagent supplier?' => 'Look for a supplier that confirms analyzer compatibility, expiry dates, storage conditions and delivery time before you order.' ),
        'theatre-icu-equipment-kenya' => array(
            'Where to buy theatre equipment in Nairobi' => 'Travotech Agencies is a theatre and ICU equipment supplier in Nairobi. Request operating tables, theatre lights, anaesthesia machines, suction machines and patient monitors.',
            'ICU bed and theatre equipment prices in Kenya' => 'ICU bed prices in Kenya depend on manual or electric operation and features. Send your list for a written quotation that shows each item separately.',
            'What equipment is needed to set up an ICU?' => 'A basic ICU bed space commonly has an ICU bed, patient monitor, ventilator, infusion and syringe pumps, suction and oxygen supply. Your clinical team should confirm the final list.' ),
        'orthopedic-homecare-products-kenya' => array(
            'Where to buy orthopedic products in Nairobi' => 'Travotech Agencies is an orthopedic and homecare supplies shop serving Nairobi and Kenya. Ask for knee braces, lumbar belts, cervical collars, arm slings, crutches and wheelchairs.',
            'Wheelchair, crutches and knee brace prices in Kenya' => 'Prices depend on size, material and weight capacity. For cheap or affordable options, tell us your budget and the user needs so we can quote suitable items.',
            'What homecare equipment helps after surgery?' => 'People recovering at home may need crutches or a walking frame, a commode chair or a home care bed. Follow the advice of your doctor or physiotherapist.' ),
    );
    foreach ( $rich as $slug => $list ) {
        if ( ! isset( $p[ $slug ] ) ) { continue; }
        foreach ( $list as $h => $text ) { $p[ $slug ]['sections'][ $h ] = '<p>' . $text . '</p>'; }
    }
    /* lab-layout-v1 : definition, benefits, uses */
    $boxes = array(
        'school-laboratory-equipment-kenya' => array( 'school laboratory equipment',
            array( 'School laboratory equipment is the apparatus and instruments learners use to carry out science experiments safely.', 'It covers glassware, microscopes, measuring tools, heating apparatus, physics kits and safety gear.' ),
            array( 'Learners understand science better when they observe and measure for themselves.', 'Enough well kept apparatus allows smaller practical groups and smoother lessons and examinations.' ),
            array( 'Primary, junior and senior schools setting up or restocking laboratories.', 'Colleges and training centres running Biology, Chemistry and Physics practicals.' ) ),
        'hospital-laboratory-equipment-kenya' => array( 'hospital laboratory equipment',
            array( 'Hospital laboratory equipment is the set of machines and instruments used to test patient samples.', 'It includes analyzers, centrifuges, microscopes, balances and sterilizers.' ),
            array( 'Suitable machines help a laboratory produce consistent results in less time.', 'On site testing can support quicker clinical decisions and fewer referred samples.' ),
            array( 'Hospitals, clinics and maternity facilities with their own laboratories.', 'Diagnostic, research and training laboratories across Kenya.' ) ),
        'school-laboratory-chemicals-reagents-kenya' => array( 'school laboratory chemicals and reagents',
            array( 'School laboratory chemicals are substances used in science lessons to show reactions and test samples.', 'A reagent is a chemical or solution used to detect, measure or produce a reaction.' ),
            array( 'Practicals connect theory to what learners can see, such as colour changes and titration end points.', 'Ordering correct grades and quantities reduces waste and last minute shortages.' ),
            array( 'Chemistry and Biology departments preparing lessons and practical tests.', 'Schools preparing for national examination practicals, ordering through a responsible adult.' ) ),
        'hospital-laboratory-chemicals-reagents-kenya' => array( 'laboratory reagents',
            array( 'Laboratory reagents are prepared chemicals that react with patient samples so that a result can be measured.', 'Reagent kits group the components needed for a test such as LFT, UEC or lipid profile.' ),
            array( 'Ready prepared kits save preparation time and support consistent testing.', 'Planned reordering helps avoid stock-outs and expired stock.' ),
            array( 'Hospital and clinic laboratories running routine chemistry tests.', 'Diagnostic laboratories doing blood grouping and serology.' ) ),
        'theatre-icu-equipment-kenya' => array( 'theatre and ICU equipment',
            array( 'Theatre equipment supports surgery, including lights, tables, anaesthesia machines and suction.', 'ICU equipment monitors and supports critically ill patients, including ventilators and pumps.' ),
            array( 'Good lighting, positioning and monitoring help teams work safely.', 'Reliable, serviced equipment reduces interruptions during patient care.' ),
            array( 'Hospitals, surgical centres and maternity theatres.', 'Intensive care and high dependency units.' ) ),
        'orthopedic-homecare-products-kenya' => array( 'orthopedic and homecare products',
            array( 'Orthopedic products support bones, joints and muscles, for example braces, belts and collars.', 'Homecare and rehabilitation products help with movement and daily living, such as walkers and commodes.' ),
            array( 'A well fitted support can improve comfort and stability during recovery.', 'Mobility aids can help a person move more safely and independently.' ),
            array( 'People recovering from injury or surgery, older adults and people with limited mobility.', 'Physiotherapy clinics, hospitals and care homes.' ) ),
    );
    foreach ( $boxes as $slug => $b ) {
        if ( ! isset( $p[ $slug ] ) ) { continue; }
        $two = function ( $x ) { return '<div class="lp-two"><div><p>' . $x[0] . '</p></div><div><p>' . $x[1] . '</p></div></div>'; };
        $special = array(
            array( 'What is meant by ' . $b[0] . '?', $two( $b[1] ) ),
            array( 'Benefits of ' . $b[0], $two( $b[2] ) ),
            array( 'Who needs ' . $b[0] . '?', $two( $b[3] ) ) );
        $mixed = array();
        foreach ( $p[ $slug ]['sections'] as $h => $html ) {
            if ( $special ) { $s = array_shift( $special ); $mixed[ $s[0] ] = $s[1]; }
            $mixed[ $h ] = $html;
        }
        foreach ( $special as $s ) { $mixed[ $s[0] ] = $s[1]; }
        $p[ $slug ]['sections'] = $mixed;
    }
    return $p;
}