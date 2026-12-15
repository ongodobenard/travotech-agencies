# Run from the theme folder (trovatech-agencies), after fix-lab-faq.ps1
# Usage:  powershell -ExecutionPolicy Bypass -File .\add-theatre-icu.ps1
$ErrorActionPreference = 'Stop'
$inc    = Join-Path (Get-Location).Path 'inc'
$pages  = Join-Path $inc 'lab-pages.php'
$faqext = Join-Path $inc 'lab-faq-extra.php'

if (!(Test-Path $pages) -or !(Test-Path $faqext)) {
    Write-Host 'Stop: inc\lab-pages.php or inc\lab-faq-extra.php not found. Run add-lab-pages.ps1, upgrade-lab-pages.ps1 and fix-lab-faq.ps1 first, from the theme folder.'
    return
}

$pagesRaw = [IO.File]::ReadAllText($pages)
$faqRaw   = [IO.File]::ReadAllText($faqext)

if ($pagesRaw -match 'theatre-icu-equipment-kenya') { Write-Host 'Already added.'; return }

$stamp = Get-Date -Format 'yyyyMMdd-HHmmss'
Copy-Item $pages  "$pages.$stamp.bak"
Copy-Item $faqext "$faqext.$stamp.bak"
$utf8 = New-Object System.Text.UTF8Encoding($false)

# Detect each file's line ending so matching works for both LF and CRLF
$nl1 = if ($pagesRaw.Contains("`r`n")) { "`r`n" } else { "`n" }
$nl2 = if ($faqRaw.Contains("`r`n"))   { "`r`n" } else { "`n" }

# ---------- 1. New page entry ----------
$anchor1 = "            'Will a kit work with my analyzer?' => 'Send us the analyzer model so we can check before you order.' ) )," + $nl1 + "    );" + $nl1 + "}"
$newEntry = @'
            'Will a kit work with my analyzer?' => 'Send us the analyzer model so we can check before you order.' ) ),
    'theatre-icu-equipment-kenya' => array(
        'menu' => 'Theatre &amp; ICU Equipment', 'img' => 'shopbg.png', 'cats' => array( 'theatre-icu-equipment' ),
        'h1' => 'Theatre and ICU Equipment Suppliers in Nairobi, Kenya', 'kw' => 'theatre and ICU equipment in Kenya',
        'title' => 'Theatre & ICU Equipment in Kenya | Operating Theatre Supplies Nairobi',
        'desc' => 'Theatre and ICU equipment in Kenya: operating theatre lights, tables, ICU beds, monitors and ventilators. Affordable Nairobi supplier.',
        'answer' => 'Travotech Agencies supplies operating theatre and ICU equipment from Nairobi to hospitals and surgical centres across Kenya. Browse the products below or ask for a quote.',
        'intro' => 'Find theatre and ICU equipment in Kenya for a new operating theatre, a critical care unit or an equipment upgrade. Our team helps hospitals and surgical centres choose reliable equipment that fits their budget and their patient load.',
        'sections' => array(
            'Operating theatre and ICU equipment we supply' => '<ul><li>Operating theatre lights and tables</li><li>Anaesthesia machines and patient monitors</li><li>ICU beds and electric hospital beds</li><li>Ventilators and oxygen concentrators</li><li>Surgical instrument trolleys and theatre furniture</li></ul>',
            'Choosing theatre and ICU equipment in Kenya' => '<p>Confirm power requirements, backup power needs, servicing and spare parts availability before you buy. Check warranty terms and ask whether installation and staff training are included, especially for ventilators, anaesthesia machines and monitors.</p>',
            'Theatre and ICU equipment delivery across Kenya' => '<p>We serve hospitals and surgical centres in Nairobi, Thika, Kiambu, Machakos, Nakuru, Eldoret, Kisumu, Mombasa, Meru and Nyeri. Installation and delivery are confirmed with your quote.</p>' ),
        'faq' => array(
            'Where can I buy theatre equipment in Nairobi?' => 'Order from Travotech Agencies online, by phone or on WhatsApp.',
            'How much does an ICU bed cost in Kenya?' => 'Prices vary by features such as electric positioning. Listed products show their current price on this page.',
            'What equipment does a new operating theatre need?' => 'This depends on the procedures performed. A theatre light, table, anaesthesia machine and monitor are common starting points.',
            'Do you supply ICU ventilators?' => 'Yes. Send us your requirements so we can confirm the right model.',
            'Do you deliver outside Nairobi?' => 'Yes, across Kenya.' ) ),
'@
if (-not $pagesRaw.Contains($anchor1)) {
    Write-Host 'Stop: lab-pages.php differs from expected. Nothing changed.'
    return
}
$newEntry = ($newEntry -replace "`r`n", "`n") -replace "`n", $nl1
$p = $pagesRaw.Replace($anchor1, $newEntry.TrimEnd("`r","`n") + $nl1 + "    );" + $nl1 + "}")
[IO.File]::WriteAllText($pages, $p, $utf8)

# ---------- 2. FAQ extras for the new page ----------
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
    Write-Host 'Stop: lab-faq-extra.php differs from expected. The new page was still added, but extra FAQs were not.'
    return
}
$newFaq = ($newFaq -replace "`r`n", "`n") -replace "`n", $nl2
$newFaq = $newFaq.TrimEnd("`r","`n")
$f = $faqRaw.Replace($anchor2, $newFaq)
[IO.File]::WriteAllText($faqext, $f, $utf8)

Write-Host 'Done. Refresh your local site with Ctrl+F5.'
