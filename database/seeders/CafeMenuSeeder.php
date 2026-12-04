<?php

namespace Database\Seeders;

use App\Models\CafeMenu;
use Illuminate\Database\Seeder;

class CafeMenuSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $menus = [
            [
                'name' => 'Bakmi Nyemek',
                'category' => 'food',
                'description' => 'Bakmi gurih berkuah kental dengan telur, sayuran segar, dan suwiran ayam.',
                'price' => 23000,
                'image' => 'images/menus/menu-bakmi.webp',
                'is_best_seller' => true,
                'is_active' => true,
                'order' => 1,
            ],
            [
                'name' => 'Barbeque Paket 1 (2 Org)',
                'category' => 'food',
                'description' => 'Paket bakar-bakaran lengkap untuk 2 orang dengan aneka daging lezat dan saus barbekyu spesial.',
                'price' => 65000,
                'image' => 'images/menus/menu-bakaran.webp',
                'is_best_seller' => true,
                'is_active' => true,
                'order' => 2,
            ],
            [
                'name' => 'Nasi Goreng Magelangan',
                'category' => 'food',
                'description' => 'Nasi goreng campur mie khas Magelangan bumbu sedap, lengkap dengan telur dan kerupuk.',
                'price' => 24000,
                'image' => 'images/menus/menu-nasi-goreng.jpeg',
                'is_best_seller' => true,
                'is_active' => true,
                'order' => 3,
            ],
            [
                'name' => 'Iga Bakar',
                'category' => 'food',
                'description' => 'Iga sapi pilihan yang empuk dengan olesan bumbu bakar manis gurih meresap sempurna.',
                'price' => 57000,
                'image' => 'images/menus/iga-bakar.webp',
                'is_best_seller' => true,
                'is_active' => true,
                'order' => 4,
            ],
            [
                'name' => 'Nasi Ayam Goreng',
                'category' => 'food',
                'description' => 'Paket nasi dengan ayam goreng gurih berempah, disajikan bersama lalapan dan sambal mantap.',
                'price' => 22000,
                'image' => 'images/menus/menu-ayam-goreng.webp',
                'is_best_seller' => true,
                'is_active' => true,
                'order' => 5,
            ],
            [
                'name' => 'Chiken Katsu',
                'category' => 'food',
                'description' => 'Fillet dada ayam renyah berbalut tepung krispi dengan saus gurih pendamping.',
                'price' => 22000,
                'image' => 'images/menus/menu-chiken-katsu.webp',
                'is_best_seller' => true,
                'is_active' => true,
                'order' => 6,
            ],
            [
                'name' => 'Creamy Milk Coffee',
                'category' => 'coffee',
                'description' => 'Kopi dengan milk yang tebal dan creamy.',
                'price' => 15000,
                'image' => 'images/menus/kopi-mruyung.webp',
                'is_best_seller' => false,
                'is_active' => true,
                'order' => 7,
            ],
            [
                'name' => 'Udang Tepung',
                'category' => 'snack',
                'description' => 'Udang tepung rasa gurih dan renyah dimulut.',
                'price' => 35000,
                'image' => 'images/menus/ayam-tepung-pedas-2.webp',
                'is_best_seller' => false,
                'is_active' => true,
                'order' => 8,
            ],
            [
                'name' => 'Krengsengan',
                'category' => 'food',
                'description' => 'Krengsengan toping ayam melimpah dan kuah nyemek.',
                'price' => 20000,
                'image' => 'images/menus/menu-ayam-asam-pedas.webp',
                'is_best_seller' => false,
                'is_active' => true,
                'order' => 9,
            ],
            [
                'name' => 'Ayam Saus Tiram',
                'category' => 'food',
                'description' => 'Paket ayam saus tiram rasa asam manis dan gurih.',
                'price' => 18000,
                'image' => 'images/menus/menu-ayam-kecap.webp',
                'is_best_seller' => false,
                'is_active' => true,
                'order' => 10,
            ],
            [
                'name' => 'Beef Burger',
                'category' => 'snack',
                'description' => 'Hamburger dengan daging sapi yang tebal dan sayuran.',
                'price' => 17500,
                'image' => 'images/menus/menu-hamburger.webp',
                'is_best_seller' => false,
                'is_active' => true,
                'order' => 11,
            ],
            [
                'name' => 'Loaf with Smoke Beef & Melted Cheese',
                'category' => 'snack',
                'description' => 'Roti dengan toping keju yang meleleh dan daging sapi asap.',
                'price' => 25000,
                'image' => 'images/menus/menu-roti-bakar.jpeg',
                'is_best_seller' => false,
                'is_active' => true,
                'order' => 12,
            ],
        ];

        foreach ($menus as $menu) {
            CafeMenu::firstOrCreate(
                ['name' => $menu['name']],
                $menu
            );
        }
    }
}
