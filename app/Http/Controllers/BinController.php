<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\VehicleAd;
use App\Models\Shop;
use App\Models\AdvertiseRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BinController extends Controller
{
    public function bin(Request $request)
    {
        // Get soft-deleted vehicle ads (posts)
        $postsQuery = VehicleAd::onlyTrashed()
            ->with('user')
            ->select(
                'id', 
                'make', 
                'model', 
                'year', 
                'type', 
                'user_id', 
                'deleted_at', 
                'created_at',
                DB::raw("'post' as item_type"),
                DB::raw("CONCAT(make, ' ', model, ' (', year, ')') as title")
            );
        
        // Get soft-deleted shops
        $shopsQuery = Shop::onlyTrashed()
            ->with('user')
            ->select(
                'id', 
                'shop_name as make', 
                DB::raw("'' as model"), 
                DB::raw("NULL as year"),
                DB::raw("'shop' as type"), 
                'user_id', 
                'deleted_at', 
                'created_at',
                DB::raw("'shop' as item_type"),
                'shop_name as title'
            );
        
        // Get soft-deleted advertisements
        $adsQuery = AdvertiseRequest::onlyTrashed()
            ->with('user')
            ->select(
                'id',
                'company_name as make',
                DB::raw("'' as model"),
                DB::raw("NULL as year"),
                DB::raw("'advertise' as type"),
                'user_id',
                'deleted_at',
                'created_at',
                DB::raw("'advertise' as item_type"),
                'company_name as title'
            );
        
        // Apply search filter
        if ($request->filled('q')) {
            $searchTerm = $request->input('q');
            
            $postsQuery->where(function($q) use ($searchTerm) {
                $q->where('make', 'like', '%' . $searchTerm . '%')
                  ->orWhere('model', 'like', '%' . $searchTerm . '%')
                  ->orWhereHas('user', function ($userQuery) use ($searchTerm) {
                      $userQuery->where('name', 'like', '%' . $searchTerm . '%');
                  });
            });
            
            $shopsQuery->where(function($q) use ($searchTerm) {
                $q->where('shop_name', 'like', '%' . $searchTerm . '%')
                  ->orWhereHas('user', function ($userQuery) use ($searchTerm) {
                      $userQuery->where('name', 'like', '%' . $searchTerm . '%');
                  });
            });
            
            $adsQuery->where(function($q) use ($searchTerm) {
                $q->where('company_name', 'like', '%' . $searchTerm . '%')
                  ->orWhere('email', 'like', '%' . $searchTerm . '%')
                  ->orWhere('phone', 'like', '%' . $searchTerm . '%')
                  ->orWhereHas('user', function ($userQuery) use ($searchTerm) {
                      $userQuery->where('name', 'like', '%' . $searchTerm . '%');
                  });
            });
        }
        
        // Apply type filter
        if ($request->filled('type')) {
            $type = $request->input('type');
            
            if ($type == 'shop') {
                // If filtering specifically for shops, only return shops
                $items = $shopsQuery->orderBy('deleted_at', 'desc')->paginate(10);
                $items->getCollection()->transform(function($item) {
                    return $this->formatBinItem($item);
                });
                return view('admin.bin', ['items' => $items]);
            } 
            elseif ($type == 'advertise') {
                // If filtering specifically for advertisements
                $items = $adsQuery->orderBy('deleted_at', 'desc')->paginate(10);
                $items->getCollection()->transform(function($item) {
                    return $this->formatBinItem($item);
                });
                return view('admin.bin', ['items' => $items]);
            }
            elseif (in_array($type, ['sell', 'buy', 'rent'])) {
                $postsQuery->where('type', $type);
            }
        }
        
        // Union all three queries and paginate
        $items = $postsQuery->union($shopsQuery)
            ->union($adsQuery)
            ->orderBy('deleted_at', 'desc')
            ->paginate(10);
        
        // Format the items for display
        $items->getCollection()->transform(function($item) {
            return $this->formatBinItem($item);
        });
        
        return view('admin.bin', ['items' => $items]);
    }
    
private function formatBinItem($item)
{
    if ($item->item_type == 'post') {
        return (object)[
            'id' => $item->id,
            'title' => $item->make . ' ' . $item->model . ' (' . $item->year . ')',
            'type' => $item->type,
            'type_label' => ucfirst($item->type),
            'user' => $item->user,
            'deleted_at' => $item->deleted_at,
            'created_at' => $item->created_at,
            'item_type' => 'post',
            'item_type_label' => 'Vehicle Ad',
            'route_restore' => 'admin.posts.restore',
            'route_forceDelete' => 'admin.posts.forceDelete'
        ];
    } 
    elseif ($item->item_type == 'shop') {
        return (object)[
            'id' => $item->id,
            'title' => $item->shop_name ?? $item->make,
            'type' => 'shop',
            'type_label' => 'Shop',
            'user' => $item->user,
            'deleted_at' => $item->deleted_at,
            'created_at' => $item->created_at,
            'item_type' => 'shop',
            'item_type_label' => 'Shop',
            'route_restore' => 'admin.shops.restore',
            'route_forceDelete' => 'admin.shops.forceDelete'
        ];
    }
    else { // advertise
        return (object)[
            'id' => $item->id,
            'title' => $item->company_name ?? $item->make,
            'type' => 'advertise',
            'type_label' => 'Advertisement',
            'user' => $item->user,
            'deleted_at' => $item->deleted_at,
            'created_at' => $item->created_at,
            'item_type' => 'advertise',
            'item_type_label' => 'Advertisement',
            'route_restore' => 'admin.advertisements.restore',
            'route_forceDelete' => 'admin.advertisements.forceDelete'
        ];
    }
}
    
    private function getPostBadgeClass($type)
    {
        switch($type) {
            case 'sell':
                return 'badge-sell';
            case 'buy':
                return 'badge-buy';
            case 'rent':
                return 'badge-rent';
            default:
                return 'bg-secondary';
        }
    }
}