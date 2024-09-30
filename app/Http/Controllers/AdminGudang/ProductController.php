<?php

namespace App\Http\Controllers\AdminGudang;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //data dummy
        $products = collect([
            [
                'id' => 1,
                'imgProduct' => '1.png',
                'name' => 'Galon',
                'collection' => 'Peralatan Rumah',
                'slug' => 'galon',
                'supplier' => 'Rendi Pangalila',
                'imgProfile' => '5.png',
                'stock' => 10,
                'price' => 230000
            ],
            [
                'id' => 2,
                'imgProduct' => '6.png',
                'name' => 'Mouse',
                'collection' => 'Elektronik',
                'slug' => 'mouse',
                'supplier' => 'Ayu tingting',
                'imgProfile' => '1.png',
                'stock' => 5,
                'price' => 12000
            ],
            [
                'id' => 3,
                'imgProduct' => '1.png',
                'name' => 'Meja Gaming',
                'collection' => 'Elektronik',
                'slug' => 'meja-gaming',
                'supplier' => 'Reza Arab',
                'imgProfile' => '6.png',
                'stock' => 20,
                'price' => 400000
            ],
            [
                'id' => 4,
                'imgProduct' => '7.png',
                'name' => 'Keyboard',
                'collection' => 'Elektronik',
                'slug' => 'keyboard',
                'supplier' => 'Dedy Core',
                'imgProfile' => '1.png',
                'stock' => 15,
                'price' => 30000
            ],
            [
                'id' => 5,
                'imgProduct' => '5.png',
                'name' => 'Motor NMax',
                'collection' => 'Otomotif',
                'slug' => 'motor-nmax',
                'supplier' => 'Reza Arab',
                'imgProfile' => '6.png',
                'stock' => 10,
                'price' => 200000
            ],
        ])->map(fn($product) => (object) $product);

        // koleksi dummy
        $collections = collect([
            [
                'id' => 1,
                'name' => 'Elektronik',
            ],
            [
                'id' => 2,
                'name' => 'Peralatan Rumah'
            ],
            [
                'id' => 3,
                'name' => 'Otomotif'
            ]
        ])->map(fn($collection) => (object) $collection);

        // pemasok dummy
        $suppliers = collect([
            [
                'id' => 1,
                'name' => 'Ayu Tingting'
            ],
            [
                'id' => 2,
                'name' => 'Reza Arab'
            ],
            [
                'id' => 3,
                'name' => 'Dedy Core'
            ],
            [
                'id' => 4,
                'name' => 'Rendi Pangalila'
            ]
        ])->map(fn($supplier) => (object) $supplier);

        return view('admin-gudang.product.index', [
            'products' => $products,
            'collections' => $collections,
            'suppliers' => $suppliers
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // koleksi dummy
        $collections = collect([
            [
                'id' => 1,
                'name' => 'Elektronik',
            ],
            [
                'id' => 2,
                'name' => 'Peralatan Rumah'
            ],
            [
                'id' => 3,
                'name' => 'Otomotif'
            ]
        ])->map(fn($collection) => (object) $collection);

        // pemasok dummy
        $suppliers = collect([
            [
                'id' => 1,
                'name' => 'Ayu Tingting'
            ],
            [
                'id' => 2,
                'name' => 'Reza Arab'
            ],
            [
                'id' => 3,
                'name' => 'Dedy Core'
            ],
            [
                'id' => 4,
                'name' => 'Rendi Pangalila'
            ]
        ])->map(fn($supplier) => (object) $supplier);

        return view('admin-gudang.product.create', [
            'collections' => $collections,
            'suppliers' => $suppliers
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // return redirect()->route('product.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $product = $product = [
            'id' => 1,
            'images' => [
                [
                    'id' => 1,
                    'path' => 'avatars/1.png'
                ],

                [
                    'id' => 2,
                    'path' => 'avatars/5.png'
                ],
                [
                    'id' => 3,
                    'path' => 'avatars/6.png'
                ],
                [
                    'id' => 4,
                    'path' => 'avatars/7.png'
                ],
                [
                    'id' => 5,
                    'path' => 'elements/1.jpg'
                ],
                [
                    'id' => 6,
                    'path' => 'elements/2.jpg'
                ],
                [
                    'id' => 7,
                    'path' => 'elements/3.jpg'
                ]

            ],
            'video' => 'videos/example.mp4',
            'name' => 'Galon',
            'collection' => 'Peralatan Rumah',
            'slug' => 'galon',
            'supplier' => 'Rendi Pangalila',
            'stock_minimum' => null,
            'stock' => null,
            'selling_price' => null,
            'purchase_price' => null,
            'barcode' => 'BMC12324',
            'description' => '<p><strong>ini title</strong></p><p><em>testing saja</em></p><p>abcdefghijklmnopqrstuvwxyz</p>',
            'isVariant' => true,
            'variants' => [
                [
                    'id' => 1,
                    'name' => 'S',
                    'selling_price' => 20000,
                    'purchase_price' => 10000,
                    'stock' => 10,
                    'code_product' => 'BMC42498'
                ],
                [
                    'id' => 2,
                    'name' => 'M',
                    'selling_price' => 20000,
                    'purchase_price' => 10000,
                    'stock' => 10,
                    'code_product' => 'BMC434345'
                ],
                [
                    'id' => 3,
                    'name' => 'L',
                    'selling_price' => 20000,
                    'purchase_price' => 10000,
                    'stock' => 10,
                    'code_product' => 'BMC12324'
                ],
            ],
            'width' => 15,
            'height' => 12,
            'weight' => 10,
            'length' => 10
        ];
        return view('admin-gudang.product.show', [
            'product' => (object) $product // Mengonversi array menjadi objek
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $slug)
    {
        // koleksi dummy
        $collections = collect([
            [
                'id' => 1,
                'name' => 'Elektronik',
            ],
            [
                'id' => 2,
                'name' => 'Peralatan Rumah'
            ],
            [
                'id' => 3,
                'name' => 'Otomotif'
            ]
        ])->map(fn($collection) => (object) $collection);

        // pemasok dummy
        $suppliers = collect([
            [
                'id' => 1,
                'name' => 'Ayu Tingting'
            ],
            [
                'id' => 2,
                'name' => 'Reza Arab'
            ],
            [
                'id' => 3,
                'name' => 'Dedy Core'
            ],
            [
                'id' => 4,
                'name' => 'Rendi Pangalila'
            ]
        ])->map(fn($supplier) => (object) $supplier);

        return view('admin-gudang.product.edit', [

            'suppliers' => $suppliers,
            'collections' => $collections
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $slug)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $slug) {}
}
