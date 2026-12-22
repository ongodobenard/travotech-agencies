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
    /* lab-layout-v1 : five two-box sections (v2) */
    $boxes = array(
    'school-laboratory-equipment-kenya' => array( 'school laboratory equipment', array(
        array( 'School laboratory equipment is the apparatus learners and teachers use to carry out science experiments. It helps a class observe, measure and record results instead of only reading about them in a textbook.', 'It includes laboratory glassware, microscopes, balances, Bunsen burners, tripod stands, physics apparatus and safety gear. A good science lab equipment list is based on the subjects taught and the number of learners.' ),
        array( 'Well equipped school laboratories make Biology, Chemistry and Physics lessons practical and easier to remember. Learners build confidence in handling apparatus long before practical examinations.', 'Buying enough apparatus reduces waiting and crowding at benches. Durable equipment that is stored well also lasts for several school terms, which makes an affordable purchase better value.' ),
        array( 'Primary and junior secondary schools introducing integrated science need simple, sturdy apparatus. Senior schools need a wider range for separate Biology, Chemistry and Physics practicals.', 'New schools, schools adding a second laboratory, colleges and training centres in Nairobi and other counties also order science equipment when class numbers grow.' ),
        array( 'Start with the syllabus and the practicals your teachers plan to run. Count learners per group, note what is broken or missing, then separate urgent items from those that can wait.', 'Compare quotations line by line. Check material, capacity and measuring range. Cheap apparatus is only a saving when it is accurate and strong enough for classroom use.' ),
        array( 'Schools can request school lab equipment prices in Nairobi by WhatsApp, phone or email. Send one list with quantities so that you receive one clear and itemised quotation.', 'We deliver to schools in Thika, Kiambu, Nakuru, Eldoret, Kisumu, Mombasa, Meru, Nyeri and other parts of Kenya. Delivery cost and timing are confirmed before you pay.' ) ) ),
    'hospital-laboratory-equipment-kenya' => array( 'hospital laboratory equipment', array(
        array( 'Hospital laboratory equipment is the machinery and instruments used to examine blood, urine and other patient samples. The results help clinicians diagnose conditions and follow up treatment.', 'Common medical lab equipment includes analyzers, centrifuges, microscopes, autoclaves, incubators and electronic balances. The right mix depends on the tests a facility offers.' ),
        array( 'Suitable laboratory machines can shorten the time between sample collection and results. Testing on site also means fewer samples sent away and fewer return visits for patients.', 'Properly maintained equipment supports consistent results and safer working. Planning servicing early helps a busy laboratory in Kenya avoid long interruptions.' ),
        array( 'Hospitals, private clinics, nursing homes and maternity facilities need dependable equipment for routine daily testing. The capacity should match the number of patients served.', 'Diagnostic laboratories, medical training colleges and county health projects also buy laboratory equipment when opening new units or replacing old machines.' ),
        array( 'List your tests, expected daily samples and available bench space. Confirm the power supply, then ask which reagents and consumables each analyzer needs.', 'Compare total cost, not only the purchase price. An affordable machine with available reagents, spare parts and training is often better value than the cheapest option.' ),
        array( 'Request medical laboratory equipment prices in Nairobi with a list of models or tests. A written quotation makes approval easier for owners and procurement teams.', 'We deliver to clinics and hospitals in Thika, Machakos, Nakuru, Eldoret, Kisumu, Mombasa, Meru, Nyeri and other towns across Kenya.' ) ) ),
    'school-laboratory-chemicals-reagents-kenya' => array( 'school laboratory chemicals and reagents', array(
        array( 'School laboratory chemicals are substances used in science lessons to show reactions and test samples. They include acids, alkalis, salts and indicators in suitable grades and concentrations.', 'A reagent is a chemical or prepared solution used to detect, measure or cause a reaction. Iodine, Benedict and Biuret solutions are familiar examples used in food tests.' ),
        array( 'Chemistry practicals let learners see colour changes, gas production and titration end points for themselves. This links theory in class to evidence on the bench.', 'Ordering the right quantities cuts waste and prevents shortages during practical lessons. A single planned order is also easier to budget for than many small purchases.' ),
        array( 'Chemistry and Biology departments in junior and senior schools use reagents through the term. Stock should match the practical timetable and class sizes.', 'Schools preparing for national examinations need their items early. Orders should be placed by the school or a responsible adult and handled by trained staff.' ),
        array( 'State the chemical name, grade, concentration and quantity for each item. Check what is still in the store before ordering to avoid duplicates and expired stock.', 'Ask for safety data sheets and clear labels. Affordable school chemicals should still be well packed, correctly named and suitable for the experiment.' ),
        array( 'Ask for a school reagents price list in Nairobi by sending your requirement list. We confirm availability, pack sizes and prices item by item.', 'For schools in Kiambu, Nakuru, Eldoret, Kisumu, Mombasa, Meru, Nyeri and other areas, transport arrangements are confirmed with the quotation.' ) ) ),
    'hospital-laboratory-chemicals-reagents-kenya' => array( 'laboratory reagents', array(
        array( 'Laboratory reagents are prepared chemicals that react with patient samples so that a substance can be detected or measured. They are essential for clinical chemistry and many other tests.', 'Reagent kits group the components needed for a particular test, such as liver function, kidney function or lipid profile. Each kit comes with instructions for use.' ),
        array( 'Ready prepared reagent kits reduce preparation time and support consistent testing. Staff can follow one documented method for each test.', 'Regular reordering helps avoid stock-outs and delayed results. Buying quantities that match your workload also reduces the number of expired kits.' ),
        array( 'Hospital and clinic laboratories use chemistry reagents every day. Their orders depend on test volumes and the analyzers they run.', 'Diagnostic laboratories and training institutions also order blood grouping and serology products for routine work and teaching.' ),
        array( 'Check analyzer compatibility, method, tests per pack, storage temperature, expiry date and open-vial stability before ordering.', 'Compare cost per test rather than pack price alone. An affordable reagent kit must still suit your system and be stored as the label directs.' ),
        array( 'Request chemistry reagent prices in Nairobi with your test list and monthly volumes. Mention the analyzer model so that compatibility can be checked.', 'We supply laboratories in Thika, Nakuru, Eldoret, Kisumu, Mombasa and other towns. Cold storage needs are confirmed before dispatch.' ) ) ),
    'theatre-icu-equipment-kenya' => array( 'theatre and ICU equipment', array(
        array( 'Theatre equipment is used to carry out surgery safely. It includes operating lights, theatre tables, anaesthesia machines, suction machines, diathermy units and instrument trolleys.', 'ICU equipment monitors and supports critically ill patients. It includes ICU beds, patient monitors, ventilators, infusion pumps, syringe pumps and oxygen equipment.' ),
        array( 'Good lighting and positioning help surgical teams see and work comfortably. Continuous monitoring helps staff notice changes in a patient early.', 'Reliable equipment with planned servicing reduces breakdowns and postponed procedures. This protects both patient care and the hospital budget.' ),
        array( 'Hospitals, day surgery centres and maternity theatres need equipment matched to the procedures they perform each week.', 'Intensive care and high dependency units in private, mission and county facilities need dependable monitoring and life support devices.' ),
        array( 'Agree on the list with surgeons, anaesthetists and nurses. Confirm power and backup, medical gas connections, space, warranty and spare parts.', 'Ask what installation and user training are included. An affordable ICU bed or theatre light should also be easy to clean, service and operate.' ),
        array( 'Request theatre and ICU equipment prices in Nairobi for single items or a complete set-up. Each item is shown separately on the quotation.', 'We serve facilities in Thika, Kiambu, Machakos, Nakuru, Eldoret, Kisumu, Mombasa, Meru, Nyeri and other towns in Kenya.' ) ) ),
    'orthopedic-homecare-products-kenya' => array( 'orthopedic and homecare products', array(
        array( 'Orthopedic products support bones, joints and muscles. Examples include knee braces, ankle supports, lumbar belts, cervical collars, arm slings and splints.', 'Homecare and rehabilitation products help people move and manage daily activities. They include wheelchairs, crutches, walking frames, commode chairs and home care beds.' ),
        array( 'A support that fits well can add comfort and stability during recovery. It should be worn as advised by a doctor or physiotherapist.', 'Mobility aids can help a person move more safely and take part in daily life. Homecare equipment can also make the work of family caregivers easier.' ),
        array( 'People recovering from injury or surgery often need supports or walking aids for a period. Older adults may need longer term help with balance and movement.', 'Physiotherapy clinics, hospitals, care homes and families caring for a relative at home also buy rehabilitation products in Nairobi.' ),
        array( 'Take the measurements the product asks for and note the user weight, height and purpose. Check the doorway and room space before choosing large equipment.', 'Compare material, adjustability and comfort as well as price. Cheap crutches or braces are not good value if the size or weight rating is wrong.' ),
        array( 'Ask for wheelchair, crutches and knee brace prices in Nairobi by WhatsApp or phone. Tell us the condition or need as advised by your clinician.', 'We deliver orthopedic products to Thika, Kiambu, Machakos, Nakuru, Eldoret, Kisumu, Mombasa, Meru, Nyeri and other parts of Kenya.' ) ) ),
    );
    foreach ( $boxes as $slug => $b ) {
        if ( ! isset( $p[ $slug ] ) ) { continue; }
        $heads = array( 'What is meant by ' . $b[0] . '?', 'Benefits of ' . $b[0], 'Who needs ' . $b[0] . '?', 'How to choose ' . $b[0], 'Buying ' . $b[0] . ' in Nairobi and Kenya' );
        $special = array();
        foreach ( $b[1] as $i => $x ) { $special[] = array( $heads[ $i ], '<div class="lp-two"><div><p>' . $x[0] . '</p></div><div><p>' . $x[1] . '</p></div></div>' ); }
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