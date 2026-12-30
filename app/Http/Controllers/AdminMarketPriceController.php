<?php

namespace App\Http\Controllers;

use App\Models\MarketPrice;
use Illuminate\Http\Request;

class AdminMarketPriceController extends Controller
{
    public function index()
    {
        $prices = MarketPrice::latest('price_date')->latest('id')->paginate(20);
        $known = MarketPrice::latestPerMarket()->orderBy('crop_name_en')->get();

        return view('admin.market-prices.index', compact('prices', 'known'));
    }

    /**
     * Save one day's price. Re-entering the same crop, market and date corrects it.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'crop_name_bn' => 'required|string|max:255',
            'crop_name_en' => 'required|string|max:255',
            'market_name_bn' => 'required|string|max:255',
            'market_name_en' => 'required|string|max:255',
            'district' => 'required|in:' . implode(',', array_keys(config('districts'))),
            'wholesale_price' => 'required|numeric|min:0.01|max:99999999',
            'retail_price' => 'required|numeric|gte:wholesale_price|max:99999999',
            'unit' => 'required|string|max:20',
            'price_date' => 'required|date|before_or_equal:today',
        ]);

        $sameMarket = MarketPrice::where('crop_name_en', $data['crop_name_en'])->where('market_name_en', $data['market_name_en']);
        $price = (clone $sameMarket)->whereDate('price_date', $data['price_date'])->first() ?? new MarketPrice;
        $price->fill($data)->save();

        // Trend = this day's wholesale price against the previous recorded one.
        foreach ($sameMarket->orderBy('price_date')->get() as $row) {
            $before = $previous ?? null;
            $row->update(['trend' => match (true) {
                !$before, (float) $row->wholesale_price === (float) $before->wholesale_price => 'stable',
                (float) $row->wholesale_price > (float) $before->wholesale_price => 'up',
                default => 'down',
            }]);
            $previous = $row;
        }

        return back()->with('success', __('বাজার দর সংরক্ষণ করা হয়েছে।'));
    }

    public function destroy(int $id)
    {
        MarketPrice::findOrFail($id)->delete();

        return back()->with('success', __('বাজার দর মুছে ফেলা হয়েছে।'));
    }
}
