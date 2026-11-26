<?php

namespace App\Http\Controllers;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ShowroomController extends Controller
{
    /**
     * Shared showroom catalog, brands, pillars, and location dataset.
     *
     * @return array<string, mixed>
     */
    private function showroomData(): array
    {
        $heroVignettes = [
            [
                'code' => '01',
                'label' => 'Main Gallery',
                'title' => 'Calacatta Slab + LED Navy Vanity',
                'location' => 'BAY 02 · CHIRING CHAPORI HTMS',
                'specs' => ['10.5×5.5 FT SLAB', 'ARCHED LED', 'BRUSHED BRASS'],
                'image' => 'assets/hero-showroom.jpg',
                'alt' => 'Sylva Home HTMS flagship showroom with bookmatched Calacatta Gold slabs and arched LED navy vanity',
            ],
            [
                'code' => '02',
                'label' => '10.5×5.5 Slabs',
                'title' => 'Italian Full-Body Travertine Bays',
                'location' => 'BAY 01 · CHIRING CHAPORI HTMS',
                'specs' => ['15MM SINTERED', 'THROUGH-VEIN', 'BOOKMATCHED'],
                'image' => 'assets/pillar-tiles.jpg',
                'alt' => 'Floor-to-ceiling bookmatched Roman travertine porcelain slabs in black steel showroom frames',
            ],
            [
                'code' => '03',
                'label' => '40+ Granites',
                'title' => 'Swing-Rack Natural Marble & Granite',
                'location' => 'STONE GALLERY · CHIRING CHAPORI',
                'specs' => ['20MM QUARTZ', '40+ GRANITE LOTS', 'HONED / POLISHED'],
                'image' => 'assets/pillar-marble.jpg',
                'alt' => 'Curated Italian marble and speckled Indian granite slabs on swing-frame metal racks',
            ],
            [
                'code' => '04',
                'label' => 'Assam uPVC',
                'title' => 'Monsoon-Rated uPVC & Teak Villas',
                'location' => 'FENESTRATION · HTMS + PMH',
                'specs' => ['LINGEL uPVC', 'ACOUSTIC GLASS', 'EPDM SEAL'],
                'image' => 'assets/pillar-upvc.jpg',
                'alt' => 'Contemporary Assam residence with charcoal uPVC sliding doors opening onto tropical greenery',
            ],
        ];

        $brands = [
            [
                'name' => 'Varmora',
                'desc' => 'Flagship slabs, bathware & North East plant partner',
                'highlight' => 'Full-height slab bays & world-map gallery at Chiring Chapori',
                'division' => 'HTMS Flagship',
                'filter' => 'tiles',
            ],
            [
                'name' => 'Roff · Pidilite',
                'desc' => 'Professional tile adhesives, epoxies & grouts',
                'highlight' => 'Co-host of Sylva Home Mason Meetings for precision fixing',
                'division' => 'Installation Care',
                'filter' => 'tiles',
            ],
            [
                'name' => 'Nexion',
                'desc' => 'Italian-crafted 10.5×5.5 ft full-body sintered slabs',
                'highlight' => 'Through-vein bookmatched surfaces with near-zero porosity',
                'division' => 'HTMS Gallery',
                'filter' => 'tiles',
            ],
            [
                'name' => 'Orientbell Tiles',
                'desc' => '6×4 ft porcelain, Spanish matte & elevation tiles',
                'highlight' => 'Pinterest-inspired 200×200mm Spanish & outdoor lines',
                'division' => 'HTMS Gallery',
                'filter' => 'tiles',
            ],
            [
                'name' => 'Lingel uPVC',
                'desc' => 'Acoustic multi-chamber uPVC & aluminium systems',
                'highlight' => 'German-engineered monsoon & noise insulation profiles',
                'division' => 'HTMS Fenestration',
                'filter' => 'upvc',
            ],
            [
                'name' => 'Carysil',
                'desc' => 'Quartz kitchen sinks, tall CP faucets & bath suites',
                'highlight' => 'Live faucet & workstation testing counter in Dibrugarh',
                'division' => 'HTMS Bath & Kitchen',
                'filter' => 'sanitary',
            ],
            [
                'name' => 'Jaz Ceramics',
                'desc' => 'Fluted metallic gold, subway & mosaic accents',
                'highlight' => 'Sculptural decorative wall reliefs & feature highlights',
                'division' => 'HTMS Gallery',
                'filter' => 'tiles',
            ],
            [
                'name' => 'Tata Pravesh',
                'desc' => 'Wood-finish steel security doors & frames',
                'highlight' => 'Termite-proof main entrance doors stocked across divisions',
                'division' => 'HTMS & PMH',
                'filter' => 'upvc',
            ],
        ];

        $pillars = [
            [
                'layout' => 'wide',
                'index' => '01 / HTMS · TILES & SLABS',
                'image' => 'assets/pillar-tiles.jpg',
                'alt' => 'Large-format Italian full-body slabs and Spanish matte patterned tiles in showroom gallery',
                'title' => 'Italian 10.5×5.5 ft Slabs & Spanish Tiles',
                'description' => 'Seamless full-body Italian slabs with continuous through-veining, 6×4 ft matte & glossy floor lines, 200×200mm Spanish patterned vitrified tiles, and fluted metallic accents.',
                'tags' => '10.5×5.5 FT SLABS · 6×4 FT · SPANISH 200×200',
                'filter' => 'tiles',
            ],
            [
                'layout' => 'tall',
                'index' => '02 / HTMS · STONE & QUARTZ',
                'image' => 'assets/pillar-marble.jpg',
                'alt' => 'Curated natural marbles, 30+ granite varieties, and 20mm quartz countertops',
                'title' => '30+ Granites, Marbles & 20mm Quartz',
                'description' => 'Courtyard swing-frame displays of 30–40+ granite varieties, Italian natural marble lots, and stain-resistant 20mm engineered quartz slabs for kitchens.',
                'tags' => '40+ GRANITES · NATURAL MARBLE · 20MM QUARTZ',
                'filter' => 'marble',
            ],
            [
                'layout' => 'tall',
                'index' => '03 / HTMS · BATH & VANITIES',
                'image' => 'assets/pillar-sanitary.jpg',
                'alt' => 'Arched backlit LED mirror, navy-gold vanity cabinet, and sculptural basin',
                'title' => 'Sanitaryware, LED Mirrors & Vanities',
                'description' => 'Designer ceramic basins, arched backlit LED mirrors, navy-and-gold modern vanity cabinets, pull-out CP faucets, and concealed wellness showers.',
                'tags' => 'SANITARYWARE · LED MIRRORS · VANITIES',
                'filter' => 'sanitary',
            ],
            [
                'layout' => 'wide',
                'index' => '04 / FENESTRATION & PMH TIMBER',
                'image' => 'assets/pillar-upvc.jpg',
                'alt' => 'Monsoon-rated uPVC sliding doors and South Amolapatty PMH division modular solutions',
                'title' => 'uPVC, Aluminium & PMH Ply Division',
                'description' => 'Weatherproof uPVC & aluminium windows at Chiring Chapori paired with our South Amolapatty PMH sister showroom for ply, veneers, louvers, mica & modular kitchens.',
                'tags' => 'uPVC & ALUMINIUM · PLY · MODULAR KITCHEN',
                'filter' => 'upvc',
            ],
        ];

        $materials = [
            [
                'id' => 'italian-fullbody-slab',
                'category' => 'tiles',
                'categoryLabel' => 'Tiles & Slabs',
                'brand' => 'Varmora · Nexion',
                'title' => 'Italian Full-Body 10.5×5.5 ft Slab',
                'spec' => '10.5×5.5 FT · THROUGH-VEIN · 15MM',
                'description' => 'Continuous marble-vein full-body sintered slabs engineered for seamless living rooms, foyers, and double-height feature walls.',
                'use' => 'Living & Feature Walls',
                'image' => 'assets/exp-travertino.jpg',
                'alt' => 'Italian Full-Body 10.5x5.5 ft Bookmatched Slab',
                'bay' => 'Bay 01 · Chiring Chapori HTMS',
                'finish' => 'Honed / Satin Bookmatch · <0.1% Absorption',
                'pairing' => 'Pair with Roff Starlike Epoxy & Brushed Brass Skirting',
            ],
            [
                'id' => 'spanish-fluted-collection',
                'category' => 'tiles',
                'categoryLabel' => 'Tiles & Slabs',
                'brand' => 'Orientbell · Jaz',
                'title' => 'Spanish 200×200 & Fluted Gold Tile',
                'spec' => '200×200MM MATTE · FLUTED METALLIC',
                'description' => 'Pinterest-inspired Spanish patterned matte vitrified tiles paired with fluted metallic gold & subway wall accents.',
                'use' => 'Kitchens & Feature Walls',
                'image' => 'assets/exp-fluted.jpg',
                'alt' => 'Spanish 200x200mm and Fluted Architectural Tile',
                'bay' => 'Bay 03 · Chiring Chapori HTMS',
                'finish' => 'R10 Anti-Skid Matte + PVD Fluted Relief',
                'pairing' => 'Ideal for Cafe Corners, Backsplashes & Powder Rooms',
            ],
            [
                'id' => 'calacatta-marble-quartz',
                'category' => 'marble',
                'categoryLabel' => 'Marble & Granite',
                'brand' => 'Sylva Stone Atelier',
                'title' => 'Natural Marble & 20mm Quartz Slab',
                'spec' => '20MM QUARTZ · ITALIAN MARBLE · POLISHED',
                'description' => 'Luminous natural marble lots alongside high-density 20mm quartz countertops tested for heat, turmeric, and daily kitchen prep.',
                'use' => 'Counters & Master Suites',
                'image' => 'assets/exp-calacatta.jpg',
                'alt' => 'Natural Marble and 20mm Quartz Slab',
                'bay' => 'Stone Gallery · Chiring Chapori HTMS',
                'finish' => '20mm Calibrated Slab · Zero-Pore Stain Guard',
                'pairing' => 'Single-Lot Bookmatched Selection & Edge Profiling',
            ],
            [
                'id' => 'courtyard-granite-rack',
                'category' => 'marble',
                'categoryLabel' => 'Marble & Granite',
                'brand' => 'Sylva Granite Yard',
                'title' => '40+ Curated Granite Collection',
                'spec' => '20MM CUT · HONED / FLAMED · 40+ SHADES',
                'description' => 'Inspect full-size slabs on our courtyard swing-frame granite racks—calibrated for staircases, verandahs, and kitchen tops.',
                'use' => 'Stairs & Verandahs',
                'image' => 'assets/exp-granite.jpg',
                'alt' => 'Honed Granite Architectural Staircase',
                'bay' => 'Courtyard Rack · Chiring Chapori HTMS',
                'finish' => '20mm Full Slab · Mirror, Honed & Flamed Finishes',
                'pairing' => '30–40+ Shades Ready for Immediate Site Dispatch',
            ],
            [
                'id' => 'led-vanity-bath-suite',
                'category' => 'sanitary',
                'categoryLabel' => 'Bath & Sanitary',
                'brand' => 'Varmora · Carysil',
                'title' => 'LED Mirror, Vanity & Rain Suite',
                'spec' => 'ARCHED LED · NAVY-GOLD VANITY · PVD CP',
                'description' => 'Modern matte-navy vanity cabinets with brushed gold pulls, backlit arched LED mirrors, and thermostatic rain showers.',
                'use' => 'Master Bathrooms',
                'image' => 'assets/exp-shower.jpg',
                'alt' => 'PVD Brushed Brass Faucet, Vessel Basin and Arched LED Mirror',
                'bay' => 'Bath Mockup Zone · Chiring Chapori HTMS',
                'finish' => 'Water-Resistant HDHMR Cabinet + Warm 3000K LED',
                'pairing' => 'Complete Basin, Mirror, Vanity & Concealed Mixer Set',
            ],
            [
                'id' => 'carysil-quartz-sink',
                'category' => 'sanitary',
                'categoryLabel' => 'Bath & Sanitary',
                'brand' => 'Carysil',
                'title' => 'Quartz Island & Workstation Suite',
                'spec' => '20MM CALACATTA QUARTZ · UNDERMOUNT',
                'description' => 'Tested live at our Chiring Chapori showroom counter—stain-proof 20mm quartz islands paired with fluted cabinetry & tall mixers.',
                'use' => 'Modular Kitchens',
                'image' => 'assets/exp-sink.jpg',
                'alt' => '20mm Calacatta Quartz Kitchen Countertop and Stone Samples',
                'bay' => 'Live Faucet Counter · Chiring Chapori HTMS',
                'finish' => '80% Natural Quartz Composite · Zero-Pore Guard',
                'pairing' => 'Pair with 20mm Quartz Tops & Dual-Spray Pull-Out Tap',
            ],
            [
                'id' => 'lingel-upvc-aluminium',
                'category' => 'upvc',
                'categoryLabel' => 'uPVC & PMH Doors',
                'brand' => 'Lingel uPVC',
                'title' => 'uPVC & Aluminium Acoustic Sliders',
                'spec' => 'DOUBLE GLAZED · EPDM SEAL · MONSOON RATED',
                'description' => 'Multi-chamber uPVC and slimline aluminium window & door systems built for Upper Assam humidity and noise reduction.',
                'use' => 'Balconies & Villas',
                'image' => 'assets/exp-upvc.jpg',
                'alt' => 'Lingel Multi-Chamber Acoustic uPVC Window System',
                'bay' => 'Fenestration Desk · Chiring Chapori HTMS',
                'finish' => 'Galvanized Steel Core + Multi-Point Locking',
                'pairing' => 'Custom Site Measurement & Acoustic Glass Options',
            ],
            [
                'id' => 'pmh-doors-louvers',
                'category' => 'upvc',
                'categoryLabel' => 'uPVC & PMH Doors',
                'brand' => 'Tata Pravesh · PMH',
                'title' => 'Doors, Brass Handles & Louvers (PMH)',
                'spec' => 'TEAK FINISH · BRUSHED BRASS · LOUVERS',
                'description' => 'Architectural doors, brushed brass mortise levers, BWP ply, veneers, and louvers stocked across HTMS and South Amolapatty PMH.',
                'use' => 'Entrances & Interiors',
                'image' => 'assets/exp-door.jpg',
                'alt' => 'Brushed Brass Handle, Teak Veneer and Fluted Terracotta Hardware Pairing',
                'bay' => 'South Amolapatty PMH + HTMS Doors',
                'finish' => 'Termite-Proof Steel Woodgrain + BWP Grade Ply',
                'pairing' => 'Coordinate Entrance Doors with PMH Louvers & Handles',
            ],
        ];

        $atelierPillars = [
            [
                'num' => '01',
                'title' => 'Dual-Division Ecosystem: HTMS + PMH',
                'description' => 'Pair Chiring Chapori’s tiles, marbles, sanitaryware, and uPVC with South Amolapatty’s (@sylvahome.dibrugarh) ply, mica, louvers, handles, and modular kitchens.',
            ],
            [
                'num' => '02',
                'title' => 'Mason Meets, Roff Adhesives & Tile Protection',
                'description' => 'From hosting Mason Meetings with Roff (Pidilite) to supplying construction tile-protection sheets, we support proper installation long after purchase.',
            ],
            [
                'num' => '03',
                'title' => '4.9 ★ Google Rated Showroom Guidance',
                'description' => 'Backed by 145+ Google reviews in Dibrugarh—get transparent tile area calculations, 20mm quartz comparisons, and single-lot slab allocation.',
            ],
        ];

        $instagramPosts = [
            [
                'badge' => 'REEL · SLABS',
                'image' => 'assets/ig-1.jpg',
                'alt' => '10.5x5.5 ft Italian full-body travertine feature wall installation',
                'title' => 'Italian 10.5×5.5 ft Slabs',
                'subtitle' => 'Full-Body Through-Vein Porcelain & 6×4 ft Lines',
            ],
            [
                'badge' => 'REEL · BATH',
                'image' => 'assets/ig-2.jpg',
                'alt' => 'Arched backlit LED mirror and navy-gold vanity cabinet suite',
                'title' => 'LED Mirrors & Vanity Suites',
                'subtitle' => 'Backlit Arches + Matte Navy & Brushed Gold',
            ],
            [
                'badge' => 'REEL · SPANISH',
                'image' => 'assets/ig-3.jpg',
                'alt' => 'Spanish 200x200mm patterned tiles and fluted sandstone with gold trim',
                'title' => 'Spanish 200×200 & Fluted Gold',
                'subtitle' => 'Pinterest-Inspired Matte Patterns & Relief',
            ],
            [
                'badge' => 'GALLERY · 40+',
                'image' => 'assets/ig-4.jpg',
                'alt' => 'Curated granite and marble A-frame display racks at Sylva Home',
                'title' => 'Stone & Granite Gallery',
                'subtitle' => '40+ Granite Shades + Roff Mason Training',
            ],
            [
                'badge' => 'GUIDE · 20MM',
                'image' => 'assets/ig-5.jpg',
                'alt' => '20mm Calacatta Oro bookmatched waterfall kitchen island',
                'title' => 'Kitchen Countertop Guide',
                'subtitle' => '20mm Quartz Slabs vs Honed Granite Comparison',
            ],
            [
                'badge' => 'EXPO · NOV 26–29',
                'image' => 'assets/ig-6.jpg',
                'alt' => 'Track-lit architectural slab display corridor',
                'title' => 'BAIC Expo Guwahati 2026',
                'subtitle' => '26–29 Nov · AEI Chandmari · Booth DP 10, Hall 2',
            ],
        ];

        $showrooms = [
            [
                'key' => 'chiring',
                'tag' => 'HTMS · House of Tiles, Marbles & Sanitary',
                'name' => 'Chiring Chapori Flagship',
                'addressLine1' => 'Shri Gopal Goshala, T.R. Phukan Road (Chiring Chapori),',
                'addressLine2' => 'Dibrugarh, Assam – 786001 · +91 98643 00562',
                'phoneDisplay' => '+91 70356 41127',
                'phoneHref' => '+917035641127',
                'waNumber' => '917035641127',
                'mapsUrl' => 'https://maps.app.goo.gl/Aq6QmC777cj62Bbn7',
                'scopeNote' => 'Tiles · Marbles · Granite · Sanitary · uPVC · Aluminium',
            ],
            [
                'key' => 'amolapatty',
                'tag' => 'PMH · House of Ply, Mica & Hardware (@sylvahome.dibrugarh)',
                'name' => 'South Amolapatty Branch',
                'addressLine1' => 'South Amolapatty (Next to Indian Oil Petrol Pump, opp. Sigma Corporations),',
                'addressLine2' => 'Dibrugarh, Assam · Sister Timber & Hardware Studio',
                'phoneDisplay' => '+91 88110 96395',
                'phoneHref' => '+918811096395',
                'waNumber' => '918811096395',
                'mapsUrl' => 'https://www.google.com/maps/search/?api=1&query=Sylva+Home+South+Amolapatty+Dibrugarh+Assam',
                'scopeNote' => 'Ply · Modular Kitchen · Louvers · Handles · Veneers · Doors',
            ],
        ];

        $catalogForJs = collect($materials)->mapWithKeys(fn (array $item) => [
            $item['id'] => [
                'title' => $item['title'],
                'brand' => $item['brand'],
                'spec' => $item['spec'],
                'img' => asset($item['image']),
            ],
        ])->all();

        return compact(
            'heroVignettes',
            'brands',
            'pillars',
            'materials',
            'atelierPillars',
            'instagramPosts',
            'showrooms',
            'catalogForJs'
        );
    }

    public function index(): View
    {
        return view('home', $this->showroomData());
    }

    public function collections(): View
    {
        return view('pages.collections', $this->showroomData());
    }

    public function explorer(Request $request): View
    {
        $data = $this->showroomData();
        $allowed = ['all', 'tiles', 'marble', 'sanitary', 'upvc'];
        $requested = strtolower((string) $request->query('category', 'all'));
        $data['initialFilter'] = in_array($requested, $allowed, true) ? $requested : 'all';

        return view('pages.explorer', $data);
    }

    public function calculator(): View
    {
        $data = $this->showroomData();
        $data['surfaceSpecs'] = [
            [
                'format' => 'Italian Full-Body Slab',
                'size' => '10.5 × 5.5 ft (57.75 sq.ft)',
                'thickness' => '15 mm Sintered',
                'bestFor' => 'Double-height walls, seamless drawing rooms, staircase landings',
                'care' => 'Requires Roff high-polymer adhesive & epoxy grouting',
            ],
            [
                'format' => 'Large Format Porcelain',
                'size' => '6 × 4 ft (24 sq.ft)',
                'thickness' => '9–10 mm Vitrified',
                'bestFor' => 'Bedrooms, master suites, modern open-plan dining',
                'care' => '1.5–2 mm spacer joints with stain-free grout',
            ],
            [
                'format' => 'Spanish Matte Collection',
                'size' => '200 × 200 mm (0.43 sq.ft)',
                'thickness' => '8.5 mm Matte Vitrified',
                'bestFor' => 'Kitchen backsplashes, balcony cafés, powder bathrooms',
                'care' => 'Pattern-match dry lay before fixing; +10% buffer recommended',
            ],
            [
                'format' => '20mm Kitchen Quartz & Granite',
                'size' => 'Custom Cut Slabs (40+ Shades)',
                'thickness' => '20 mm Calibrated',
                'bestFor' => 'Modular kitchen counters, islands, staircase treads',
                'care' => 'Zero-pore stain guard for turmeric, oil & heavy cooking',
            ],
        ];

        return view('pages.calculator', $data);
    }

    public function instagram(): View
    {
        return view('pages.instagram', $this->showroomData());
    }

    public function showrooms(): View
    {
        return view('pages.showrooms', $this->showroomData());
    }

    public function submitConsultation(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'phone' => ['required', 'string', 'max:40'],
            'branch' => ['required', 'in:chiring,amolapatty'],
            'scope' => ['required', 'string', 'max:120'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $reference = 'SH-' . strtoupper(Str::random(6));

        try {
            if (!Schema::hasTable('consultations')) {
                Schema::create('consultations', function (Blueprint $table): void {
                    $table->id();
                    $table->string('reference', 20)->unique();
                    $table->string('name', 120);
                    $table->string('phone', 40);
                    $table->string('branch', 30);
                    $table->string('scope', 120);
                    $table->text('notes')->nullable();
                    $table->timestamps();
                });
            }

            DB::table('consultations')->insert([
                'reference' => $reference,
                'name' => $validated['name'],
                'phone' => $validated['phone'],
                'branch' => $validated['branch'],
                'scope' => $validated['scope'],
                'notes' => $validated['notes'] ?? null,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        } catch (\Throwable $e) {
            Log::info('Consultation logged in stateless mode', [
                'reference' => $reference,
                'branch' => $validated['branch'],
                'scope' => $validated['scope'],
                'error' => $e->getMessage(),
            ]);
        }

        return response()->json([
            'ok' => true,
            'reference' => $reference,
        ]);
    }
}
