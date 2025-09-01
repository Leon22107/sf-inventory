<?php

namespace App\Http\Controllers\Main;

use App\Http\Controllers\Controller;
use App\Models\composition;
use App\Models\Item;
use App\Models\partners;
use App\Models\production;
use App\Models\transactions;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class MainController extends Controller
{
    public function dashboard(){
        $totalMaterials = Item::where('type', 'material')->count();
        $totalProducts = Item::where('type', 'product')->count();
        $totalItem = $totalMaterials + $totalProducts;
        $recentTransactions = Transactions::with('partner')
        ->whereMonth('date', Carbon::now()->month)
        ->whereYear('date', Carbon::now()->year)
        ->orderByDesc('date')
        ->limit(10) 
        ->get();
        $totalTransactions = $recentTransactions->count();
        $recentProductions =  Production::whereBetween('date', [
            Carbon::now()->subDays(7)->startOfDay(), 
            Carbon::yesterday()->endOfDay()
        ])->count();

        $lowStockItem = Item::whereColumn('current', '<=', 'minimal')
            ->select('name', 'sku', 'current', 'minimal', 'type')
            ->get();

        $lowStockCount = $lowStockItem->count();

        return view('pages.dashboard', [
            'lowStockItems' => $lowStockItem,
            'totalItems' => $totalItem,
            'totalMaterials' => $totalMaterials,
            'totalProducts' => $totalProducts,
            'lowStockCount' => $lowStockCount,
            'totaltransaction' => $totalTransactions,
            'recentTransactions' => $recentTransactions,
            'recentproduction' => $recentProductions,
        ]);
    }

    public function viewstock(){
        $stock = Item::where('type', 'material')->get();

        return view('pages.inventory.materialstock', ["stock" => $stock]);
    }

    public function viewproduct(){
        $stock = Item::where('type', 'product')
            ->select('*')->get();
        return view('pages.inventory.productview', ["stock" => $stock]);
    }

    public function productdetail($id){
        $detail = Item::where('id', $id)
            ->firstOrFail();
        $data = $detail->materials;
        

        return view('pages.inventory.productdetail', ["detail" => $detail, "composition" => $data]);
    }

    public function productComposition($id){
        $detail = Item::where('id', $id)
            ->firstOrFail();
        
        $materials = Item::where('type', 'material')->get();

        return view('pages.inventory.editcompositions', ["detail" => $detail,  "materials" => $materials]);
    }

    public function addComposition($id)
    {
        $detail = Item::where('id', $id)
            ->firstOrFail();
        
        $materials = Item::where('type', 'material')->get();

        $data = $detail->materials;

        return view('pages.inventory.addcompositions', ["detail" => $detail,  "materials" => $materials, "composition" => $data]);
    }

    public function storeComposition(Request $request, $id)
    {
        $request->validate([
            'material_id' => 'required|exists:items,id',
            'quantity' => 'required|numeric|min:0.01',
            'unit' => 'required|string',
        ]);

        // dd($request->all());

        Composition::create([
            'product_id' => $id,
            'material_id' => $request->material_id,
            'quantity' => $request->quantity,
            'unit' => $request->unit,
        ]);

        return redirect()->back()->with('success', 'Composition added successfully.');
    }

    public function newitem(){
        return view('pages.inventory.new');
    }

    // vendor    
    public function viewpartner(){
        $partners = partners::select(
            'partners.*',
            DB::raw('(SELECT SUM(transactions.debt) 
                    FROM transactions 
                    WHERE partners.id = transactions.partner_id 
                        AND transactions.type = \'purchase\' 
                        AND transactions.debt > transactions.credit) AS total_debt'),
            DB::raw('(SELECT SUM(transactions.credit) 
                    FROM transactions 
                    WHERE partners.id = transactions.partner_id 
                        AND transactions.type = \'sale\' 
                        AND transactions.credit > transactions.debt) AS total_credit')
        )
        ->get();

        return view('pages.bp.partner', ["partners" => $partners]);
    }

    public function partnerdetail($id){
        $detail = partners::where('id', $id)
            ->firstOrFail();
        $data = $detail->transactions;
        

        return view('pages.bp.partnerdetail', ["detail" => $detail, "transactions" => $data]);
    }

    public function partneredit(Request $request, $id){
        $partner = partners::findOrFail($id);

        $request->validate([
            'name'    => 'required|string|max:255',
            'email'   => 'nullable|email|max:255',
            'contact' => 'nullable|string|max:50',
            'address' => 'nullable|string|max:500',
        ]);

        $partner->update([
            'name'    => $request->name,
            'email'   => $request->email,
            'contact' => $request->contact,
            'address' => $request->address,
        ]);

        return back()->with('success', 'Partner updated successfully');
    }

    public function newpartner(){
        return view('pages.bp.new');
    }

    public function addnewpartner(Request $request)
    {
        $validated = $request->validate([
            'name'    => 'required|string|max:255',
            'email'   => 'nullable|email|max:255',
            'contact' => 'nullable|string|max:50',
            'address' => 'nullable|string|max:500',
        ]);

        $partner = new partners([
            'name'    => $validated['name'],
            'email'   => $validated['email'],
            'contact' => $validated['contact'],
            'address' => $validated['address'],
        ]);


        $partner->save(); 

        return redirect('/partner')->with('success', 'Partner berhasil ditambahkan!');
    }

    //
    public function addNewItem(Request $request)
    {
        $validated = $request->validate([
            'type' => 'required|in:material,product', 
            'name' => 'required|string',
            'sku' => 'required|string|unique:items,sku',
            'unit' => 'required|string',
            'minimal' => 'required|integer|min:0',
            'price' => 'required|integer|min:0',
        ]);

        $item = new Item([
            'type' => $validated['type'],
            'name' => $validated['name'],
            'sku' => $validated['sku'],
            'unit' => $validated['unit'],
            'minimal' => $validated['minimal'],
            'price' => $validated['price'],
            'start' => 0,
            'current' => 0,
        ]);

        $item->save(); 

        return redirect('/' . $validated['type'].'s')->with('success', 'Item berhasil ditambahkan!');
    }

    // compositions
    // public function updateCompositions(Request $request, $productId)
    // {
    //     $compositions = $request->input('compositions', []);
    
    //     foreach ($compositions as $comp) {
    //         if (!empty($comp['id'])) {
    //             // Update baris lama
    //             Composition::where('id', $comp['id'])->update([
    //                 'material_id' => $comp['material_id'],
    //                 'quantity' => $comp['quantity'],
    //                 'unit' => $comp['unit']
    //             ]);
    //         } else {
    //             // Tambah baris baru
    //             Composition::create([
    //                 'product_id' => $productId,
    //                 'material_id' => $comp['material_id'],
    //                 'quantity' => $comp['quantity'],
    //                 'unit' => $comp['unit']
    //             ]);
    //         }
    //     }

    //     return redirect()->back()->with('success', 'Komposisi disimpan.');
    // }


    public function updateCompositions(Request $request, $productId)
    {
        // Cek apakah request sampai ke controller

        // Bisa lihat di log Laravel
        Log::info('updateCompositions() terpanggil', [
            'product_id' => $productId,
            'data' => $request->all()
        ]);

        $compositions = $request->input('compositions', []);

        foreach ($compositions as $comp) {
            if ($comp['id'] != 'new') {
                // Update baris lama
                Composition::where('id', $comp['id'])->update([
                    'material_id' => $comp['material_id'],
                    'quantity'    => $comp['quantity'],
                    'unit'        => $comp['unit']
                ]);
            } else {
                // Tambah baris baru
                Composition::create([
                    'product_id'  => $productId,
                    'material_id' => $comp['material_id'],
                    'quantity'    => $comp['quantity'],
                    'unit'        => $comp['unit']
                ]);
            }
        }

        // Redirect kembali dengan pesan success
        return redirect()
            ->back()
            ->with('success', 'Komposisi berhasil diperbarui!');
    }


    // Hapus satu komposisi
    public function destroy($id)
    {
        DB::table('compositions')->where('id', $id)->delete();

        return response()->json(['success' => true]);
    }

    // public function addComposition(Request $request, $id)
    // {
    //     $validated = $request->validate([
    //         'material_id' => 'required|array',
    //         'material_id.*' => 'required|exists:items,id',
    //         'quantity' => 'required|array',
    //         'quantity.*' => 'required|numeric|min:0.01',
    //         'unit' => 'required|array',
    //         'unit.*' => 'required|string|max:20',
    //     ]);

    //     $data = [];

    //     for ($i = 0; $i < count($validated['material_id']); $i++) {
    //         $data[] = [
    //             'product_id' => $id,
    //             'material_id' => $validated['material_id'][$i],
    //             'quantity' => $validated['quantity'][$i],
    //             'unit' => $validated['unit'][$i],
    //             'created_at' => now(),
    //             'updated_at' => now(),
    //         ];
    //     }

    //     DB::table('compositions')->insert($data);

    //     return back()->with('success', 'Komposisi berhasil ditambahkan!');
    // }

    // Transaksi
    public function tr(Request $request)
    {
        $query = transactions::with('partner');

        // Filter by type
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        // Filter by partner
        if ($request->filled('partner_id')) {
            $query->where('partner_id', $request->partner_id);
        }

        // Urutkan berdasarkan tanggal terbaru
        $transactions = $query->orderBy('date', 'desc')->paginate(10);

        $partners = partners::orderBy('name')->get();

        return view('pages.transaction.trview', compact('transactions', 'partners'));
    }

    public function trdetail($id)
    {
        $transaction = transactions::with(['partner', 'items'])->findOrFail($id);
        return view('pages.transaction.trdetail', compact('transaction'));
    }

    public function trcreate()
    {
        return view('pages.transaction.newtr', [
            'partners' => partners::all(),
            'items' => Item::all(), // pastikan item punya kolom 'type'
        ]);
    }

    public function addtr(Request $request)
    {
        $request->validate([
            'partner_id' => 'required|exists:partners,id',
            'date' => 'required|date',
            'type' => 'required|in:purchase,sale',
            'items' => 'required|array|max:5',
        ]);

        $items = $request->input('items', []);
        $errors = [];

        foreach ($items as $index => $item) {
            if (!empty($item['item_id'])) {
                if (empty($item['qty'])) {
                    $errors["items.$index.qty"] = "Quantity is required when item is selected.";
                }
                if (empty($item['price'])) {
                    $errors["items.$index.price"] = "Price is required when item is selected.";
                }
            }
        }

        if (!empty($errors)) {
            return redirect()->back()
                ->withErrors($errors)
                ->withInput();
        }

        // Hitung total hanya dari baris yang valid
        $validItems = array_filter($items, function ($item) {
            return !empty($item['item_id']) && !empty($item['qty']) && !empty($item['price']);
        });

        $total = collect($validItems)->sum(fn($item) => $item['qty'] * $item['price']);

        $transaction = transactions::create([
            'id' => transactions::generateCustomId($request->type),
            'partner_id' => $request->partner_id,
            'type' => $request->type,
            'date' => $request->date,
            'debt' => $request->type === 'purchase' ? $total : 0,
            'credit' => $request->type === 'sale' ? $total : 0,
            'status' => 'unpaid',
        ]);

        foreach ($validItems as $item) {
            $transaction->items()->attach($item['item_id'], [
                'qty' => $item['qty'],
                'price' => $item['price'],
            ]);
        }

        return redirect()->route('transactions')->with('success', 'Transaction added.');
    }

    public function productionlist()
    {
        $productions = production::with('product')->latest()->get();
        return view('pages.production.prodlist', compact('productions'));
    }

    public function productiondetail($id)
    {
        $production = production::with(['product', 'items'])->findOrFail($id);
        return view('pages.production.proddetail', compact('production'));
    }
}