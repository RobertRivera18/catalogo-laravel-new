<?php

namespace Database\Seeders;

use App\Models\Banner;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\Review;
use App\Models\Setting;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

/** Datos de ejemplo: marcas y productos ficticios (los mismos de la versión React). */
class DemoSeeder extends Seeder
{
    public function run(): void
    {
        Schema::disableForeignKeyConstraints();
        foreach (['orders', 'reviews', 'banners', 'products', 'categories', 'settings'] as $t) {
            DB::table($t)->truncate();
        }
        Schema::enableForeignKeyConstraints();
        Setting::forget();

        Setting::put('store', [
            'name' => 'Mi Tienda Imports',
            'tagline' => 'Catálogo exclusivo',
            'logoUrl' => '',
            'brandColor' => '#9f1d1d',
            'whatsapp' => '0990000000',
            'instagram' => 'https://instagram.com/',
            'facebook' => 'https://facebook.com/',
            'tiktok' => 'https://tiktok.com/',
            'heroBadge' => 'Elegancia · Estilo · Presencia',
            'heroTag' => 'Colección navideña',
            'heroTitle' => "El arte\nde destacar",
            'heroSubtitle' => 'Explora nuestra colección de perfumes, relojes y demás productos originales para marcar la diferencia.',
            'heroImage' => '',
            'currency' => 'USD',
            'pageSize' => 24,
            'snow' => true,
            'footerText' => 'Envíos a todo Ecuador · Originales garantizados',
        ]);
        Setting::put('raffle', [
            'active' => true,
            'title' => 'Sorteo navideño',
            'prize' => 'Reloj original de acero',
            'endDate' => now()->addDays(22)->setTime(20, 0)->format('Y-m-d\TH:i'),
            'ticketAmount' => 20,
            'participants' => 5,
            'terms' => 'Por cada $20 de compra recibes 1 cupón. El sorteo se realiza en vivo. Aplican términos y condiciones.',
            'collageUrl' => '',
        ]);

        $cats = [];
        foreach ([['relojes', 'Relojes'], ['perfumes', 'Perfumes'], ['tecnologia', 'Tecnología']] as $i => [$slug, $name]) {
            $cats[$slug] = Category::create(['name' => $name, 'order' => $i + 1, 'active' => true])->id;
        }

        $P = fn (array $o) => array_merge(['active' => true, 'is_new' => false, 'discount' => 0, 'stock' => 1, 'gender' => 'unisex', 'description' => '', 'price' => 0], $o);
        $w = fn (...$a) => $this->svg('watch', ...$a);
        $b = fn (...$a) => $this->svg('bottle', ...$a);
        $g = fn (...$a) => $this->svg('gadget', ...$a);

        $defs = [
            'p1' => $P(['name' => 'Marea Abisal - 44mm. Plateado', 'brand' => 'NORDHAVEN', 'category_id' => $cats['relojes'], 'model' => 'Marea', 'gender' => 'hombre', 'sku' => '10150', 'price' => 100, 'stock' => 1, 'is_new' => true, 'order' => 1, 'images' => [$w('#c7c7c7', '#1e3a8a'), $w('#c7c7c7', '#0f172a', '#e7e5e4'), $w('#d4d4d4', '#1d4ed8', '#fafaf9')], 'description' => 'Reloj de buceo con bisel giratorio, cristal mineral y resistencia al agua de 200 m. Incluye caja y garantía.']),
            'p2' => $P(['name' => 'Marea Abisal - 44mm. Dorado', 'brand' => 'NORDHAVEN', 'category_id' => $cats['relojes'], 'model' => 'Marea', 'gender' => 'hombre', 'sku' => '10152', 'price' => 110, 'stock' => 2, 'is_new' => true, 'order' => 2, 'images' => [$w('#d4a72c', '#111827'), $w('#d4a72c', '#1f2937', '#e7e5e4')]]),
            'p3' => $P(['name' => 'Piloto Montecarlo - 50mm. Negro', 'brand' => 'NORDHAVEN', 'category_id' => $cats['relojes'], 'model' => 'Piloto', 'gender' => 'hombre', 'sku' => '19850', 'price' => 110, 'discount' => 10, 'stock' => 1, 'is_new' => true, 'order' => 3, 'images' => [$w('#27272a', '#0a0a0a'), $w('#3f3f46', '#18181b', '#e7e5e4')]]),
            'p4' => $P(['name' => 'Clásico Horafonte - 40mm. Plateado', 'brand' => 'VELMONT', 'category_id' => $cats['relojes'], 'model' => 'Clásico', 'gender' => 'mujer', 'sku' => '13934', 'price' => 100, 'stock' => 1, 'order' => 4, 'images' => [$w('#d6d3d1', '#f5f5f4'), $w('#d6d3d1', '#e7e5e4', '#fafaf9')]]),
            'p5' => $P(['name' => 'Buzo Vectide - 42mm. Plateado', 'brand' => 'VELMONT', 'category_id' => $cats['relojes'], 'model' => 'Buzo', 'gender' => 'unisex', 'sku' => '10893', 'price' => 100, 'discount' => 10, 'stock' => 1, 'is_new' => true, 'order' => 5, 'images' => [$w('#c7c7c7', '#065f46')]]),
            'p6' => $P(['name' => 'Velocidad Ignición - 50mm. Acero', 'brand' => 'NORDHAVEN', 'category_id' => $cats['relojes'], 'model' => 'Velocidad', 'gender' => 'hombre', 'sku' => '19124', 'price' => 140, 'stock' => 1, 'order' => 6, 'images' => [$w('#a8a29e', '#7f1d1d'), $w('#a8a29e', '#991b1b', '#e7e5e4')]]),
            'p7' => $P(['name' => 'Rayo Valkir - 52mm. Acero', 'brand' => 'NORDHAVEN', 'category_id' => $cats['relojes'], 'model' => 'Rayo', 'gender' => 'hombre', 'sku' => '19796', 'price' => 140, 'stock' => 0, 'order' => 7, 'images' => [$w('#a1a1aa', '#1c1917')]]),
            'p8' => $P(['name' => 'Atlas EDP', 'brand' => 'AMBRENA', 'category_id' => $cats['perfumes'], 'model' => 'Decants', 'gender' => 'hombre', 'sku' => '629036-D', 'size' => '55 ml', 'is_new' => true, 'order' => 8, 'images' => [$b('#0f766e', '#111827')], 'variants' => [['label' => '5ML', 'price' => 9], ['label' => '10ML', 'price' => 18]], 'description' => 'Decant (fraccionado) del perfume original en atomizador de vidrio.']),
            'p9' => $P(['name' => 'Llama Intensa EDP', 'brand' => 'CASA VERONE', 'category_id' => $cats['perfumes'], 'model' => 'Decants', 'gender' => 'hombre', 'sku' => '801100-D', 'size' => '100 ml', 'is_new' => true, 'order' => 9, 'images' => [$b('#b91c1c', '#1c1917')], 'variants' => [['label' => '5ML', 'price' => 7], ['label' => '10ML', 'price' => 13]]]),
            'p10' => $P(['name' => 'Oro Fakhar EDP', 'brand' => 'AMBRENA', 'category_id' => $cats['perfumes'], 'model' => 'Sellados', 'gender' => 'unisex', 'sku' => '629036593', 'price' => 60, 'stock' => 3, 'order' => 10, 'images' => [$b('#ca8a04', '#78350f')], 'notes' => 'Dulce, ambarado, intenso']),
            'p11' => $P(['name' => 'Yara Rosa EDP', 'brand' => 'AMBRENA', 'category_id' => $cats['perfumes'], 'model' => 'Sellados', 'gender' => 'mujer', 'sku' => '629110873', 'price' => 60, 'stock' => 4, 'order' => 11, 'images' => [$b('#f472b6', '#be185d')], 'notes' => 'Dulce, cremoso, tropical']),
            'p12' => $P(['name' => 'Yara Rosa EDP (decant)', 'brand' => 'AMBRENA', 'category_id' => $cats['perfumes'], 'model' => 'Decants', 'gender' => 'mujer', 'sku' => '629110873-D', 'size' => '95 ml', 'order' => 12, 'images' => [$b('#f9a8d4', '#be185d')], 'variants' => [['label' => '5ML', 'price' => 5], ['label' => '10ML', 'price' => 9]], 'notes' => 'Dulce, cremoso, tropical']),
            'p13' => $P(['name' => 'Odisea Blanca EDP', 'brand' => 'ARMONÍA', 'category_id' => $cats['perfumes'], 'model' => 'Decants', 'gender' => 'hombre', 'sku' => '629401-D', 'size' => '200 ml', 'order' => 13, 'images' => [$b('#e5e7eb', '#d4a72c')], 'variants' => [['label' => '5ML', 'price' => 5], ['label' => '10ML', 'price' => 8]]]),
            'p14' => $P(['name' => 'Audífonos Inalámbricos Pro', 'brand' => 'SONIQ', 'category_id' => $cats['tecnologia'], 'model' => 'Audio', 'gender' => 'unisex', 'sku' => 'SQ-200', 'price' => 45, 'discount' => 15, 'stock' => 6, 'is_new' => true, 'order' => 14, 'images' => [$g('#e7e5e4', '#fafaf9')]]),
            'p15' => $P(['name' => 'Smartwatch Fit 3', 'brand' => 'SONIQ', 'category_id' => $cats['tecnologia'], 'model' => 'Wearables', 'gender' => 'unisex', 'sku' => 'SQ-FIT3', 'price' => 70, 'stock' => 3, 'order' => 15, 'images' => [$g('#18181b', '#e7e5e4')]]),
            'p16' => $P(['name' => 'Cargador Rápido 65W', 'brand' => 'SONIQ', 'category_id' => $cats['tecnologia'], 'model' => 'Accesorios', 'gender' => 'unisex', 'sku' => 'SQ-65W', 'price' => 25, 'stock' => 10, 'order' => 16, 'images' => [$g('#fafaf9', '#d6d3d1')]]),
        ];
        $products = [];
        foreach ($defs as $key => $data) {
            $products[$key] = Product::create($data);
        }

        Banner::create(['image_url' => $this->banner('b1', 'GRAN SORTEO', 'Por cada $20 recibe 1 cupón', '#7f1d1d', '#1c1917'), 'link' => '', 'active' => true, 'order' => 1]);
        Banner::create(['image_url' => $this->banner('b2', 'NUEVOS RELOJES', 'Colección de temporada', '#0f172a', '#334155'), 'link' => '', 'active' => true, 'order' => 2]);

        foreach ([
            ['Andrea M.', 'Manta', 5, 'Llegó rapidísimo y el reloj es tal cual las fotos. Muy recomendados.', true, 6],
            ['Carlos P.', 'Quito', 5, 'Compré dos decants para probar y la fijación es excelente.', true, 12],
            ['Lucía R.', 'Guayaquil', 4, 'Buena atención por WhatsApp, el envío tardó un día más de lo esperado.', true, 20],
            ['Pedro V.', 'Cuenca', 5, 'Excelente perfume, volveré a comprar.', false, 1],
        ] as [$name, $city, $rating, $comment, $approved, $days]) {
            Review::create(['name' => $name, 'city' => $city, 'rating' => $rating, 'comment' => $comment, 'photos' => [], 'approved' => $approved, 'created_at' => now()->subDays($days)]);
        }

        $mk = function (int $daysAgo, array $lines, string $status, string $name, string $city) use ($products) {
            $items = array_map(function ($l) use ($products) {
                [$key, $qty] = $l;
                $label = $l[2] ?? null;
                $p = $products[$key];
                $price = $label ? collect($p->variants)->firstWhere('label', $label)['price'] : $p->finalPrice();

                return ['productId' => $p->id, 'name' => $p->name, 'brand' => $p->brand, 'sku' => $p->sku, 'variant' => $label, 'price' => (float) $price, 'qty' => $qty];
            }, $lines);
            $total = array_sum(array_map(fn ($i) => $i['price'] * $i['qty'], $items));
            Order::create([
                'items' => $items, 'total' => $total, 'status' => $status,
                'customer_name' => $name, 'customer_phone' => '0991234567', 'customer_city' => $city, 'customer_notes' => '',
                'stock_applied' => $status !== 'nuevo', 'coupons' => (int) floor($total / 20),
                'created_at' => now()->subDays($daysAgo),
            ]);
        };
        $mk(1, [['p1', 1], ['p8', 1, '10ML']], 'nuevo', 'María López', 'Portoviejo');
        $mk(3, [['p10', 1]], 'confirmado', 'Jorge Andrade', 'Manta');
        $mk(5, [['p3', 1], ['p14', 1]], 'enviado', 'Daniela Ruiz', 'Quito');
        $mk(9, [['p6', 1]], 'entregado', 'Luis Cedeño', 'Guayaquil');
        $mk(14, [['p11', 2]], 'entregado', 'Karla Mera', 'Chone');
        $mk(21, [['p2', 1], ['p12', 2, '5ML']], 'entregado', 'Pablo Zambrano', 'Portoviejo');
        $mk(26, [['p15', 1]], 'cancelado', 'Ana Vera', 'Cuenca');
    }

    /* ---------- Ilustraciones SVG guardadas en public/uploads/seed ---------- */

    private function write(string $body, string $viewBox = '0 0 400 400'): string
    {
        $svg = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="'.$viewBox.'">'.$body.'</svg>';
        $path = 'seed/'.substr(md5($svg), 0, 12).'.svg';
        Storage::disk('uploads')->put($path, $svg);

        return 'uploads/'.$path;
    }

    private function svg(string $kind, string $a, string $b, string $bg = '#f5f5f4'): string
    {
        $body = match ($kind) {
            'watch' => "<rect x='165' y='20' width='70' height='110' rx='14' fill='$a' opacity='.85'/>
                <rect x='165' y='270' width='70' height='110' rx='14' fill='$a' opacity='.85'/>
                <circle cx='200' cy='200' r='98' fill='$a'/><circle cx='200' cy='200' r='80' fill='$b'/>
                <circle cx='200' cy='200' r='80' fill='none' stroke='#fff' stroke-opacity='.25' stroke-width='2' stroke-dasharray='2 12'/>
                <rect x='197' y='140' width='6' height='64' rx='3' fill='#fff'/>
                <rect x='197' y='196' width='50' height='6' rx='3' fill='#fff' transform='rotate(35 200 200)'/>
                <circle cx='200' cy='200' r='7' fill='$a'/><rect x='296' y='188' width='16' height='24' rx='4' fill='$a'/>",
            'bottle' => "<rect x='172' y='70' width='56' height='46' rx='8' fill='$b'/>
                <rect x='186' y='112' width='28' height='22' fill='$b' opacity='.8'/>
                <rect x='110' y='130' width='180' height='220' rx='34' fill='$a' opacity='.9'/>
                <rect x='128' y='148' width='40' height='180' rx='18' fill='#fff' opacity='.25'/>
                <rect x='150' y='225' width='100' height='44' rx='6' fill='#fff' opacity='.85'/>",
            'gadget' => "<rect x='120' y='60' width='160' height='280' rx='30' fill='$a'/>
                <rect x='134' y='80' width='132' height='230' rx='18' fill='#0c0a09' opacity='.85'/>
                <circle cx='200' cy='325' r='6' fill='#fff' opacity='.6'/>",
        };
        // Para 'gadget' el segundo color es el fondo
        if ($kind === 'gadget') {
            $bg = $b;
        }

        return $this->write("<rect width='400' height='400' fill='$bg'/>".$body);
    }

    private function banner(string $id, string $title, string $sub, string $c1, string $c2): string
    {
        $title = htmlspecialchars($title);
        $sub = htmlspecialchars($sub);

        return $this->write("<defs><linearGradient id='g' x1='0' y1='0' x2='1' y2='1'><stop offset='0' stop-color='$c1'/><stop offset='1' stop-color='$c2'/></linearGradient></defs>
            <rect width='800' height='1000' fill='url(#g)'/>
            <circle cx='650' cy='180' r='220' fill='#fff' opacity='.06'/><circle cx='120' cy='860' r='260' fill='#fff' opacity='.05'/>
            <text x='400' y='430' text-anchor='middle' font-family='Arial Black,Arial' font-size='78' fill='#fff'>$title</text>
            <text x='400' y='520' text-anchor='middle' font-family='Arial' font-size='34' fill='#fff' opacity='.85'>$sub</text>
            <rect x='250' y='600' width='300' height='70' rx='35' fill='#fff'/>
            <text x='400' y='646' text-anchor='middle' font-family='Arial' font-weight='bold' font-size='26' fill='$c2'>VER CATÁLOGO</text>", '0 0 800 1000');
    }
}
