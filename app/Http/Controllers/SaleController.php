<?php

namespace App\Http\Controllers;

use App\Models\JournalEntry;
use App\Models\Product;
use App\Models\Sale;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SaleController extends Controller
{
    // sales list    
    public function index()
    {
        $sales = Sale::with('product')->orderBy('sale_date','desc')->get();
        return view('sale.sales-list', compact('sales'));
    }

    public function create()
    {
        $products = Product::all();
        return view('sale.add-sales', compact('products'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'customer_name'   =>'required|string|max:255',
            'product_id'      =>'required|exists:products,id',
            'qty'             =>'required|integer|min:1',
            'discount'        =>'nullable|numeric|min:0',
            'paid'            =>'required|numeric|min:0',
        ]);

        DB::beginTransaction();
        try {
            $product  = Product::findOrFail($request->product_id);
            $total    = $product->sell_price * $request->qty;
            $discount = $request->discount ?? 0;
            $net      = $total - $discount;
            $vat      = $net * 0.05;
            $final_amount = $net + $vat;
            $due = $final_amount - $request->paid;

            // Create Sale
            $sale = Sale::create([
                'customer_name'=>$request->customer_name,
                'product_id'   =>$product->id,
                'qty'          =>$request->qty,
                'total_amount' =>$total,
                'discount'     =>$discount,
                'vat'          =>$vat,
                'final_amount' =>$final_amount,
                'paid'         =>$request->paid,
                'due'          =>$due,
                'sale_date'    =>now()
            ]);

            // Reduce Stock
            $product->stock -= $request->qty;
            $product->save();

            // Journal Entries
            JournalEntry::create([
                'date'=>now(),
                'account'=>'Cash',
                'debit'=>$request->paid,
                'credit'=>0,
                'description'=>'Customer payment'
            ]);
            JournalEntry::create([
                'date'=>now(),
                'account'=>'Accounts Receivable',
                'debit'=>$due,
                'credit'=>0,
                'description'=>'Customer due'
            ]);
            JournalEntry::create([
                'date'=>now(),
                'account'=>'Sales Revenue',
                'debit'=>0,
                'credit'=>$net,
                'description'=>'Product sale'
            ]);
            JournalEntry::create([
                'date'=>now(),
                'account'=>'VAT Payable',
                'debit'=>0,
                'credit'=>$vat,
                'description'=>'VAT 5%'
            ]);
            JournalEntry::create([
                'date'=>now(),
                'account'=>'Discount',
                'debit'=>$discount,
                'credit'=>0,
                'description'=>'Discount given'
            ]);

            DB::commit();
            return back()->with('success','Sale Completed');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error','Something went wrong!');
        }
    }

    // Date wise financial report
    public function report(Request $request)
    {
        $from = $request->from;
        $to = $request->to;

        $totalSell = Sale::whereBetween('sale_date',[$from,$to])->sum('final_amount');
        $totalExpense = JournalEntry::where('account','Discount')
                        ->whereBetween('date',[$from,$to])
                        ->sum('debit');

        return view('sale.sales-report', compact('totalSell','totalExpense','from','to'));
    }
}
