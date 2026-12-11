<?php
declare(strict_types=1);
const SITE_DATA = __DIR__ . '/data/site.json';
function defaults(): array {
    return [
        'teacher' => 'Sasanda Fernando',
        'tagline' => 'කිරිබත්ගොඩ උසස් පෙළ ව්‍යාපාර අධ්‍යයනය විශේෂ කණ්ඩායම් පන්ති. සිද්ධාන්ත, ප්‍රශ්න පත්‍ර හා පුනරීක්ෂණය එකම තැනකින්.',
        'about' => 'ව්‍යාපාර අධ්‍යයනය විෂය සරලව, ප්‍රායෝගිකව සහ විභාගයට ගැළපෙන අයුරින් ඉගෙන ගන්න. 2027, 2028 සහ 2029 උසස් පෙළ සිසුන් සඳහා Maxicon - Kiribathgoda පන්ති පැවැත්වේ.',
        'content' => [
            'home_eyebrow' => 'කිරිබත්ගොඩ උසස් පෙළ ව්‍යාපාර අධ්‍යයනය',
            'home_title' => "දැනුමෙන් ජයග්‍රහණයට\nBS With Sasa",
            'hero_card_name' => 'සසඳ ප්‍රනාන්දු',
            'hero_card_qualification' => 'BBA-Mgt(ug) Mkt. Special University Of Colombo',
            'home_intro_title' => 'ඔබේ ඉලක්කයට ගැළපෙන පන්තිය තෝරන්න',
            'home_promo_title' => 'අලුත් පන්ති හා විශේෂ දැනුම්දීම්',
            'home_cta_title' => 'ඔබේ BS ගමන අදම අරඹන්න',
            'classes_title' => 'කිරිබත්ගොඩ හොඳම කණ්ඩායම් පන්තිය',
            'classes_intro' => '2027, 2028 සහ 2029 උසස් පෙළ සිසුන් සඳහා Theory, Paper Classes සහ revision. කිරිබත්ගොඩ Maxicon - Kiribathgoda අප හා එක්වන්න.',
            'contact_title' => 'අප හා සම්බන්ධ වන්න',
            'contact_intro' => 'පන්ති වේලාවන්, ලියාපදිංචිය හෝ ස්ථානය ගැන විමසීමට අපට කතා කරන්න. ඔබට ගැළපෙන BS පන්තිය තෝරා ගැනීමට අපි උදව් කරන්නම්.',
            'contact_cta_title' => 'ව්‍යාපාර දැනුමෙන් හෙට ලෝකය ජයගන්න',
        ],
        'form_url' => '',
        'top_message' => '2027 · 2028 · 2029 උසස් පෙළ BS පන්ති — කිරිබත්ගොඩ',
        'social_links' => ['whatsapp' => '', 'facebook' => '', 'instagram' => '', 'tiktok' => ''],
        'promotions' => [],
        'gallery' => [],
        'about_page' => [
            'title' => 'සසඳ ප්‍රනාන්දු ගැන',
            'lead' => 'එකම පවුලේ සිව්දෙනෙකු එකම විශ්ව විද්‍යාලයක එකම උපාධියක් හැදෑරූ බව කියන පුවතක් ලක් ඉතිහාසයේ ඔබ අසා ඇත්තෙහි ද ?',
            'story' => 'එම වාසනාවන්ත වාර්තාවට හිමිකම් කියන පවුලේ බාලයා නමින් සසඳ ප්‍රනාන්දු ය. කැලණිය ශ්‍රී ධර්මාලෝක විද්‍යාලයෙන් අපොස. (සා/පෙළ) විභාගයට මුහුණ දී A සාමාර්ථ 08ක් ලබමින් ආනන්ද විද්‍යාලයට ඇතුළු වී, අ.පො.ස (උ/පෙළ) විභාගයට පෙනී සිට A සාමාර්ථ 03ක් ඉහළ Z අගයක් සහිතව කොළඹ විශ්ව විද්‍යාලයේ කළමනාකරණ සහ මූල්‍ය පීඨයට ඇතුළත් වී අලෙවිකරණය විශේෂ උපාධිය හදාරමින් අවසන් අදියරේ සිටී.',
            'teaching' => 'ගම්පහ දිස්ත්‍රික්කයේ ප්‍රචලිත අධ්‍යාපන ආයතනයක් වන කිරිබත්ගොඩ මැක්ෂිකෝන් ආයතනයෙහි කළමනාකරු ලෙස දරුවන් සමග ගැටී ලද අත්දැකීම් ද පාදක කොටගෙන දිවයිනේ ළාබාලතම අතලොස්සක් ටියුෂන් ගුරුවරුන් අතරට ඉතා කෙටි කලකින් සපැමිණියේය. උසස් පෙළ ජනප්‍රිය දරු කැලකගේ ජනප්‍රියම, ගුරුභවතා ලෙස අතිමහත් කීර්තියක් ලබා ගැනුමට Bs With Sasa ට හැකි වීම නොවැලැක්විය හැකි කරුණකි',
        ],
        'papers_title' => 'BS Smart Challenge',
        'papers_intro' => 'ව්‍යාපාර අධ්‍යයනය දැනුම පරීක්ෂා කරගන්න. ඔබට ගැළපෙන challenge එක තෝරා Google Form එක විවෘත කරන්න.',
        'papers' => [],
        'snow_enabled' => true,
        'class_phone' => '076 230 1022',
        'institute_phone' => '075 909 8096',
        'institute_address' => '145/2/2 Kandy Rd, Kiribathgoda 11600',
        'map_url' => 'https://www.google.com/maps/dir/?api=1&destination=Maxicon+Old',
        'class_groups' => [
            ['year' => '2029', 'name' => 'Theory Class', 'schedule' => 'සිකුරාදා · පෙ.ව. 10:30 – ප.ව. 12:30', 'detail' => 'ව්‍යාපාර අධ්‍යයනයට ශක්තිමත් මුලපිරීමක්.'],
            ['year' => '2028', 'name' => 'විශේෂ කණ්ඩායම I', 'schedule' => 'සෙනසුරාදා · ප.ව. 4:00 – 6:00', 'detail' => 'සීමිත සිසුන් සමඟ අවධානයෙන් ඉගෙන ගන්න.'],
            ['year' => '2028', 'name' => 'විශේෂ කණ්ඩායම II', 'schedule' => 'සිකුරාදා · පෙ.ව. 10:30 – ප.ව. 12:30', 'detail' => '2028 කණ්ඩායම සඳහා තවත් වේලා තේරීමක්.'],
            ['year' => '2027', 'name' => 'ප්‍රශ්න පත්‍ර පන්තිය', 'schedule' => 'සිකුරාදා · පෙ.ව. 9:00 – ප.ව. 12:00', 'detail' => 'විභාග ප්‍රශ්න හා පිළිතුරු ලිවීම පුහුණු වන්න.'],
            ['year' => '2027', 'name' => 'Theory Class', 'schedule' => 'සිකුරාදා · ප.ව. 12:30 – 3:00', 'detail' => 'වැදගත් විෂය කරුණු පැහැදිලිව ආවරණය කරන්න.'],
            ['year' => '2027', 'name' => 'පුනරීක්ෂණය', 'schedule' => 'සිකුරාදා · ප.ව. 3:30 – 6:30', 'detail' => 'විභාගයට පෙර විෂය කරුණු නැවත ශක්තිමත් කරන්න.'],
        ],
        'slides' => [
            ['title' => '2029 BS Theory Class', 'description' => 'ව්‍යාපාර අධ්‍යයනය විෂයට පැහැදිලි ආරම්භයක්.'],
            ['title' => '2028 විශේෂ කණ්ඩායම්', 'description' => 'කිරිබත්ගොඩ සීමිත කණ්ඩායමක ඉගෙන ගන්න.'],
            ['title' => '2027 ප්‍රශ්න පත්‍ර හා පුනරීක්ෂණය', 'description' => 'විභාගයට අවශ්‍ය පුහුණුව හා විශ්වාසය ගොඩනගන්න.'],
        ],
    ];
}
function load_site(): array {
    if (!is_file(SITE_DATA)) return defaults();
    $data = json_decode((string) file_get_contents(SITE_DATA), true);
    if (!is_array($data)) return defaults();
    $base = defaults();
    $merged = array_replace($base, $data);
    $merged['content'] = array_replace($base['content'], is_array($data['content'] ?? null) ? $data['content'] : []);
    $merged['about_page'] = array_replace($base['about_page'], is_array($data['about_page'] ?? null) ? $data['about_page'] : []);
    return $merged;
}
function save_site(array $site): bool {
    if (!is_dir(__DIR__ . '/data') && !mkdir(__DIR__ . '/data', 0750, true)) return false;
    return file_put_contents(SITE_DATA, json_encode($site, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES), LOCK_EX) !== false;
}
function paper_id(array $paper): string {
    $id = (string) ($paper['id'] ?? '');
    return preg_match('/^[a-f0-9]{16,32}$/', $id) ? $id : substr(hash('sha256', (string) ($paper['url'] ?? '')), 0, 16);
}
function paper_clicks(): array {
    $path = __DIR__ . '/data/paper-clicks.json';
    $data = is_file($path) ? json_decode((string) file_get_contents($path), true) : [];
    return is_array($data) ? $data : [];
}
function paper_click_count(string $id): int {
    $counts = paper_clicks();
    return max(0, (int) ($counts[$id] ?? 0));
}
function safe_url(string $url): string {
    $url = trim($url);
    if ($url === '') return '';
    $parts = parse_url($url);
    return is_array($parts) && in_array(strtolower($parts['scheme'] ?? ''), ['https', 'http'], true) && !empty($parts['host']) ? $url : '';
}
