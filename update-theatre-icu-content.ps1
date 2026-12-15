# Run from the theme folder (trovatech-agencies)
# Usage:  powershell -ExecutionPolicy Bypass -File .\update-theatre-icu-content.ps1
# Adds the Theatre & ICU page, or REPLACES it with richer content if it was added already.
$ErrorActionPreference = 'Stop'
$inc    = Join-Path (Get-Location).Path 'inc'
$pages  = Join-Path $inc 'lab-pages.php'
$faqext = Join-Path $inc 'lab-faq-extra.php'

if (!(Test-Path $pages) -or !(Test-Path $faqext)) {
    Write-Host 'Stop: inc\lab-pages.php or inc\lab-faq-extra.php not found. Run this from the theme folder.'
    return
}

$pagesRaw = [IO.File]::ReadAllText($pages)
$faqRaw   = [IO.File]::ReadAllText($faqext)

$stamp = Get-Date -Format 'yyyyMMdd-HHmmss'
Copy-Item $pages  "$pages.$stamp.bak"
Copy-Item $faqext "$faqext.$stamp.bak"
$utf8 = New-Object System.Text.UTF8Encoding($false)

$nl1 = if ($pagesRaw.Contains("`r`n")) { "`r`n" } else { "`n" }
$nl2 = if ($faqRaw.Contains("`r`n"))   { "`r`n" } else { "`n" }

# ---------- The page entry ----------
$entry = @'
    'theatre-icu-equipment-kenya' => array(
        'menu' => 'Theatre &amp; ICU Equipment', 'img' => 'shopbg.png', 'cats' => array( 'theatre-icu-equipment' ),
        'h1' => 'Theatre and ICU Equipment Suppliers in Nairobi, Kenya', 'kw' => 'theatre and ICU equipment in Kenya',
        'title' => 'Theatre & ICU Equipment in Kenya | Operating Theatre Supplies Nairobi',
        'desc' => 'Theatre and ICU equipment in Kenya: operating theatre lights, tables, ICU beds, monitors and ventilators. Affordable Nairobi supplier.',
        'answer' => 'Travotech Agencies supplies operating theatre and ICU equipment from Nairobi to hospitals and surgical centres across Kenya. Browse the products below or ask for a quote.',
        'intro' => 'Order theatre and ICU equipment in Kenya for hospitals, surgical centres and clinics, as single items, full theatre set-ups or bulk supplies.',
        'sections' => array(
            'Operating theatre equipment in Kenya' => '<ul><li>Operating theatre lights (ceiling and mobile LED)</li><li>Operating tables: manual, hydraulic and electric</li><li>Anaesthesia machines and vaporizers</li><li>Surgical suction machines</li><li>Electrosurgical units (diathermy)</li><li>Instrument trolleys, Mayo tables and kick buckets</li><li>Autoclaves and sterilizers for theatre and CSSD</li></ul>',
            'ICU equipment and critical care devices' => '<ul><li>ICU beds and electric hospital beds</li><li>Multiparameter patient monitors</li><li>ICU and transport ventilators</li><li>Syringe pumps and infusion pumps</li><li>Oxygen concentrators and flowmeters</li><li>Defibrillators and ECG machines</li><li>Pulse oximeters and suction units</li></ul>',
            'Choosing theatre and ICU equipment in Kenya' => '<p>Start with the procedures you perform and the number of patients you expect. Confirm power requirements and backup power, then check servicing, spare parts availability and warranty terms before you buy. Ask whether installation and staff training are included, especially for ventilators, anaesthesia machines and patient monitors.</p>',
            'Equipment for every type of health facility' => '<ul><li>New hospitals and theatre wings</li><li>Day surgery and surgical centres</li><li>Maternity units and C-section theatres</li><li>High dependency and ICU units</li><li>Private clinics and nursing homes</li><li>NGO and county health projects</li></ul>',
            'Installation, training and servicing' => '<p>Ask us about installation, user training and servicing for the equipment you order. Planning for spare parts and routine maintenance early keeps your theatre and ICU running without long breaks in service.</p>',
            'Why buy theatre and ICU equipment from Travotech Agencies' => '<ul><li>Nairobi supplier with delivery across Kenya</li><li>Equipment matched to your procedures and budget</li><li>Itemised quotations for single items and bulk orders</li><li>Support by phone and WhatsApp on +254 720 737 151</li></ul>',
            'Theatre and ICU equipment delivery across Kenya' => '<p>We serve hospitals and surgical centres in Nairobi, Thika, Kiambu, Machakos, Nakuru, Eldoret, Kisumu, Mombasa, Meru, Nyeri and other towns. Installation and delivery are confirmed with your quote.</p>' ),
        'faq' => array(
            'Where can I buy theatre equipment in Nairobi?' => 'Order from Travotech Agencies online, by phone or on WhatsApp.',
            'How much does an ICU bed cost in Kenya?' => 'Prices vary by features such as electric positioning. Listed products show their current price on this page.',
            'What equipment does a new operating theatre need?' => 'This depends on the procedures performed. A theatre light, table, anaesthesia machine and monitor are common starting points.',
            'Do you supply ICU ventilators?' => 'Yes. Send us your requirements so we can confirm the right model.',
            'Do you deliver outside Nairobi?' => 'Yes, across Kenya.' ) ),
'@
$entry = (($entry -replace "`r`n", "`n").TrimEnd("`r","`n")) -replace "`n", $nl1

# ---------- 1. Add or replace the entry in lab-pages.php ----------
if ($pagesRaw -match 'theatre-icu-equipment-kenya') {
    $pattern = "(?s)    'theatre-icu-equipment-kenya' => array\(.*?'Do you deliver outside Nairobi\?' => 'Yes, across Kenya\.' \) \),"
    if (-not [regex]::IsMatch($pagesRaw, $pattern)) {
        Write-Host 'Stop: found the theatre page but could not match its block. Nothing changed.'
        return
    }
    $p = [regex]::Replace($pagesRaw, $pattern, { param($m) $entry }, 'Singleline')
    Write-Host 'Replaced the existing Theatre & ICU page with the richer content.'
} else {
    $anchor1 = "            'Will a kit work with my analyzer?' => 'Send us the analyzer model so we can check before you order.' ) )," + $nl1 + "    );" + $nl1 + "}"
    if (-not $pagesRaw.Contains($anchor1)) {
        Write-Host 'Stop: lab-pages.php differs from expected. Nothing changed.'
        return
    }
    $kitLine = "            'Will a kit work with my analyzer?' => 'Send us the analyzer model so we can check before you order.' ) ),"
    $p = $pagesRaw.Replace($anchor1, $kitLine + $nl1 + $entry + $nl1 + "    );" + $nl1 + "}")
    Write-Host 'Added the Theatre & ICU page.'
}
[IO.File]::WriteAllText($pages, $p, $utf8)

# ---------- 2. FAQ extras (only if not there yet) ----------
if ($faqRaw -match 'theatre-icu-equipment-kenya') {
    Write-Host 'FAQ extras already present.'
} else {
    $anchor2 = "            'What are your opening hours?' => `$hours )," + $nl2 + "    );" + $nl2 + "    `$out = array();"
    $newFaq = @'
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
'@
    if (-not $faqRaw.Contains($anchor2)) {
        Write-Host 'Stop: lab-faq-extra.php differs from expected. The page was updated, but extra FAQs were not added.'
    } else {
        $newFaq = (($newFaq -replace "`r`n", "`n").TrimEnd("`r","`n")) -replace "`n", $nl2
        [IO.File]::WriteAllText($faqext, $faqRaw.Replace($anchor2, $newFaq), $utf8)
        Write-Host 'Added FAQ extras.'
    }
}

Write-Host 'Done. Refresh your local site with Ctrl+F5.'
