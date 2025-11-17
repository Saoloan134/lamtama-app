<?php

namespace Database\Seeders;

use App\Models\Coffin;
use Illuminate\Database\Seeder;

class CoffinSeeder extends Seeder
{
    public function run(): void
    {
        // Delete existing coffins to avoid foreign key issues
        Coffin::query()->delete();

        // Peti Jenazah from PDF - Dewasa (Adult)
        Coffin::create([
            'name' => 'GLORIA',
            'description' => "Kayu Meranti - Ukuran: P 200 × L 58 × T 38\n- 1 pasang sarung tangan\n- 1 pasang kaos kaki\n- 2,5 m kain tile\n- 4 pcs paku pancing\n- 1 pcs salib tanam\n- Free Paket Duka\n- Penambahan biaya pemakaman Gandus: Rp. 200.000",
            'price' => 1300000,
        ]);

        Coffin::create([
            'name' => 'MORIA LIGNA',
            'description' => "Kayu Meranti - Ukuran: P 195 × L 63 × T 45\n- Sarung tangan & kaos kaki\n- 6 botol minyak Vycaris\n- 1 dus bunga tabur jumbo\n- 1 keranjang bunga tabur\n- 2,5 m kain tile\n- 5 paku salib\n- 1 salib pemakaman\n- 1 unit mobil jenazah",
            'price' => 2550000, // average of 2.400.000 – 2.700.000
        ]);

        Coffin::create([
            'name' => 'CANA PERJAMUAN',
            'description' => "Kayu Meranti - Ukuran: P 200 × L 63 × T 45\n- Sarung tangan & kaos kaki\n- 6 botol minyak Vycaris\n- 1 dus bunga tabur jumbo\n- 1 keranjang bunga tabur\n- 2,5 m kain tile\n- 5 paku salib\n- 1 salib pemakaman\n- 1 unit mobil jenazah",
            'price' => 3500000,
        ]);

        Coffin::create([
            'name' => 'CANA DELAPAN DEWA',
            'description' => "Kayu Meranti - Ukuran: P 200 × L 63 × T 45\nTambahan: kaca, sisir, kipas\n- Sarung tangan & kaos kaki\n- 6 botol minyak Vycaris\n- 1 dus bunga tabur jumbo\n- 1 keranjang bunga tabur\n- 2,5 m kain tile\n- 5 paku salib\n- 1 salib pemakaman\n- 1 unit mobil jenazah",
            'price' => 3400000,
        ]);

        Coffin::create([
            'name' => 'GRAND CANA PERJAMUAN BINGKAI',
            'description' => "Kayu Meranti\n- Desain bingkai eksklusif\n- Sarung tangan & kaos kaki\n- 6 botol minyak Vycaris\n- 1 dus bunga tabur jumbo\n- 1 keranjang bunga tabur\n- 2,5 m kain tile\n- 5 paku salib\n- 1 salib pemakaman\n- 1 unit mobil jenazah",
            'price' => 4000000,
        ]);

        Coffin::create([
            'name' => 'ZENIX PERJAMUAN UKIR',
            'description' => "Kayu Meranti - Ukuran: P 196 × L 55 × T 45\n- Desain ukiran mewah\n- Sarung tangan & kaos kaki\n- 6 botol minyak Vycaris\n- 1 dus bunga tabur jumbo\n- 1 keranjang bunga tabur\n- 2,5 m kain tile\n- 5 paku salib\n- 1 salib pemakaman\n- 1 unit mobil jenazah",
            'price' => 6000000,
        ]);

        Coffin::create([
            'name' => 'MUMI PERJAMUAN BINGKAI',
            'description' => "Kayu Meranti\n- Desain mumi dengan bingkai\n- Sarung tangan & kaos kaki\n- 6 botol minyak Vycaris\n- 1 dus bunga tabur jumbo\n- 1 keranjang bunga tabur\n- 2,5 m kain tile\n- 5 paku salib\n- 1 salib pemakaman\n- 1 unit mobil jenazah",
            'price' => 6000000,
        ]);

        Coffin::create([
            'name' => 'NEW OXFORD',
            'description' => "Kayu Meranti\n- Desain Oxford modern\n- Sarung tangan & kaos kaki\n- 6 botol minyak Vycaris\n- 1 dus bunga tabur jumbo\n- 1 keranjang bunga tabur\n- 2,5 m kain tile\n- 5 paku salib\n- 1 salib pemakaman\n- 1 unit mobil jenazah",
            'price' => 7000000,
        ]);

        Coffin::create([
            'name' => 'NEW OXFORD KACA',
            'description' => "Kayu Meranti - Dengan kaca tampilan\n- Desain Oxford dengan kaca\n- Sarung tangan & kaos kaki\n- 6 botol minyak Vycaris\n- 1 dus bunga tabur jumbo\n- 1 keranjang bunga tabur\n- 2,5 m kain tile\n- 5 paku salib\n- 1 salib pemakaman\n- 1 unit mobil jenazah",
            'price' => 7700000,
        ]);

        Coffin::create([
            'name' => 'UKIRAN / GORGA BATAK',
            'description' => "Kayu Meranti\n- Desain ukiran Batak tradisional\n- Sarung tangan & kaos kaki\n- 6 botol minyak Vycaris\n- 1 dus bunga tabur jumbo\n- 1 keranjang bunga tabur\n- 2,5 m kain tile\n- 5 paku salib\n- 1 salib pemakaman\n- 1 unit mobil jenazah",
            'price' => 8000000,
        ]);

        Coffin::create([
            'name' => 'GOLO MORI PERJAMUAN UKIR (A)',
            'description' => "Kayu Meranti\n- Desain Golo Mori dengan ukiran (Varian A)\n- Sarung tangan & kaos kaki\n- 6 botol minyak Vycaris\n- 1 dus bunga tabur jumbo\n- 1 keranjang bunga tabur\n- 2,5 m kain tile\n- 5 paku salib\n- 1 salib pemakaman\n- 1 unit mobil jenazah",
            'price' => 8000000,
        ]);

        Coffin::create([
            'name' => 'GOLO MORI PERJAMUAN UKIR (B)',
            'description' => "Kayu Meranti\n- Desain Golo Mori dengan ukiran (Varian B)\n- Sarung tangan & kaos kaki\n- 6 botol minyak Vycaris\n- 1 dus bunga tabur jumbo\n- 1 keranjang bunga tabur\n- 2,5 m kain tile\n- 5 paku salib\n- 1 salib pemakaman\n- 1 unit mobil jenazah",
            'price' => 8000000,
        ]);

        Coffin::create([
            'name' => 'SAN DIEGO PERJAMUAN UKIR (A)',
            'description' => "Kayu Meranti\n- Desain San Diego dengan ukiran (Varian A)\n- Sarung tangan & kaos kaki\n- 6 botol minyak Vycaris\n- 1 dus bunga tabur jumbo\n- 1 keranjang bunga tabur\n- 2,5 m kain tile\n- 5 paku salib\n- 1 salib pemakaman\n- 1 unit mobil jenazah",
            'price' => 10000000,
        ]);

        Coffin::create([
            'name' => 'SAN DIEGO PERJAMUAN UKIR (B)',
            'description' => "Kayu Meranti\n- Desain San Diego dengan ukiran (Varian B)\n- Sarung tangan & kaos kaki\n- 6 botol minyak Vycaris\n- 1 dus bunga tabur jumbo\n- 1 keranjang bunga tabur\n- 2,5 m kain tile\n- 5 paku salib\n- 1 salib pemakaman\n- 1 unit mobil jenazah",
            'price' => 10000000,
        ]);

        Coffin::create([
            'name' => 'MONTANA LOTUS',
            'description' => "Kayu Meranti\n- Desain Montana Lotus premium\n- Sarung tangan & kaos kaki\n- 6 botol minyak Vycaris\n- 1 dus bunga tabur jumbo\n- 1 keranjang bunga tabur\n- 2,5 m kain tile\n- 5 paku salib\n- 1 salib pemakaman\n- 1 unit mobil jenazah",
            'price' => 10000000,
        ]);

        Coffin::create([
            'name' => 'ULTIMATE MONTANA LOTUS KACA',
            'description' => "Kayu Meranti - Dengan kaca tampilan\n- Desain Montana Lotus ultimate dengan kaca\n- Sarung tangan & kaos kaki\n- 6 botol minyak Vycaris\n- 1 dus bunga tabur jumbo\n- 1 keranjang bunga tabur\n- 2,5 m kain tile\n- 5 paku salib\n- 1 salib pemakaman\n- 1 unit mobil jenazah",
            'price' => 11000000,
        ]);

        Coffin::create([
            'name' => 'EVEREST PERJAMUAN UKIR KACA',
            'description' => "Kayu Meranti - Dengan kaca tampilan\n- Desain Everest eksklusif dengan kaca\n- Sarung tangan & kaos kaki\n- 6 botol minyak Vycaris\n- 1 dus bunga tabur jumbo\n- 1 keranjang bunga tabur\n- 2,5 m kain tile\n- 5 paku salib\n- 1 salib pemakaman\n- 1 unit mobil jenazah",
            'price' => 13000000,
        ]);

        // Peti Jenazah Anak (Petite Sizes)
        Coffin::create([
            'name' => 'KALVARI 70',
            'description' => "Peti Jenazah Anak (Petite Size)\nUkuran: P 70 × L 35 × T 25 cm\n- Material berkualitas\n- Desain khusus untuk anak-anak",
            'price' => 1000000,
        ]);

        Coffin::create([
            'name' => 'KALVARI 100',
            'description' => "Peti Jenazah Anak (Petite Size)\nUkuran: P 100 × L 38 × T 25 cm\n- Material berkualitas\n- Desain khusus untuk anak-anak",
            'price' => 1300000,
        ]);

        Coffin::create([
            'name' => 'KALVARI 125',
            'description' => "Peti Jenazah Anak (Petite Size)\nUkuran: P 125 × L 43 × T 30 cm\n- Material berkualitas\n- Desain khusus untuk anak-anak",
            'price' => 1600000,
        ]);

        Coffin::create([
            'name' => 'KALVARI 150',
            'description' => "Peti Jenazah Anak (Petite Size)\nUkuran: P 150 × L 46 × T 34 cm\n- Material berkualitas\n- Desain khusus untuk anak-anak",
            'price' => 1900000,
        ]);

        Coffin::create([
            'name' => 'KALVARI 175',
            'description' => "Peti Jenazah Anak (Petite Size)\nUkuran: P 175 × L 58 × T 30 cm\n- Material berkualitas\n- Desain khusus untuk anak-anak",
            'price' => 2200000,
        ]);

        Coffin::create([
            'name' => 'KALVARI PERJAMUAN',
            'description' => "Peti Jenazah Anak Premium (Petite Size)\n- Desain mewah khusus anak-anak\n- Bonus lengkap seperti peti dewasa\n- 1 pasang sarung tangan\n- 1 pasang kaos kaki\n- 2,5 m kain tile\n- 4 paku pancing\n- 1 salib tanam",
            'price' => 1800000, // average of 1.200.000 – 2.400.000
        ]);
    }
}
