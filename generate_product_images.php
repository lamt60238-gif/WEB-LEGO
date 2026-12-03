<?php

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Kernel::class);
$kernel->bootstrap();

use App\Models\Product;
use Illuminate\Contracts\Console\Kernel;

$imagesDir = public_path('images/products');
if (! is_dir($imagesDir)) {
    mkdir($imagesDir, 0755, true);
}

// Visual theme configurations
$themeConfigs = [
    'lego-technic' => [
        'bg1' => '#0F172A', 'bg2' => '#1E293B', 'accent' => '#F59E0B',
        'themeName' => 'TECHNIC', 'themeColor' => '#FBBF24',
        'gridColor' => 'rgba(245, 158, 11, 0.08)',
    ],
    'lego-city' => [
        'bg1' => '#0369A1', 'bg2' => '#0284C7', 'accent' => '#38BDF8',
        'themeName' => 'CITY', 'themeColor' => '#FFFFFF',
        'gridColor' => 'rgba(255, 255, 255, 0.1)',
    ],
    'lego-star-wars' => [
        'bg1' => '#090D16', 'bg2' => '#1E1B4B', 'accent' => '#EAB308',
        'themeName' => 'STAR WARS', 'themeColor' => '#FDE047',
        'gridColor' => 'rgba(234, 179, 8, 0.08)',
    ],
    'lego-ninjago' => [
        'bg1' => '#7F1D1D', 'bg2' => '#991B1B', 'accent' => '#F59E0B',
        'themeName' => 'NINJAGO', 'themeColor' => '#FCD34D',
        'gridColor' => 'rgba(245, 158, 11, 0.1)',
    ],
    'lego-harry-potter' => [
        'bg1' => '#311042', 'bg2' => '#4C1D95', 'accent' => '#F59E0B',
        'themeName' => 'HARRY POTTER', 'themeColor' => '#FBBF24',
        'gridColor' => 'rgba(245, 158, 11, 0.1)',
    ],
    'lego-creator' => [
        'bg1' => '#065F46', 'bg2' => '#047857', 'accent' => '#34D399',
        'themeName' => 'CREATOR 3-in-1', 'themeColor' => '#A7F3D0',
        'gridColor' => 'rgba(52, 211, 153, 0.1)',
    ],
    'lego-friends' => [
        'bg1' => '#831843', 'bg2' => '#BE185D', 'accent' => '#F472B6',
        'themeName' => 'FRIENDS', 'themeColor' => '#FBCFE8',
        'gridColor' => 'rgba(244, 114, 182, 0.15)',
    ],
    'lego-architecture' => [
        'bg1' => '#18181B', 'bg2' => '#27272A', 'accent' => '#D4D4D8',
        'themeName' => 'ARCHITECTURE', 'themeColor' => '#FAFAFA',
        'gridColor' => 'rgba(255, 255, 255, 0.05)',
    ],
    'lego-classic' => [
        'bg1' => '#D97706', 'bg2' => '#B45309', 'accent' => '#FDE68A',
        'themeName' => 'CLASSIC', 'themeColor' => '#FEF08A',
        'gridColor' => 'rgba(254, 240, 138, 0.15)',
    ],
    'lego-ideas' => [
        'bg1' => '#1E1B4B', 'bg2' => '#312E81', 'accent' => '#818CF8',
        'themeName' => 'IDEAS', 'themeColor' => '#C7D2FE',
        'gridColor' => 'rgba(129, 140, 248, 0.1)',
    ],
];

// Specific model graphics by SKU suffix or keyword
function getProductGraphic($product)
{
    $name = mb_strtolower($product->name);
    $sku = $product->sku;

    // Bugatti / Supercar
    if (str_contains($name, 'bugatti') || str_contains($name, 'lamborghini') || str_contains($name, 'siêu xe')) {
        return '
        <!-- Sportscar Graphic -->
        <g transform="translate(100, 250)">
            <defs>
                <linearGradient id="carGrad" x1="0%" y1="0%" x2="100%" y2="0%">
                    <stop offset="0%" stop-color="#EF4444"/>
                    <stop offset="50%" stop-color="#F59E0B"/>
                    <stop offset="100%" stop-color="#DC2626"/>
                </linearGradient>
            </defs>
            <!-- Car body -->
            <path d="M 40 90 L 100 40 L 260 30 L 320 60 L 370 80 L 380 110 L 20 110 Z" fill="url(#carGrad)" stroke="#B91C1C" stroke-width="4"/>
            <!-- Cabin / Windshield -->
            <path d="M 120 45 L 160 10 L 240 10 L 270 45 Z" fill="#1E293B" stroke="#0F172A" stroke-width="3"/>
            <path d="M 130 42 L 165 15 L 210 15 L 200 42 Z" fill="#60A5FA" opacity="0.6"/>
            <!-- Spoiler -->
            <rect x="25" y="55" width="25" height="20" rx="2" fill="#111827"/>
            <rect x="15" y="50" width="45" height="8" rx="2" fill="#EF4444"/>
            <!-- Headlights -->
            <polygon points="360,85 375,85 370,95" fill="#FDE047"/>
            <!-- Wheels -->
            <circle cx="85" cy="110" r="34" fill="#18181B" stroke="#71717A" stroke-width="6"/>
            <circle cx="85" cy="110" r="16" fill="#F59E0B"/>
            <circle cx="305" cy="110" r="34" fill="#18181B" stroke="#71717A" stroke-width="6"/>
            <circle cx="305" cy="110" r="16" fill="#F59E0B"/>
            <!-- Speed lines -->
            <line x1="10" y1="130" x2="390" y2="130" stroke="#F59E0B" stroke-width="3" stroke-dasharray="16,10" opacity="0.7"/>
        </g>';
    }

    // Truck / Xe tải
    if (str_contains($name, 'xe tải')) {
        return '
        <g transform="translate(100, 240)">
            <rect x="40" y="20" width="200" height="90" rx="8" fill="#F59E0B" stroke="#B45309" stroke-width="4"/>
            <rect x="240" y="45" width="90" height="65" rx="6" fill="#D97706"/>
            <rect x="255" y="55" width="55" height="30" rx="3" fill="#60A5FA" opacity="0.7"/>
            <!-- Wheels -->
            <circle cx="90" cy="120" r="30" fill="#18181B" stroke="#71717A" stroke-width="6"/>
            <circle cx="170" cy="120" r="30" fill="#18181B" stroke="#71717A" stroke-width="6"/>
            <circle cx="280" cy="120" r="30" fill="#18181B" stroke="#71717A" stroke-width="6"/>
        </g>';
    }

    // Airplane / Máy bay / X-Wing
    if (str_contains($name, 'máy bay') || str_contains($name, 'x-wing') || str_contains($name, 'starfighter')) {
        return '
        <g transform="translate(130, 220)">
            <!-- Fuselage -->
            <polygon points="170,10 200,90 200,200 140,200 140,90" fill="#E2E8F0" stroke="#94A3B8" stroke-width="3"/>
            <!-- Wings -->
            <polygon points="170,90 310,160 300,180 170,140" fill="#EF4444"/>
            <polygon points="170,90 30,160 40,180 170,140" fill="#EF4444"/>
            <!-- Cannons & Cockpit -->
            <rect x="155" y="80" width="30" height="40" rx="6" fill="#38BDF8" opacity="0.8"/>
            <line x1="310" y1="130" x2="310" y2="200" stroke="#FDE047" stroke-width="5"/>
            <line x1="30" y1="130" x2="30" y2="200" stroke="#FDE047" stroke-width="5"/>
        </g>';
    }

    // Millennium Falcon / Spacecraft
    if (str_contains($name, 'millennium') || str_contains($name, 'mandalorian') || str_contains($name, 'phi thuyền')) {
        return '
        <g transform="translate(130, 220)">
            <ellipse cx="170" cy="120" rx="140" ry="100" fill="#94A3B8" stroke="#475569" stroke-width="4"/>
            <ellipse cx="170" cy="120" rx="60" ry="40" fill="#64748B"/>
            <rect x="250" y="80" width="60" height="30" rx="8" fill="#CBD5E1"/>
            <polygon points="60,60 10,20 60,100" fill="#64748B"/>
            <polygon points="60,140 10,180 60,180" fill="#64748B"/>
            <!-- Thruster glow -->
            <path d="M 70 190 Q 170 230 270 190" stroke="#38BDF8" stroke-width="8" fill="none" opacity="0.9"/>
        </g>';
    }

    // AT-AT Walker
    if (str_contains($name, 'at-at')) {
        return '
        <g transform="translate(150, 220)">
            <!-- Body -->
            <rect x="60" y="30" width="160" height="80" rx="10" fill="#94A3B8" stroke="#475569" stroke-width="4"/>
            <!-- Head -->
            <polygon points="210,50 270,60 270,90 210,80" fill="#64748B"/>
            <!-- Legs -->
            <rect x="75" y="110" width="20" height="100" fill="#64748B"/>
            <rect x="110" y="110" width="20" height="100" fill="#475569"/>
            <rect x="160" y="110" width="20" height="100" fill="#64748B"/>
            <rect x="195" y="110" width="20" height="100" fill="#475569"/>
            <!-- Feet -->
            <rect x="65" y="200" width="40" height="15" rx="4" fill="#334155"/>
            <rect x="185" y="200" width="40" height="15" rx="4" fill="#334155"/>
        </g>';
    }

    // Police Station / Cảnh sát
    if (str_contains($name, 'police') || str_contains($name, 'cảnh sát')) {
        return '
        <g transform="translate(140, 220)">
            <rect x="40" y="30" width="160" height="170" rx="6" fill="#1E40AF" stroke="#1E3A8A" stroke-width="4"/>
            <rect x="200" y="70" width="90" height="130" rx="4" fill="#3B82F6"/>
            <!-- Windows -->
            <rect x="65" y="55" width="40" height="35" rx="3" fill="#93C5FD"/>
            <rect x="135" y="55" width="40" height="35" rx="3" fill="#93C5FD"/>
            <rect x="65" y="110" width="40" height="35" rx="3" fill="#93C5FD"/>
            <rect x="135" y="110" width="40" height="35" rx="3" fill="#93C5FD"/>
            <!-- Siren -->
            <circle cx="120" cy="15" r="12" fill="#EF4444"/>
            <rect x="112" y="22" width="16" height="8" fill="#1E3A8A"/>
            <!-- Badge -->
            <circle cx="245" cy="115" r="22" fill="#FDE047"/>
            <text x="245" y="121" font-size="14" font-weight="bold" fill="#1E3A8A" text-anchor="middle">POLICE</text>
        </g>';
    }

    // Fire Station / Cứu hỏa
    if (str_contains($name, 'cứu hỏa') || str_contains($name, 'fire')) {
        return '
        <g transform="translate(130, 230)">
            <rect x="40" y="20" width="260" height="110" rx="10" fill="#DC2626" stroke="#991B1B" stroke-width="4"/>
            <rect x="220" y="35" width="70" height="45" rx="4" fill="#93C5FD"/>
            <rect x="60" y="10" width="180" height="15" rx="3" fill="#F3F4F6"/>
            <line x1="70" y1="17" x2="230" y2="17" stroke="#9CA3AF" stroke-width="4"/>
            <!-- Siren -->
            <circle cx="250" cy="22" r="10" fill="#3B82F6"/>
            <!-- Wheels -->
            <circle cx="95" cy="135" r="28" fill="#18181B" stroke="#6B7280" stroke-width="6"/>
            <circle cx="175" cy="135" r="28" fill="#18181B" stroke="#6B7280" stroke-width="6"/>
            <circle cx="255" cy="135" r="28" fill="#18181B" stroke="#6B7280" stroke-width="6"/>
        </g>';
    }

    // Train / Xe lửa
    if (str_contains($name, 'xe lửa') || str_contains($name, 'tàu')) {
        return '
        <g transform="translate(110, 230)">
            <!-- Engine -->
            <path d="M 40 120 L 40 50 L 160 50 L 260 70 L 280 120 Z" fill="#DC2626" stroke="#991B1B" stroke-width="4"/>
            <rect x="50" y="60" width="50" height="40" rx="4" fill="#93C5FD"/>
            <!-- Chimney / Steam -->
            <rect x="220" y="25" width="25" height="45" fill="#1F2937"/>
            <circle cx="232" cy="10" r="14" fill="#F3F4F6" opacity="0.6"/>
            <circle cx="250" cy="-5" r="18" fill="#F3F4F6" opacity="0.4"/>
            <!-- Wheels -->
            <circle cx="85" cy="135" r="28" fill="#18181B" stroke="#D97706" stroke-width="5"/>
            <circle cx="150" cy="135" r="28" fill="#18181B" stroke="#D97706" stroke-width="5"/>
            <circle cx="215" cy="135" r="28" fill="#18181B" stroke="#D97706" stroke-width="5"/>
            <!-- Track -->
            <line x1="20" y1="165" x2="360" y2="165" stroke="#4B5563" stroke-width="6"/>
        </g>';
    }

    // Dragon / Ninjago
    if (str_contains($name, 'rồng') || str_contains($name, 'dragon')) {
        return '
        <g transform="translate(130, 210)">
            <!-- Dragon Body & Wings -->
            <path d="M 60 160 Q 150 80 260 140 Q 280 100 240 70 Q 170 30 110 90 Z" fill="#EAB308" stroke="#CA8A04" stroke-width="4"/>
            <!-- Wing -->
            <polygon points="120,90 210,10 250,50 200,90 230,110 160,120" fill="#CA8A04"/>
            <!-- Head & Fire -->
            <polygon points="260,140 310,120 290,155" fill="#EAB308"/>
            <circle cx="285" cy="130" r="5" fill="#EF4444"/>
            <path d="M 310 130 Q 340 120 370 140 Q 330 155 310 145 Z" fill="#EF4444"/>
            <!-- Tail -->
            <path d="M 60 160 Q 20 180 10 140" stroke="#EAB308" stroke-width="8" fill="none"/>
        </g>';
    }

    // Ninja Dojo / Temple
    if (str_contains($name, 'dojo') || str_contains($name, 'đền')) {
        return '
        <g transform="translate(140, 210)">
            <!-- Roofs -->
            <path d="M 40 70 Q 160 30 280 70 L 250 85 L 70 85 Z" fill="#DC2626"/>
            <rect x="80" y="85" width="160" height="50" fill="#FEF3C7"/>
            <path d="M 20 140 Q 160 90 300 140 L 270 160 L 50 160 Z" fill="#DC2626"/>
            <rect x="60" y="160" width="200" height="60" fill="#FEF3C7"/>
            <!-- Columns -->
            <rect x="90" y="160" width="18" height="60" fill="#991B1B"/>
            <rect x="210" y="160" width="18" height="60" fill="#991B1B"/>
            <!-- Cherry blossom symbol -->
            <circle cx="160" cy="105" r="14" fill="#F472B6"/>
        </g>';
    }

    // Hogwarts Castle / Harry Potter
    if (str_contains($name, 'hogwarts') || str_contains($name, 'lâu đài') || str_contains($name, 'diagon')) {
        return '
        <g transform="translate(130, 210)">
            <!-- Central Tower -->
            <polygon points="170,10 195,70 145,70" fill="#4B5563"/>
            <rect x="150" y="70" width="40" height="150" fill="#9CA3AF"/>
            <!-- Side Towers -->
            <polygon points="80,50 100,100 60,100" fill="#4B5563"/>
            <rect x="65" y="100" width="30" height="120" fill="#6B7280"/>
            <polygon points="260,50 280,100 240,100" fill="#4B5563"/>
            <rect x="245" y="100" width="30" height="120" fill="#6B7280"/>
            <!-- Main Hall Bridge -->
            <rect x="95" y="140" width="150" height="80" fill="#D1D5DB"/>
            <rect x="120" y="170" width="25" height="50" rx="12" fill="#1F2937"/>
            <rect x="175" y="170" width="25" height="50" rx="12" fill="#1F2937"/>
            <!-- Magic Sparkles -->
            <polygon points="70,30 75,40 85,45 75,50 70,60 65,50 55,45 65,40" fill="#FDE047"/>
            <polygon points="280,20 283,28 291,32 283,36 280,44 277,36 269,32 277,28" fill="#FDE047"/>
        </g>';
    }

    // Eiffel Tower / Architecture
    if (str_contains($name, 'eiffel') || str_contains($name, 'tháp') || str_contains($name, 'architecture')) {
        return '
        <g transform="translate(150, 200)">
            <!-- Spire -->
            <polygon points="150,10 156,70 144,70" fill="#D1D5DB"/>
            <rect x="135" y="70" width="30" height="50" fill="#9CA3AF"/>
            <!-- Platform 1 -->
            <rect x="110" y="120" width="80" height="14" rx="3" fill="#4B5563"/>
            <!-- Mid section -->
            <polygon points="120,134 180,134 205,190 95,190" fill="#9CA3AF"/>
            <!-- Platform 2 -->
            <rect x="80" y="190" width="140" height="18" rx="4" fill="#374151"/>
            <!-- Base Arch -->
            <polygon points="90,208 70,260 110,260 120,208" fill="#6B7280"/>
            <polygon points="210,208 230,260 190,260 180,208" fill="#6B7280"/>
            <path d="M 115 260 Q 150 215 185 260" fill="#1E293B"/>
        </g>';
    }

    // Apollo Rocket / Ideas Saturn V
    if (str_contains($name, 'apollo') || str_contains($name, 'saturn') || str_contains($name, 'tên lửa')) {
        return '
        <g transform="translate(170, 190)">
            <!-- Rocket Tip -->
            <polygon points="130,10 145,50 115,50" fill="#EF4444"/>
            <!-- Rocket Body Stages -->
            <rect x="115" y="50" width="30" height="70" fill="#F3F4F6"/>
            <rect x="115" y="120" width="30" height="20" fill="#1F2937"/>
            <rect x="110" y="140" width="40" height="90" fill="#F3F4F6"/>
            <rect x="110" y="230" width="40" height="25" fill="#1F2937"/>
            <!-- Fins -->
            <polygon points="110,210 80,260 110,250" fill="#DC2626"/>
            <polygon points="150,210 180,260 150,250" fill="#DC2626"/>
            <!-- Blast Exhaust -->
            <path d="M 115 255 Q 130 310 145 255" fill="#F59E0B"/>
            <path d="M 120 255 Q 130 290 140 255" fill="#FDE047"/>
        </g>';
    }

    // Globe
    if (str_contains($name, 'globe') || str_contains($name, 'địa cầu')) {
        return '
        <g transform="translate(150, 210)">
            <!-- Outer Ring Stand -->
            <path d="M 70 80 A 90 90 0 1 0 230 180" fill="none" stroke="#D97706" stroke-width="12"/>
            <!-- Globe Sphere -->
            <circle cx="150" cy="130" r="75" fill="#2563EB" stroke="#1D4ED8" stroke-width="4"/>
            <!-- Continents -->
            <path d="M 120 100 Q 145 85 160 110 Q 150 140 130 130 Z" fill="#16A34A"/>
            <path d="M 160 125 Q 185 130 190 150 Q 170 170 155 150 Z" fill="#16A34A"/>
            <!-- Base Stand -->
            <rect x="142" y="210" width="16" height="40" fill="#78350F"/>
            <rect x="110" y="250" width="80" height="15" rx="5" fill="#92400E"/>
        </g>';
    }

    // Classic / Hộp gạch / Bricks
    return '
    <!-- Classic LEGO Bricks Stack -->
    <g transform="translate(140, 230)">
        <!-- Blue Brick -->
        <rect x="40" y="110" width="120" height="45" rx="4" fill="#2563EB" stroke="#1D4ED8" stroke-width="3"/>
        <rect x="55" y="100" width="22" height="10" rx="2" fill="#3B82F6"/>
        <rect x="89" y="100" width="22" height="10" rx="2" fill="#3B82F6"/>
        <rect x="123" y="100" width="22" height="10" rx="2" fill="#3B82F6"/>

        <!-- Red Brick -->
        <rect x="100" y="65" width="120" height="45" rx="4" fill="#DC2626" stroke="#B91C1C" stroke-width="3"/>
        <rect x="115" y="55" width="22" height="10" rx="2" fill="#EF4444"/>
        <rect x="149" y="55" width="22" height="10" rx="2" fill="#EF4444"/>
        <rect x="183" y="55" width="22" height="10" rx="2" fill="#EF4444"/>

        <!-- Yellow Brick -->
        <rect x="160" y="20" width="110" height="45" rx="4" fill="#EAB308" stroke="#CA8A04" stroke-width="3"/>
        <rect x="175" y="10" width="22" height="10" rx="2" fill="#FDE047"/>
        <rect x="209" y="10" width="22" height="10" rx="2" fill="#FDE047"/>
        <rect x="243" y="10" width="22" height="10" rx="2" fill="#FDE047"/>
    </g>';
}

function generateProductSvg($product, $theme)
{
    $graphic = getProductGraphic($product);
    $nameEscaped = htmlspecialchars($product->name);
    $sku = htmlspecialchars($product->sku);
    $pieces = $product->pieces ? number_format($product->pieces).' pcs/pzs' : '500 pcs';
    $age = htmlspecialchars($product->age_group ?? '6-12');
    $themeName = $theme['themeName'];
    $bg1 = $theme['bg1'];
    $bg2 = $theme['bg2'];

    // Default to City-like blue if no theme background
    $boxColorMain = $bg1;
    $boxColorTop = $bg2;
    $boxColorSide = '#0F172A';

    return <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 800 600" width="100%" height="100%">
    <defs>
        <filter id="shadow" x="-10%" y="-10%" width="130%" height="130%">
            <feDropShadow dx="15" dy="20" stdDeviation="10" flood-color="#000" flood-opacity="0.5"/>
        </filter>
        <linearGradient id="frontGrad" x1="0%" y1="0%" x2="0%" y2="100%">
            <stop offset="0%" stop-color="#2589D0"/> <!-- Light blue top like LEGO City -->
            <stop offset="25%" stop-color="{$boxColorMain}"/>
            <stop offset="100%" stop-color="{$boxColorMain}"/>
        </linearGradient>
    </defs>

    <g transform="translate(100, 100)" filter="url(#shadow)">
        <!-- Top Face (angled) -->
        <path d="M 50 -40 L 650 -40 L 600 0 L 0 0 Z" fill="{$boxColorTop}" />
        <path d="M 50 -40 L 650 -40 L 600 0 L 0 0 Z" fill="rgba(255,255,255,0.1)" />
        
        <!-- Right Side Face (angled) -->
        <path d="M 600 0 L 650 -40 L 650 360 L 600 400 Z" fill="{$boxColorSide}" />
        
        <!-- Front Face -->
        <path d="M 0 0 L 600 0 L 600 400 L 0 400 Z" fill="url(#frontGrad)" />
        
        <!-- Content on Front Face -->
        <g transform="translate(0, 0)">
            <!-- Top Blue Banner -->
            <rect x="0" y="0" width="600" height="80" fill="#0055A5"/>
            
            <!-- LEGO Logo -->
            <rect x="15" y="15" width="50" height="50" rx="3" fill="#E3000B" stroke="white" stroke-width="2"/>
            <text x="40" y="47" font-family="'Arial Black', sans-serif" font-weight="900" font-size="16" fill="#FFD500" stroke="black" stroke-width="0.5" text-anchor="middle" letter-spacing="1">LEGO</text>
            
            <!-- Theme Name -->
            <text x="80" y="60" font-family="'Arial Black', sans-serif" font-weight="900" font-size="45" fill="white" letter-spacing="1" stroke="#000" stroke-width="1">{$themeName}</text>
            
            <!-- Info Panel (Left) -->
            <g transform="translate(20, 120)">
                <text x="0" y="0" font-family="sans-serif" font-weight="bold" font-size="14" fill="#E5E7EB">Ages/edades</text>
                <text x="0" y="35" font-family="'Arial Black', sans-serif" font-weight="900" font-size="36" fill="white">{$age}</text>
                
                <text x="0" y="65" font-family="'Arial Black', sans-serif" font-weight="900" font-size="28" fill="white">{$sku}</text>
                <text x="0" y="90" font-family="sans-serif" font-weight="bold" font-size="18" fill="white">{$nameEscaped}</text>
                <text x="0" y="115" font-family="'Arial Black', sans-serif" font-weight="900" font-size="16" fill="white">{$pieces}</text>
            </g>
            
            <!-- Model Graphic (Scaled and placed) -->
            <g transform="translate(150, 40) scale(0.8)">
                {$graphic}
            </g>
            
            <!-- Choking Hazard Warning -->
            <rect x="15" y="360" width="200" height="25" fill="white" opacity="0.9"/>
            <text x="25" y="377" font-family="sans-serif" font-weight="bold" font-size="10" fill="black">⚠ WARNING: CHOKING HAZARD</text>
        </g>
    </g>
</svg>
SVG;
}

echo "Generating customized SVG images for all products...\n";

$products = Product::with('category')->get();
$count = 0;

foreach ($products as $product) {
    $categorySlug = $product->category->slug ?? 'lego-classic';
    $theme = $themeConfigs[$categorySlug] ?? $themeConfigs['lego-classic'];

    // Generate filename based on product id or slug
    $filename = 'product-'.$product->id.'.svg';
    $filepath = $imagesDir.'/'.$filename;

    $svgContent = generateProductSvg($product, $theme);
    file_put_contents($filepath, $svgContent);

    // Update product image path in database
    $product->image = '/images/products/'.$filename;
    $product->save();

    $count++;
    echo "✓ Created image for Product #{$product->id}: {$product->name} -> {$filename}\n";
}

// Also create default.svg
$defaultSvg = generateProductSvg(new Product([
    'name' => 'LEGO Shop - Thế Giới Đồ Chơi Xếp Hình',
    'sku' => 'LEGO-SHOP',
    'pieces' => 500,
    'age_group' => '7+',
    'price' => 500000,
]), $themeConfigs['lego-classic']);
file_put_contents($imagesDir.'/default.svg', $defaultSvg);
echo "✓ Created default.svg\n";

echo "Successfully generated {$count} product images!\n";
