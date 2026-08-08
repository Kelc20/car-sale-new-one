<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $category?->name ?? 'All Categories' }} - Vehicle Marketplace</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('frontend/assets/css/style02.css') }}" />
    <style>
        /* =============================================
           PROMOTED SECTION
           ============================================= */
        .promoted-section {
            background-color: #dbe9ff;            padding: 2.5rem 0;
            margin-bottom: 2rem;
             color: #1a2332;
        }
        .promoted-section-title {
            font-size: 1.4rem;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .sponsored-badge {
            background: #e74c3c;
            color: white;
            padding: 5px 14px;
            border-radius: 20px;
            font-size: 0.78rem;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            white-space: nowrap;
        }

        /* Promotion type filter tabs */
        .promo-tabs {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
            margin-bottom: 1.5rem;
        }
        .promo-tab {
            padding: 6px 18px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
            cursor: pointer;
            border: 2px solid transparent;
            transition: all 0.25s;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            user-select: none;
        }
        .promo-tab:hover { opacity: 0.85; }
        .promo-tab.active { border-color: white !important; transform: scale(1.05); }
        .promo-tab.tab-all       { background:#3498db; color: white; }
        .promo-tab.tab-featured  { background: linear-gradient(45deg, #FFD700, #FFA500); color: #000; }
        .promo-tab.tab-urgent    { background: linear-gradient(45deg, #e74c3c, #c0392b); color: white; }
        .promo-tab.tab-highlighted { background: linear-gradient(45deg, #2ecc71, #27ae60); color: white; }
        .promo-tab .tab-count {
            background: rgba(0,0,0,0.2);
            border-radius: 50%;
            width: 20px; height: 20px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 0.7rem;
        }

        /* Promoted vehicle card */
        .promo-card {
            background: white;
            border-radius: 10px;
            overflow: hidden;
            transition: all 0.3s ease;
            height: 100%;
            position: relative;
            color: #333;
            box-shadow: 0 3px 10px rgba(0,0,0,0.12);
        }
        .promo-card:hover { transform: translateY(-4px); box-shadow: 0 8px 20px rgba(0,0,0,0.18); }

        .promo-badge {
            position: absolute;
            top: 8px; left: 8px;
            padding: 3px 10px;
            border-radius: 20px;
            font-size: 0.7rem;
            font-weight: 700;
            z-index: 3;
            display: inline-flex;
            align-items: center;
            gap: 4px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.2);
        }
        .promo-badge.featured   { background: linear-gradient(45deg,#FFD700,#FFA500); color:#000; }
        .promo-badge.urgent     { background: linear-gradient(45deg,#e74c3c,#c0392b); color:white; }
        .promo-badge.highlighted{ background: linear-gradient(45deg,#2ecc71,#27ae60); color:white; }
.promo-badge.default { 
    background-color: #3498db;   
    color: white; 
}
        .promo-card-img {
            width: 100%; height: 140px;
            object-fit: cover;
        }
        .promo-card-body { padding: 10px 12px 12px; }
        .promo-card-title { font-size: 0.85rem; font-weight: 600; margin-bottom: 4px; line-height: 1.3; color: #1a2332; }
        .promo-card-price { color: #e74c3c; font-weight: 700; font-size: 0.9rem; margin-bottom: 5px; }
        .promo-card-meta  { font-size: 0.75rem; color: #777; display: flex; flex-direction: column; gap: 2px; }
        .promo-card-meta i { color: #ff6b00; width: 12px; }

        /* Heart on promo card */
        .promo-heart-btn {
            position: absolute; top: 8px; right: 8px;
            background: white; border: none; border-radius: 50%;
            width: 30px; height: 30px;
            display: flex; align-items: center; justify-content: center;
            cursor: pointer; box-shadow: 0 2px 6px rgba(0,0,0,0.2);
            transition: all 0.3s; z-index: 4; color: #888;
            font-size: 0.85rem;
        }
        .promo-heart-btn:hover  { transform: scale(1.1); color: #ff6b00; background: #ffeeee; }
        .promo-heart-btn.active { color: #ff6b00; }

        /* =============================================
           FILTER SIDEBAR
           ============================================= */
        .filter-panel {
            background: #fff;
            border-radius: 12px;
            border: 1px solid #e8eaf0;
            overflow: hidden;
            font-family: 'Segoe UI', sans-serif;
            box-shadow: 0 2px 8px rgba(0,0,0,0.06);
            position: sticky;
            top: 80px;
        }
        .filter-panel-header {
            background: #1a2332; color: #fff;
            padding: 16px 20px; display: flex;
            align-items: center; justify-content: space-between;
        }
        .filter-panel-header h5 {
            margin: 0; font-size: 0.95rem; font-weight: 600;
            display: flex; align-items: center; gap: 8px;
        }
        .filter-clear-all {
            color: #ff6b00; font-size: 0.78rem; text-decoration: none;
            font-weight: 500; border: 1px solid rgba(255,107,0,0.4);
            padding: 3px 10px; border-radius: 20px; transition: opacity 0.2s;
        }
        .filter-clear-all:hover { opacity: 0.8; color: #ff8c2e; }

        .active-filters { padding: 12px 16px; background: #fafbfc; border-bottom: 1px solid #e8eaf0; display: none; }
        .active-filters.has-filters { display: block; }
        .active-filters-label { font-size: 0.72rem; color: #888; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 8px; }
        .filter-chips { display: flex; flex-wrap: wrap; gap: 6px; }
        .filter-chip {
            background: #fff3ea; border: 1px solid #ffcca0; color: #d45500;
            font-size: 0.75rem; padding: 3px 8px 3px 10px; border-radius: 20px;
            display: inline-flex; align-items: center; gap: 5px; font-weight: 500;
        }
        .filter-chip .chip-remove { color: #d45500; text-decoration: none; font-size: 0.8rem; line-height: 1; opacity: 0.7; }
        .filter-chip .chip-remove:hover { opacity: 1; }

        .filter-accordion { border-bottom: 1px solid #eef0f4; }
        .filter-accordion:last-child { border-bottom: none; }
        .filter-acc-trigger {
            padding: 14px 18px; display: flex; align-items: center;
            justify-content: space-between; cursor: pointer; user-select: none;
            background: #fff; transition: background 0.15s; border: none; width: 100%; text-align: left;
        }
        .filter-acc-trigger:hover { background: #f8f9fc; }
        .filter-acc-trigger.active { background: #fff8f3; }
        .filter-acc-title { font-size: 0.85rem; font-weight: 600; color: #1a2332; display: flex; align-items: center; gap: 8px; }
        .filter-acc-title i { color: #ff6b00; font-size: 0.8rem; width: 16px; }
        .filter-acc-meta { display: flex; align-items: center; gap: 8px; }
        .filter-selected-count { background: #ff6b00; color: white; font-size: 0.65rem; font-weight: 700; padding: 1px 6px; border-radius: 10px; min-width: 18px; text-align: center; }
        .filter-acc-arrow { color: #aaa; font-size: 0.7rem; transition: transform 0.25s ease; }
        .filter-acc-trigger.active .filter-acc-arrow { transform: rotate(180deg); }
        .filter-acc-body { display: none; padding: 4px 16px 14px; background: #fdfdff; }
        .filter-acc-body.open { display: block; }

        .filter-search-box { position: relative; margin-bottom: 10px; }
        .filter-search-box input { width: 100%; padding: 7px 10px 7px 30px; border: 1px solid #e0e3ea; border-radius: 6px; font-size: 0.78rem; color: #333; background: #fff; transition: border-color 0.2s; }
        .filter-search-box input:focus { outline: none; border-color: #ff6b00; }
        .filter-search-box i { position: absolute; left: 9px; top: 50%; transform: translateY(-50%); color: #bbb; font-size: 0.75rem; }

        .filter-option-list { max-height: 200px; overflow-y: auto; scrollbar-width: thin; scrollbar-color: #ddd transparent; }
        .filter-option-list::-webkit-scrollbar { width: 4px; }
        .filter-option-list::-webkit-scrollbar-thumb { background: #ddd; border-radius: 4px; }
        .filter-option-item { display: flex; align-items: center; justify-content: space-between; padding: 6px 4px; border-radius: 6px; cursor: pointer; transition: background 0.15s; text-decoration: none; color: inherit; }
        .filter-option-item:hover { background: #f5f7ff; color: #ff6b00; }
        .filter-option-item.selected { background: #fff3ea; color: #d45500; }
        .filter-option-item.selected .filter-opt-label { font-weight: 600; }
        .filter-opt-left { display: flex; align-items: center; gap: 8px; flex: 1; }
        .filter-opt-checkbox { width: 15px; height: 15px; border: 2px solid #ccc; border-radius: 3px; display: flex; align-items: center; justify-content: center; flex-shrink: 0; transition: all 0.15s; }
        .filter-option-item.selected .filter-opt-checkbox { background: #ff6b00; border-color: #ff6b00; color: white; font-size: 0.6rem; }
        .filter-opt-label { font-size: 0.82rem; color: #333; line-height: 1.3; }
        .filter-opt-count { font-size: 0.72rem; color: #aaa; background: #f0f2f5; padding: 1px 6px; border-radius: 10px; flex-shrink: 0; }
        .filter-option-item.selected .filter-opt-count { background: #ffe4cc; color: #c04a00; }

        .location-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 6px; }
        .location-pill { padding: 6px 10px; border: 1px solid #e2e4ea; border-radius: 6px; font-size: 0.77rem; color: #444; text-align: center; cursor: pointer; text-decoration: none; transition: all 0.2s; display: flex; align-items: center; justify-content: center; gap: 4px; }
        .location-pill:hover { border-color: #ff6b00; color: #ff6b00; background: #fff8f3; }
        .location-pill.active { background: #ff6b00; border-color: #ff6b00; color: white; font-weight: 600; }
        .location-pill.all-pill { grid-column: span 2; background: #f5f7fa; border-color: #e0e3ea; color: #555; }
        .location-pill.all-pill.active { background: #ff6b00; border-color: #ff6b00; color: white; }

        .price-inputs { display: grid; grid-template-columns: 1fr 1fr; gap: 8px; margin-bottom: 14px; }
        .price-input-wrap { position: relative; }
        .price-input-wrap label { font-size: 0.7rem; color: #888; font-weight: 600; text-transform: uppercase; letter-spacing: 0.4px; margin-bottom: 4px; display: block; }
        .price-input-wrap .currency { position: absolute; bottom: 8px; left: 9px; font-size: 0.75rem; color: #aaa; font-weight: 600; }
        .price-input-wrap input { width: 100%; padding: 7px 8px 7px 28px; border: 1px solid #e0e3ea; border-radius: 6px; font-size: 0.8rem; color: #333; transition: border-color 0.2s; }
        .price-input-wrap input:focus { outline: none; border-color: #ff6b00; }
        .price-quick-btns { display: flex; flex-wrap: wrap; gap: 5px; margin-bottom: 12px; }
        .price-quick-btn { padding: 4px 10px; border: 1px solid #e0e3ea; border-radius: 20px; font-size: 0.72rem; color: #555; cursor: pointer; background: #fff; transition: all 0.2s; text-decoration: none; }
        .price-quick-btn:hover, .price-quick-btn.active { background: #ff6b00; border-color: #ff6b00; color: white; }
        .price-apply-btn { width: 100%; padding: 8px; background: #1a2332; color: white; border: none; border-radius: 7px; font-size: 0.82rem; font-weight: 600; cursor: pointer; transition: background 0.2s; }
        .price-apply-btn:hover { background: #ff6b00; }

        .pill-group { display: flex; flex-wrap: wrap; gap: 6px; }
        .pill-option { padding: 5px 12px; border: 1px solid #e2e4ea; border-radius: 20px; font-size: 0.77rem; color: #444; cursor: pointer; text-decoration: none; transition: all 0.2s; display: inline-flex; align-items: center; gap: 5px; }
        .pill-option:hover { border-color: #ff6b00; color: #ff6b00; }
        .pill-option.active { background: #ff6b00; border-color: #ff6b00; color: white; font-weight: 500; }

        .year-range-wrap { display: grid; grid-template-columns: 1fr 1fr; gap: 8px; }
        .year-select { padding: 7px 10px; border: 1px solid #e0e3ea; border-radius: 6px; font-size: 0.8rem; color: #333; background: #fff; cursor: pointer; width: 100%; transition: border-color 0.2s; }
        .year-select:focus { outline: none; border-color: #ff6b00; }

        .condition-list { display: flex; flex-direction: column; gap: 5px; }
        .condition-item { display: flex; align-items: center; justify-content: space-between; padding: 7px 10px; border: 1px solid #e8eaef; border-radius: 8px; cursor: pointer; text-decoration: none; transition: all 0.18s; }
        .condition-item:hover { border-color: #ff6b00; background: #fff8f3; }
        .condition-item.active { border-color: #ff6b00; background: #fff3ea; }
        .condition-name { font-size: 0.82rem; color: #333; font-weight: 500; }
        .condition-item.active .condition-name { color: #d45500; font-weight: 600; }
        .condition-dot { width: 10px; height: 10px; border-radius: 50%; flex-shrink: 0; }

        .filter-apply-sticky { display: none; padding: 14px 16px; background: #fff; border-top: 1px solid #e8eaf0; }
        .filter-apply-sticky a { display: block; text-align: center; background: #ff6b00; color: white; padding: 12px; border-radius: 8px; font-weight: 600; font-size: 0.9rem; text-decoration: none; transition: background 0.2s; }
        .filter-apply-sticky a:hover { background: #e05c00; }

        .mobile-filter-toggle { display: none; width: 100%; padding: 11px 18px; background: #1a2332; color: white; border: none; border-radius: 8px; font-size: 0.88rem; font-weight: 600; cursor: pointer; align-items: center; justify-content: center; gap: 8px; margin-bottom: 12px; }
        .filter-badge-count { background: #ff6b00; color: white; font-size: 0.7rem; padding: 1px 7px; border-radius: 10px; font-weight: 700; }

        @media (max-width: 991px) {
            .mobile-filter-toggle { display: flex; }
            .filter-panel { display: none; position: fixed; top: 0; left: 0; width: 90%; max-width: 360px; height: 100vh; z-index: 9999; border-radius: 0; overflow-y: auto; box-shadow: 4px 0 20px rgba(0,0,0,0.15); }
            .filter-panel.mobile-open { display: block; }
            .filter-apply-sticky { display: block; }
            .filter-overlay { display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.45); z-index: 9998; }
            .filter-overlay.active { display: block; }
        }

        /* =============================================
           CARD STYLES
           ============================================= */
        .share-btn { transition: all 0.3s ease; font-size: 0.85rem; padding: 0.4rem; border-color: #ddd; width: 100%; margin-top: 0.5rem; }
        .share-btn:hover { background: #ff6b00; color: white; border-color: #ff6b00; }
        .social-btn { transition: transform 0.2s ease, box-shadow 0.2s ease; }
        .social-btn:hover { transform: translateY(-2px); box-shadow: 0 4px 8px rgba(0,0,0,0.1); }
        .card-buttons { display: flex; gap: 0.5rem; margin-top: 0.5rem; }
        .btn-view, .btn-contact { flex: 1; padding: 0.5rem; font-size: 0.85rem; }

        .favorite-heart-btn { position: absolute; top: 10px; right: 10px; background: white; border: none; border-radius: 50%; width: 36px; height: 36px; display: flex; align-items: center; justify-content: center; cursor: pointer; box-shadow: 0 2px 8px rgba(0,0,0,0.2); transition: all 0.3s ease; z-index: 10; color: #666; }
        .favorite-heart-btn i { font-size: 1.2rem; transition: all 0.3s ease; }
        .favorite-heart-btn:hover { transform: scale(1.1); background: #ffeeee; color: #ff6b00; }
        .favorite-heart-btn.active { color: #ff6b00; }
        .favorite-heart-btn:disabled { opacity: 0.6; cursor: not-allowed; }
        @keyframes heartPop { 0%{transform:scale(1)} 50%{transform:scale(1.3)} 100%{transform:scale(1)} }
        .vehicle-image-container { position: relative; overflow: hidden; border-radius: 8px; }
        .vehicle-image-container img { transition: transform 0.3s ease; }
        .vehicle-image-container:hover img { transform: scale(1.05); }
    </style>
</head>
<body>
    @include('frontend.partials.header')

    {{-- =============================================
         PROMOTED VEHICLES SECTION
         ============================================= --}}
    @if(isset($promotedVehicles) && $promotedVehicles->count() > 0)
    @php
        $featuredCount    = $promotedVehicles->where('promotion_type', 'featured')->count();
        $urgentCount      = $promotedVehicles->where('promotion_type', 'urgent')->count();
        $highlightedCount = $promotedVehicles->where('promotion_type', 'highlighted')->count();
    @endphp

    <section class="promoted-section">
        <div class="container">
            {{-- Header --}}
            <div class="d-flex justify-content-between align-items-start align-items-md-center flex-column flex-md-row gap-2 mb-3">
                <div>
                    <div class="promoted-section-title">
                        <i class="fas fa-gem text-warning"></i>
                        Premium Vehicles For Sale
                    </div>
                    <p class="mb-0 mt-1" style="font-size:0.85rem;opacity:0.8;">
                        Featured, Urgent and Highlighted listings
                    </p>
                </div>
                <span class="sponsored-badge">
                    <i class="fas fa-crown"></i> Sponsored
                </span>
            </div>

            {{-- Promotion type tabs --}}
            <div class="promo-tabs">
                <div class="promo-tab tab-all active" data-promo-filter="all">
                    All Premium
                    <span class="tab-count">{{ $promotedVehicles->count() }}</span>
                </div>
                @if($featuredCount > 0)
                <div class="promo-tab tab-featured" data-promo-filter="featured">
                    <i class="fas fa-crown"></i> Featured
                    <span class="tab-count">{{ $featuredCount }}</span>
                </div>
                @endif
                @if($urgentCount > 0)
                <div class="promo-tab tab-urgent" data-promo-filter="urgent">
                    <i class="fas fa-bolt"></i> Urgent
                    <span class="tab-count">{{ $urgentCount }}</span>
                </div>
                @endif
                @if($highlightedCount > 0)
                <div class="promo-tab tab-highlighted" data-promo-filter="highlighted">
                    <i class="fas fa-star"></i> Highlighted
                    <span class="tab-count">{{ $highlightedCount }}</span>
                </div>
                @endif
            </div>

            {{-- Promoted cards grid --}}
            <div class="row g-3" id="promoGrid">
                @foreach($promotedVehicles as $pv)
                @php
                    $pt    = $pv->promotion_type ?? 'featured';
                    $pvImg = $pv->images->first();
                @endphp
                <div class="col-lg-3 col-md-4 col-sm-6 promo-item" data-promo-type="{{ $pt }}">
                    <div class="promo-card">
                        {{-- Promotion badge --}}
                        <span class="promo-badge {{ $pt }}">
                            @if($pt === 'featured')   <i class="fas fa-crown"></i>   FEATURED
                            @elseif($pt === 'urgent') <i class="fas fa-bolt"></i>    URGENT
                            @elseif($pt === 'highlighted') <i class="fas fa-star"></i> HIGHLIGHTED
                            @else                     <i class="fas fa-bullhorn"></i> PROMOTED
                            @endif
                        </span>

                        {{-- Heart button --}}
                        <button class="promo-heart-btn"
                                data-vehicle-id="{{ $pv->id }}"
                                onclick="toggleFavorite(this, {{ $pv->id }})"
                                title="Add to favorites">
                            <i class="far fa-heart" id="fav-icon-{{ $pv->id }}"></i>
                        </button>

                        {{-- Image --}}
                        <img class="promo-card-img"
                             src="{{ $pvImg?->path ? asset('storage/'.$pvImg->path) : asset('frontend/defaults/no-image.jpg') }}"
                             alt="{{ $pv->title ?? $pv->make.' '.$pv->model }}">

                        {{-- Body --}}
                        <div class="promo-card-body">
                            <div class="promo-card-title">
                                {{ $pv->title ?? $pv->make.' '.$pv->model }}
                            </div>
                            <div class="promo-card-price">Rs {{ number_format($pv->price) }}</div>
                            <div class="promo-card-meta">
                                <span><i class="fas fa-calendar"></i> {{ $pv->year }}</span>
                                <span><i class="fas fa-map-marker-alt"></i> {{ $pv->contact_location }}</span>
                            </div>
                            <div class="d-flex gap-2 mt-2">
                                <a href="{{ route('vehicle.details', $pv->id) }}"
                                   class="btn btn-primary btn-sm flex-fill" style="font-size:0.75rem;">
                                    <i class="fas fa-eye"></i> View
                                </a>
                                <button class="btn btn-outline-secondary btn-sm share-btn"
                                        style="width:auto;margin-top:0;"
                                        data-vehicle-id="{{ $pv->id }}"
                                        data-vehicle-title="{{ $pv->title ?? $pv->make.' '.$pv->model }}"
                                        data-vehicle-url="{{ route('vehicle.details', $pv->id) }}"
                                        data-bs-toggle="modal"
                                        data-bs-target="#shareModal">
                                    <i class="fas fa-share-alt"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    {{-- Breadcrumb & Search --}}
    <div class="container mt-3">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                <li class="breadcrumb-item {{ !$category ? 'active' : '' }}">
                    <a href="{{ route('allCategory') }}">Categories</a>
                </li>
                @if($category)
                    <li class="breadcrumb-item active" aria-current="page">{{ $category->name }}</li>
                @endif
            </ol>
        </nav>

        <div class="search-bar mt-2 mb-3">
            <form action="{{ $category ? route('category.show', $category->id) : route('allCategory') }}" method="GET">
                @foreach(request()->except('search','page') as $key => $val)
                    <input type="hidden" name="{{ $key }}" value="{{ $val }}">
                @endforeach
                <div class="input-group">
                    <input type="text" name="search" class="form-control"
                           placeholder="Search by make, model or keyword..."
                           value="{{ request('search') }}">
                    <button class="btn btn-primary" type="submit">
                        <i class="fas fa-search"></i>
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- =============================================
         MAIN LAYOUT: LEFT FILTER | RIGHT LISTINGS
         ============================================= --}}
    <section class="filters-section pb-5">
        <div class="container">

            @php
                $activeFilterCount = 0;
                if(request('contact_location'))              $activeFilterCount++;
                if(request('min_price') || request('max_price')) $activeFilterCount++;
                if(request('fuel_type'))                     $activeFilterCount++;
                if(request('transmission'))                  $activeFilterCount++;
                if(request('condition'))                     $activeFilterCount++;
                if(request('year_from') || request('year_to'))  $activeFilterCount++;
                if (request('contact_district')) $activeFilterCount++;
                $baseUrl       = $category ? route('category.show', $category->id) : route('allCategory');
                $currentParams = request()->except('page');
            @endphp

            {{-- Mobile filter toggle --}}
            <button class="mobile-filter-toggle" id="mobileFilterToggle">
                <i class="fas fa-sliders-h"></i> Filters
                @if($activeFilterCount > 0)
                    <span class="filter-badge-count">{{ $activeFilterCount }}</span>
                @endif
            </button>

            <div class="filter-overlay" id="filterOverlay"></div>

            <div class="row g-4">

                {{-- ══ LEFT: FILTER PANEL ══ --}}
                <div class="col-lg-3">
                    <div class="filter-panel" id="filterPanel">

                        {{-- Header --}}
                        <div class="filter-panel-header">
                            <h5><i class="fas fa-sliders-h"></i> Filter</h5>
                            @if($activeFilterCount > 0)
                                <a href="{{ $baseUrl }}" class="filter-clear-all">Clear all</a>
                            @endif
                        </div>

                        {{-- Active chips --}}
                        <div class="active-filters {{ $activeFilterCount > 0 ? 'has-filters' : '' }}">
                            <div class="active-filters-label">Active Filters</div>
                            <div class="filter-chips">
                                @if(request('contact_location'))
                                    <span class="filter-chip">
                                        <i class="fas fa-map-marker-alt" style="font-size:.65rem"></i>
                                        {{ request('contact_location') }}
                                        <a href="{{ $baseUrl.'?'.http_build_query(array_merge($currentParams,['contact_location'=>''])) }}" class="chip-remove">✕</a>
                                    </span>
                                @endif
                                @if(request('contact_district'))
                                    <span class="filter-chip">
                                        <i class="fas fa-map-pin" style="font-size:.65rem"></i>
                                        {{ request('contact_district') }}
                                        <a href="{{ $baseUrl.'?'.http_build_query(array_merge($currentParams,['contact_district'=>''])) }}" class="chip-remove">✕</a>
                                    </span>
                                @endif
                                @if(request('min_price') || request('max_price'))
                                    <span class="filter-chip">
                                        <i class="fas fa-tag" style="font-size:.65rem"></i>
                                        Rs {{ number_format(request('min_price',0)) }} – {{ request('max_price') ? 'Rs '.number_format(request('max_price')) : 'Any' }}
                                        <a href="{{ $baseUrl.'?'.http_build_query(array_merge($currentParams,['min_price'=>'','max_price'=>''])) }}" class="chip-remove">✕</a>
                                    </span>
                                @endif
                                @if(request('fuel_type'))
                                    <span class="filter-chip">
                                        <i class="fas fa-gas-pump" style="font-size:.65rem"></i>
                                        {{ request('fuel_type') }}
                                        <a href="{{ $baseUrl.'?'.http_build_query(array_merge($currentParams,['fuel_type'=>''])) }}" class="chip-remove">✕</a>
                                    </span>
                                @endif
                                @if(request('transmission'))
                                    <span class="filter-chip">
                                        <i class="fas fa-cogs" style="font-size:.65rem"></i>
                                        {{ request('transmission') }}
                                        <a href="{{ $baseUrl.'?'.http_build_query(array_merge($currentParams,['transmission'=>''])) }}" class="chip-remove">✕</a>
                                    </span>
                                @endif
                                @if(request('condition'))
                                    <span class="filter-chip">
                                        <i class="fas fa-star" style="font-size:.65rem"></i>
                                        {{ request('condition') }}
                                        <a href="{{ $baseUrl.'?'.http_build_query(array_merge($currentParams,['condition'=>''])) }}" class="chip-remove">✕</a>
                                    </span>
                                @endif
                                @if(request('year_from') || request('year_to'))
                                    <span class="filter-chip">
                                        <i class="fas fa-calendar" style="font-size:.65rem"></i>
                                        {{ request('year_from','Any') }} – {{ request('year_to', date('Y')) }}
                                        <a href="{{ $baseUrl.'?'.http_build_query(array_merge($currentParams,['year_from'=>'','year_to'=>''])) }}" class="chip-remove">✕</a>
                                    </span>
                                @endif
                            </div>
                        </div>

                        {{-- 1. CATEGORY --}}
                        <div class="filter-accordion">
                            <button class="filter-acc-trigger active" onclick="toggleAccordion(this)">
                                <span class="filter-acc-title"><i class="fas fa-th-large"></i> Category</span>
                                <span class="filter-acc-meta">
                                    @if($category)<span class="filter-selected-count">1</span>@endif
                                    <i class="fas fa-chevron-down filter-acc-arrow"></i>
                                </span>
                            </button>
                            <div class="filter-acc-body open">
                                @if(count($categories) > 5)
                                <div class="filter-search-box">
                                    <i class="fas fa-search"></i>
                                    <input type="text" placeholder="Search category..." oninput="filterOptions(this,'cat-list')">
                                </div>
                                @endif
                                <div class="filter-option-list" id="cat-list">
                                    <a href="{{ route('allCategory') }}" class="filter-option-item {{ !$category ? 'selected' : '' }}">
                                        <div class="filter-opt-left">
                                            <div class="filter-opt-checkbox">@if(!$category)<i class="fas fa-check"></i>@endif</div>
                                            <span class="filter-opt-label">All Categories</span>
                                        </div>
                                    </a>
                                    @foreach($categories as $cat)
                                    <a href="{{ route('category.show', $cat->id) }}"
                                       class="filter-option-item {{ $category && $cat->id == $category->id ? 'selected' : '' }}">
                                        <div class="filter-opt-left">
                                            <div class="filter-opt-checkbox">
                                                @if($category && $cat->id == $category->id)<i class="fas fa-check"></i>@endif
                                            </div>
                                            <span class="filter-opt-label">{{ $cat->name }}</span>
                                        </div>
                                        <span class="filter-opt-count">{{ $cat->vehicle_ads_count }}</span>
                                    </a>
                                    @endforeach
                                </div>
                            </div>
                        </div>

                        {{-- 2. LOCATION --}}
                        @php
                            $currentQuery     = array_filter(request()->except('contact_location','page'));
                            $selectedLocation = request('contact_location');
                            $locations = [
                                ['name'=>'Colombo',    'icon'=>'fa-city'],
                                ['name'=>'Gampaha',    'icon'=>'fa-map'],
                                ['name'=>'Kandy',      'icon'=>'fa-mountain'],
                                ['name'=>'Galle',      'icon'=>'fa-water'],
                                ['name'=>'Matale',     'icon'=>'fa-leaf'],
                                ['name'=>'Matara',     'icon'=>'fa-anchor'],
                                ['name'=>'Kurunegala', 'icon'=>'fa-map-pin'],
                                ['name'=>'Negombo',    'icon'=>'fa-fish'],
                                ['name'=>'Jaffna',     'icon'=>'fa-map-marker'],
                                ['name'=>'Ratnapura',  'icon'=>'fa-gem'],
                            ];
                        @endphp
                        <div class="filter-accordion">
                            <button class="filter-acc-trigger {{ $selectedLocation ? 'active' : '' }}" onclick="toggleAccordion(this)">
                                <span class="filter-acc-title"><i class="fas fa-map-marker-alt"></i> Location</span>
                                <span class="filter-acc-meta">
                                    @if($selectedLocation)<span class="filter-selected-count">1</span>@endif
                                    <i class="fas fa-chevron-down filter-acc-arrow"></i>
                                </span>
                            </button>
                            <div class="filter-acc-body {{ $selectedLocation ? 'open' : '' }}">
                                <div class="location-grid">
                                    <a href="{{ $baseUrl.'?'.http_build_query($currentQuery) }}"
                                       class="location-pill all-pill {{ !$selectedLocation ? 'active' : '' }}">
                                        <i class="fas fa-globe-asia"></i> All Sri Lanka
                                    </a>
                                    @foreach($locations as $loc)
                                    <a href="{{ $baseUrl.'?'.http_build_query(array_merge($currentQuery,['contact_location'=>$loc['name']])) }}"
                                       class="location-pill {{ $selectedLocation == $loc['name'] ? 'active' : '' }}">
                                        <i class="fas {{ $loc['icon'] }}" style="font-size:.65rem"></i> {{ $loc['name'] }}
                                    </a>
                                    @endforeach
                                </div>
                            </div>
                        </div>

                        {{-- 3. DISTRICT --}}
                        @php
                            $districtsByProvince = [
                                'Western'      => ['Colombo','Gampaha','Kalutara'],
                                'Central'      => ['Kandy','Matale','Nuwara Eliya'],
                                'Southern'     => ['Galle','Matara','Hambantota'],
                                'Northern'     => ['Jaffna','Kilinochchi','Mannar','Mullaitivu','Vavuniya'],
                                'Eastern'      => ['Batticaloa','Ampara','Trincomalee'],
                                'North Western'=> ['Kurunegala','Puttalam'],
                                'North Central'=> ['Anuradhapura','Polonnaruwa'],
                                'Uva'          => ['Badulla','Monaragala'],
                                'Sabaragamuwa' => ['Ratnapura','Kegalle'],
                            ];
                            $allDistricts = collect($districtsByProvince)->flatten()->sort()->values();
                            $selectedDistrict = request('contact_district');
                        @endphp
                        <div class="filter-accordion">
                            <button class="filter-acc-trigger {{ $selectedDistrict ? 'active' : '' }}" onclick="toggleAccordion(this)">
                                <span class="filter-acc-title"><i class="fas fa-map-pin"></i> District</span>
                                <span class="filter-acc-meta">
                                    @if($selectedDistrict)<span class="filter-selected-count">1</span>@endif
                                    <i class="fas fa-chevron-down filter-acc-arrow"></i>
                                </span>
                            </button>
                            <div class="filter-acc-body {{ $selectedDistrict ? 'open' : '' }}">
                                <div class="filter-search-box">
                                    <i class="fas fa-search"></i>
                                    <input type="text" placeholder="Search district..." oninput="filterOptions(this,'district-list')">
                                </div>
                                <div class="filter-option-list" id="district-list">
                                    <a href="{{ $baseUrl.'?'.http_build_query(array_merge(request()->except('contact_district','page'), [])) }}"
                                    class="filter-option-item {{ !$selectedDistrict ? 'selected' : '' }}">
                                        <div class="filter-opt-left">
                                            <div class="filter-opt-checkbox">@if(!$selectedDistrict)<i class="fas fa-check"></i>@endif</div>
                                            <span class="filter-opt-label">All Districts</span>
                                        </div>
                                    </a>
                                    @foreach($allDistricts as $district)
                                    <a href="{{ $baseUrl.'?'.http_build_query(array_merge(request()->except('contact_district','page'),['contact_district'=>$district])) }}"
                                    class="filter-option-item {{ $selectedDistrict == $district ? 'selected' : '' }}">
                                        <div class="filter-opt-left">
                                            <div class="filter-opt-checkbox">
                                                @if($selectedDistrict == $district)<i class="fas fa-check"></i>@endif
                                            </div>
                                            <span class="filter-opt-label">{{ $district }}</span>
                                        </div>
                                    </a>
                                    @endforeach
                                </div>
                            </div>
                        </div>

                        {{-- 3. PRICE RANGE --}}
                        @php
                            $priceRanges = [
                                ['label'=>'Under 1M',  'min'=>0,        'max'=>1000000],
                                ['label'=>'1M – 3M',   'min'=>1000000,  'max'=>3000000],
                                ['label'=>'3M – 6M',   'min'=>3000000,  'max'=>6000000],
                                ['label'=>'6M – 10M',  'min'=>6000000,  'max'=>10000000],
                                ['label'=>'Above 10M', 'min'=>10000000, 'max'=>''],
                            ];
                            $hasPriceFilter = request('min_price') || request('max_price');
                        @endphp
                        <div class="filter-accordion">
                            <button class="filter-acc-trigger {{ $hasPriceFilter ? 'active' : '' }}" onclick="toggleAccordion(this)">
                                <span class="filter-acc-title"><i class="fas fa-tag"></i> Price Range</span>
                                <span class="filter-acc-meta">
                                    @if($hasPriceFilter)<span class="filter-selected-count">1</span>@endif
                                    <i class="fas fa-chevron-down filter-acc-arrow"></i>
                                </span>
                            </button>
                            <div class="filter-acc-body {{ $hasPriceFilter ? 'open' : '' }}">
                                <div class="price-quick-btns">
                                    @foreach($priceRanges as $range)
                                        @php $isActive = request('min_price') == $range['min'] && request('max_price') == $range['max']; @endphp
                                        <a href="{{ $baseUrl.'?'.http_build_query(array_merge(request()->except('min_price','max_price','page'),['min_price'=>$range['min'],'max_price'=>$range['max']])) }}"
                                           class="price-quick-btn {{ $isActive ? 'active' : '' }}">{{ $range['label'] }}</a>
                                    @endforeach
                                </div>
                                <form method="GET" action="{{ $baseUrl }}">
                                    @foreach(request()->except('min_price','max_price','page') as $key => $val)
                                        <input type="hidden" name="{{ $key }}" value="{{ $val }}">
                                    @endforeach
                                    <div class="price-inputs">
                                        <div class="price-input-wrap">
                                            <label>Min Price</label>
                                            <span class="currency">Rs</span>
                                            <input type="number" name="min_price" placeholder="0" value="{{ request('min_price') }}" min="0" step="50000">
                                        </div>
                                        <div class="price-input-wrap">
                                            <label>Max Price</label>
                                            <span class="currency">Rs</span>
                                            <input type="number" name="max_price" placeholder="Any" value="{{ request('max_price') }}" min="0" step="50000">
                                        </div>
                                    </div>
                                    <button type="submit" class="price-apply-btn">
                                        <i class="fas fa-check me-1"></i> Apply Price
                                    </button>
                                </form>
                            </div>
                        </div>

                        {{-- 4. YEAR --}}
                        @php $hasYearFilter = request('year_from') || request('year_to'); $currentYear = date('Y'); @endphp
                        <div class="filter-accordion">
                            <button class="filter-acc-trigger {{ $hasYearFilter ? 'active' : '' }}" onclick="toggleAccordion(this)">
                                <span class="filter-acc-title"><i class="fas fa-calendar-alt"></i> Year</span>
                                <span class="filter-acc-meta">
                                    @if($hasYearFilter)<span class="filter-selected-count">1</span>@endif
                                    <i class="fas fa-chevron-down filter-acc-arrow"></i>
                                </span>
                            </button>
                            <div class="filter-acc-body {{ $hasYearFilter ? 'open' : '' }}">
                                <form method="GET" action="{{ $baseUrl }}">
                                    @foreach(request()->except('year_from','year_to','page') as $key => $val)
                                        <input type="hidden" name="{{ $key }}" value="{{ $val }}">
                                    @endforeach
                                    <div class="year-range-wrap">
                                        <div>
                                            <label style="font-size:.7rem;color:#888;font-weight:600;text-transform:uppercase;letter-spacing:.4px;display:block;margin-bottom:4px;">From</label>
                                            <select name="year_from" class="year-select" onchange="this.form.submit()">
                                                <option value="">Any</option>
                                                @for($y = $currentYear; $y >= 1980; $y--)
                                                    <option value="{{ $y }}" {{ request('year_from') == $y ? 'selected' : '' }}>{{ $y }}</option>
                                                @endfor
                                            </select>
                                        </div>
                                        <div>
                                            <label style="font-size:.7rem;color:#888;font-weight:600;text-transform:uppercase;letter-spacing:.4px;display:block;margin-bottom:4px;">To</label>
                                            <select name="year_to" class="year-select" onchange="this.form.submit()">
                                                <option value="">Any</option>
                                                @for($y = $currentYear; $y >= 1980; $y--)
                                                    <option value="{{ $y }}" {{ request('year_to') == $y ? 'selected' : '' }}>{{ $y }}</option>
                                                @endfor
                                            </select>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>

                        {{-- 5. FUEL TYPE --}}
                        @php
                            $fuelTypes = [
                                ['value'=>'Petrol','icon'=>'⛽'],['value'=>'Diesel','icon'=>'🛢️'],
                                ['value'=>'Hybrid','icon'=>'🔋'],['value'=>'Electric','icon'=>'⚡'],['value'=>'CNG','icon'=>'💨'],
                            ];
                            $selectedFuel = request('fuel_type');
                        @endphp
                        <div class="filter-accordion">
                            <button class="filter-acc-trigger {{ $selectedFuel ? 'active' : '' }}" onclick="toggleAccordion(this)">
                                <span class="filter-acc-title"><i class="fas fa-gas-pump"></i> Fuel Type</span>
                                <span class="filter-acc-meta">
                                    @if($selectedFuel)<span class="filter-selected-count">1</span>@endif
                                    <i class="fas fa-chevron-down filter-acc-arrow"></i>
                                </span>
                            </button>
                            <div class="filter-acc-body {{ $selectedFuel ? 'open' : '' }}">
                                <div class="pill-group">
                                    @foreach($fuelTypes as $fuel)
                                    <a href="{{ $baseUrl.'?'.http_build_query(array_merge(request()->except('fuel_type','page'),['fuel_type'=>$fuel['value']])) }}"
                                       class="pill-option {{ $selectedFuel == $fuel['value'] ? 'active' : '' }}">
                                        {{ $fuel['icon'] }} {{ $fuel['value'] }}
                                    </a>
                                    @endforeach
                                    @if($selectedFuel)
                                    <a href="{{ $baseUrl.'?'.http_build_query(request()->except('fuel_type','page')) }}"
                                       class="pill-option" style="border-style:dashed;color:#999;">✕ Clear</a>
                                    @endif
                                </div>
                            </div>
                        </div>

                        {{-- 6. TRANSMISSION --}}
                        @php
                            $transmissions = [
                                ['value'=>'Automatic','icon'=>'🔄'],['value'=>'Manual','icon'=>'🕹️'],
                                ['value'=>'Semi-Auto','icon'=>'⚙️'],['value'=>'CVT','icon'=>'🔁'],
                            ];
                            $selectedTrans = request('transmission');
                        @endphp
                        <div class="filter-accordion">
                            <button class="filter-acc-trigger {{ $selectedTrans ? 'active' : '' }}" onclick="toggleAccordion(this)">
                                <span class="filter-acc-title"><i class="fas fa-cogs"></i> Transmission</span>
                                <span class="filter-acc-meta">
                                    @if($selectedTrans)<span class="filter-selected-count">1</span>@endif
                                    <i class="fas fa-chevron-down filter-acc-arrow"></i>
                                </span>
                            </button>
                            <div class="filter-acc-body {{ $selectedTrans ? 'open' : '' }}">
                                <div class="pill-group">
                                    @foreach($transmissions as $trans)
                                    <a href="{{ $baseUrl.'?'.http_build_query(array_merge(request()->except('transmission','page'),['transmission'=>$trans['value']])) }}"
                                       class="pill-option {{ $selectedTrans == $trans['value'] ? 'active' : '' }}">
                                        {{ $trans['icon'] }} {{ $trans['value'] }}
                                    </a>
                                    @endforeach
                                    @if($selectedTrans)
                                    <a href="{{ $baseUrl.'?'.http_build_query(request()->except('transmission','page')) }}"
                                       class="pill-option" style="border-style:dashed;color:#999;">✕ Clear</a>
                                    @endif
                                </div>
                            </div>
                        </div>

                        {{-- 7. CONDITION --}}
                        @php
                            $conditions = [
                                ['value'=>'Brand New',    'color'=>'#2ecc71','desc'=>'Factory fresh'],
                                ['value'=>'Unregistered', 'color'=>'#3498db','desc'=>'Imported, unused'],
                                ['value'=>'Used',         'color'=>'#e67e22','desc'=>'Pre-owned'],
                                ['value'=>'Reconditioned','color'=>'#9b59b6','desc'=>'Restored to good condition'],
                            ];
                            $selectedCondition = request('condition');
                        @endphp
                        <div class="filter-accordion">
                            <button class="filter-acc-trigger {{ $selectedCondition ? 'active' : '' }}" onclick="toggleAccordion(this)">
                                <span class="filter-acc-title"><i class="fas fa-star"></i> Condition</span>
                                <span class="filter-acc-meta">
                                    @if($selectedCondition)<span class="filter-selected-count">1</span>@endif
                                    <i class="fas fa-chevron-down filter-acc-arrow"></i>
                                </span>
                            </button>
                            <div class="filter-acc-body {{ $selectedCondition ? 'open' : '' }}">
                                <div class="condition-list">
                                    @foreach($conditions as $cond)
                                    <a href="{{ $baseUrl.'?'.http_build_query(array_merge(request()->except('condition','page'),['condition'=>$cond['value']])) }}"
                                       class="condition-item {{ $selectedCondition == $cond['value'] ? 'active' : '' }}">
                                        <div>
                                            <div class="condition-name">{{ $cond['value'] }}</div>
                                            <div style="font-size:.7rem;color:#aaa;margin-top:1px;">{{ $cond['desc'] }}</div>
                                        </div>
                                        @if($selectedCondition == $cond['value'])
                                            <i class="fas fa-check-circle" style="color:#ff6b00;font-size:.9rem;"></i>
                                        @else
                                            <div class="condition-dot" style="background:{{ $cond['color'] }};opacity:.4;"></div>
                                        @endif
                                    </a>
                                    @endforeach
                                </div>
                                @if($selectedCondition)
                                <a href="{{ $baseUrl.'?'.http_build_query(request()->except('condition','page')) }}"
                                   class="pill-option mt-2 d-inline-block" style="border-style:dashed;color:#999;">
                                    ✕ Clear condition
                                </a>
                                @endif
                            </div>
                        </div>

                        {{-- Mobile show results --}}
                        <div class="filter-apply-sticky">
                            <a href="#" onclick="closeMobileFilter()">
                                <i class="fas fa-check me-2"></i> Show {{ $vehicles->total() }} Results
                            </a>
                        </div>

                    </div>{{-- end .filter-panel --}}
                </div>
                {{-- ══ END LEFT ══ --}}

                {{-- ══ RIGHT: LISTINGS ══ --}}
                <div class="col-lg-9">

                    {{-- Sort bar --}}
                    <div class="listings-header d-flex justify-content-between align-items-center mb-3">
                        <div class="results-count fw-semibold text-muted">
                            <strong>{{ $vehicles->total() }}</strong> {{ $category?->name ?? 'Vehicles' }} found
                        </div>
                        <form id="sort-form" method="GET"
                              action="{{ $category ? route('category.show', $category->id) : route('allCategory') }}">
                            @foreach(request()->except('sort','page') as $key => $val)
                                <input type="hidden" name="{{ $key }}" value="{{ $val }}">
                            @endforeach
                            <div class="input-group">
                                <label for="sort" class="input-group-text">Sort By:</label>
                                <select name="sort" id="sort" class="form-select" onchange="this.form.submit()">
                                    <option value="latest"     {{ request('sort','latest') == 'latest'    ? 'selected' : '' }}>Latest</option>
                                    <option value="price_asc"  {{ request('sort') == 'price_asc'          ? 'selected' : '' }}>Price: Low to High</option>
                                    <option value="price_desc" {{ request('sort') == 'price_desc'         ? 'selected' : '' }}>Price: High to Low</option>
                                    <option value="year_desc"  {{ request('sort') == 'year_desc'          ? 'selected' : '' }}>Year: Newest First</option>
                                </select>
                            </div>
                        </form>
                    </div>

                    {{-- Vehicle cards --}}
                    <div class="row">
                        @forelse($vehicles as $vehicle)
                        <div class="col-lg-4 col-md-6 mb-4">
                            <div class="car-card">
                                <div class="vehicle-image-container" style="position:relative;">
                                    @php $image = $vehicle->images->first(); @endphp
                                    <img src="{{ $image?->path ? asset('storage/'.$image->path) : asset('frontend/defaults/no-image.jpg') }}"
                                         alt="{{ $vehicle->title ?? $vehicle->make.' '.$vehicle->model }}"
                                         style="width:100%;height:180px;object-fit:cover;border-radius:8px;">
                                    <button class="favorite-heart-btn"
                                            data-vehicle-id="{{ $vehicle->id }}"
                                            onclick="toggleFavorite(this, {{ $vehicle->id }})"
                                            title="Add to favorites">
                                        <i class="far fa-heart" id="fav-icon-{{ $vehicle->id }}"></i>
                                    </button>
                                </div>
                                <div class="car-card-body">
                                    <h5 class="car-title">{{ $vehicle->title ?? $vehicle->make.' '.$vehicle->model }}</h5>
                                    <div class="car-price">Rs {{ number_format($vehicle->price) }}</div>
                                    <div class="car-meta">
                                        <div><i class="fas fa-calendar"></i> {{ $vehicle->year }}</div>
                                        <div><i class="fas fa-tachometer-alt"></i> {{ number_format($vehicle->mileage) }} km</div>
                                        <div><i class="fas fa-map-marker-alt"></i> {{ $vehicle->contact_location }}</div>
                                    </div>
                                    <button class="btn btn-sm btn-outline-secondary share-btn w-100 mt-2"
                                            data-vehicle-id="{{ $vehicle->id }}"
                                            data-vehicle-title="{{ $vehicle->title ?? $vehicle->make.' '.$vehicle->model }}"
                                            data-vehicle-url="{{ route('vehicle.details', $vehicle->id) }}"
                                            data-bs-toggle="modal"
                                            data-bs-target="#shareModal">
                                        <i class="fas fa-share-alt me-2"></i> Share
                                    </button>
                                    <div class="card-buttons">
                                        <a href="{{ route('vehicle.details', $vehicle->id) }}" class="btn-view">View Details</a>
                                    <button class="btn btn-outline-success btn-sm" 
                                            style="width:auto;margin-top:0;"
                                            onclick="contactSeller({{ $vehicle->id }}, '{{ $vehicle->contact_phone }}', '{{ $vehicle->contact_name ?? $vehicle->user->name ?? 'Seller' }}')">
                                        <i class="fab fa-whatsapp"></i>
                                    </button>                                    </div>
                                </div>
                            </div>
                        </div>
                        @empty
                        <div class="col-12">
                            <div class="alert alert-info text-center py-5">
                                <i class="fas fa-search fa-2x mb-3 d-block text-muted"></i>
                                <strong>No vehicles found.</strong><br>
                                <small class="text-muted">Try adjusting your filters or search term.</small>
                            </div>
                        </div>
                        @endforelse
                    </div>

                    {{-- Pagination --}}
                    @if($vehicles->hasPages())
                    <nav>
                        <ul class="pagination justify-content-center">
                            @if($vehicles->onFirstPage())
                                <li class="page-item disabled"><span class="page-link"><i class="fas fa-chevron-left"></i></span></li>
                            @else
                                <li class="page-item"><a class="page-link" href="{{ $vehicles->previousPageUrl() }}"><i class="fas fa-chevron-left"></i></a></li>
                            @endif
                            @foreach(range(1, $vehicles->lastPage()) as $page)
                                <li class="page-item {{ $page == $vehicles->currentPage() ? 'active' : '' }}">
                                    <a class="page-link" href="{{ $vehicles->url($page) }}">{{ $page }}</a>
                                </li>
                            @endforeach
                            @if($vehicles->hasMorePages())
                                <li class="page-item"><a class="page-link" href="{{ $vehicles->nextPageUrl() }}"><i class="fas fa-chevron-right"></i></a></li>
                            @else
                                <li class="page-item disabled"><span class="page-link"><i class="fas fa-chevron-right"></i></span></li>
                            @endif
                        </ul>
                    </nav>
                    @endif

                </div>
                {{-- ══ END RIGHT ══ --}}

            </div>
        </div>
    </section>

    {{-- Share Modal --}}
    <div class="modal fade" id="shareModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title"><i class="fas fa-share-alt me-2"></i> Share This Vehicle</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="text-center mb-3"><h6 id="shareVehicleTitle" class="fw-bold"></h6></div>
                    <div class="input-group mb-3">
                        <input type="text" class="form-control" id="shareUrl" readonly>
                        <button class="btn btn-outline-primary" type="button" id="copyUrlBtn" onclick="copyShareUrl()">
                            <i class="fas fa-copy"></i> Copy
                        </button>
                    </div>
                    <div class="row g-2">
                        <div class="col-6"><a href="#" id="shareWhatsApp"  target="_blank" class="btn btn-success  w-100 social-btn"><i class="fab fa-whatsapp me-2"></i> WhatsApp</a></div>
                        <div class="col-6"><a href="#" id="shareFacebook"  target="_blank" class="btn btn-primary  w-100 social-btn"><i class="fab fa-facebook me-2"></i> Facebook</a></div>
                        <div class="col-6"><a href="#" id="shareTwitter"   target="_blank" class="btn btn-info     w-100 social-btn text-white"><i class="fab fa-twitter me-2"></i> Twitter</a></div>
                        <div class="col-6"><a href="#" id="shareEmail"     target="_blank" class="btn btn-secondary w-100 social-btn"><i class="fas fa-envelope me-2"></i> Email</a></div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
{{-- Contact Options Modal --}}
<div class="modal fade" id="contactOptionsModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">
                    <i class="fas fa-phone-alt me-2"></i> Contact Seller
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center py-4">
                <div id="sellerContactInfo" class="mb-4">
                    <!-- Will be populated via JavaScript -->
                </div>
                
                <div class="d-grid gap-3">
                    {{-- WhatsApp Option --}}
                    <a href="#" id="whatsappLink" target="_blank" class="btn btn-success btn-lg" style="display: none;">
                        <i class="fab fa-whatsapp me-2"></i> Chat on WhatsApp
                    </a>
                    
                    {{-- Regular Call Option --}}
                    <a href="#" id="phoneLink" class="btn btn-primary btn-lg">
                        <i class="fas fa-phone-alt me-2"></i> Call Now
                    </a>
                    
                    {{-- Copy Number Option --}}
                    <button class="btn btn-outline-secondary" onclick="copyPhoneNumber()">
                        <i class="fas fa-copy me-2"></i> Copy Phone Number
                    </button>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/js/bootstrap.bundle.min.js"></script>
    <script>
    // ── Promoted section tab filter ──
    document.querySelectorAll('.promo-tab').forEach(tab => {
        tab.addEventListener('click', function () {
            document.querySelectorAll('.promo-tab').forEach(t => t.classList.remove('active'));
            this.classList.add('active');

            const filter = this.dataset.promoFilter;
            document.querySelectorAll('.promo-item').forEach(card => {
                if (filter === 'all' || card.dataset.promoType === filter) {
                    card.style.display = '';
                } else {
                    card.style.display = 'none';
                }
            });
        });
    });

    // ── Filter accordion ──
    function toggleAccordion(trigger) {
        const body = trigger.nextElementSibling;
        const isOpen = body.classList.contains('open');
        body.classList.toggle('open', !isOpen);
        trigger.classList.toggle('active', !isOpen);
    }

    // ── Search within category list ──
    function filterOptions(input, listId) {
        const q = input.value.toLowerCase();
        document.querySelectorAll('#' + listId + ' .filter-option-item').forEach(item => {
            const label = item.querySelector('.filter-opt-label')?.textContent.toLowerCase() || '';
            item.style.display = label.includes(q) ? '' : 'none';
        });
    }

    // ── Mobile filter drawer ──
    const filterPanel   = document.getElementById('filterPanel');
    const filterOverlay = document.getElementById('filterOverlay');
    const mobileToggle  = document.getElementById('mobileFilterToggle');

    mobileToggle?.addEventListener('click', () => {
        filterPanel.classList.add('mobile-open');
        filterOverlay.classList.add('active');
        document.body.style.overflow = 'hidden';
    });
    filterOverlay?.addEventListener('click', closeMobileFilter);

    function closeMobileFilter() {
        filterPanel.classList.remove('mobile-open');
        filterOverlay.classList.remove('active');
        document.body.style.overflow = '';
    }

    // ── Share modal ──
    document.querySelectorAll('.share-btn').forEach(btn => {
        btn.addEventListener('click', function () {
            const title = this.dataset.vehicleTitle;
            const url   = window.location.origin + this.dataset.vehicleUrl;
            const enc   = encodeURIComponent(url);
            const txt   = encodeURIComponent('Check out this vehicle: ' + title);
            document.getElementById('shareVehicleTitle').textContent = title;
            document.getElementById('shareUrl').value = url;
            document.getElementById('shareWhatsApp').href  = 'https://wa.me/?text=' + txt + '%20' + enc;
            document.getElementById('shareFacebook').href  = 'https://www.facebook.com/sharer/sharer.php?u=' + enc;
            document.getElementById('shareTwitter').href   = 'https://twitter.com/intent/tweet?text=' + txt + '&url=' + enc;
            document.getElementById('shareEmail').href     = 'mailto:?subject=' + encodeURIComponent(title) + '&body=' + txt + '%20' + enc;
        });
    });

    function copyShareUrl() {
        const input = document.getElementById('shareUrl');
        input.select(); input.setSelectionRange(0, 99999);
        document.execCommand('copy');
        const btn = document.getElementById('copyUrlBtn');
        btn.innerHTML = '<i class="fas fa-check"></i> Copied!';
        btn.classList.replace('btn-outline-primary','btn-success');
        setTimeout(() => {
            btn.innerHTML = '<i class="fas fa-copy"></i> Copy';
            btn.classList.replace('btn-success','btn-outline-primary');
        }, 2000);
    }

    // ── Favourites ──
    document.addEventListener('DOMContentLoaded', () => {
        @auth checkUserFavorites(); @endauth
    });

    function checkUserFavorites() {
        fetch('/favorites/check-status', {
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json'
            }
        })
        .then(r => r.json())
        .then(data => {
            (data.favorites || []).forEach(id => {
                const icon = document.getElementById('fav-icon-' + id);
                if (icon) {
                    icon.classList.replace('far','fas');
                    icon.closest('.favorite-heart-btn, .promo-heart-btn')?.classList.add('active');
                }
            });
        })
        .catch(() => {});
    }

    function toggleFavorite(button, vehicleId) {
        @guest
            window.location.href = '{{ route("login") }}?redirect=' + encodeURIComponent(window.location.href);
            return;
        @endguest
        button.disabled = true;
        fetch('/favorites/toggle', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json'
            },
            body: JSON.stringify({ vehicle_id: vehicleId })
        })
        .then(r => r.json())
        .then(data => {
            const icon = document.getElementById('fav-icon-' + vehicleId);
            if (data.status === 'added') {
                icon.classList.replace('far','fas');
                button.classList.add('active');
                showNotification('Added to favorites!', 'success');
            } else {
                icon.classList.replace('fas','far');
                button.classList.remove('active');
                showNotification('Removed from favorites!', 'info');
            }
        })
        .catch(() => showNotification('Something went wrong!', 'error'))
        .finally(() => { button.disabled = false; });
    }

    function showNotification(message, type) {
        const colors = { success:'#28a745', info:'#17a2b8', error:'#dc3545' };
        const n = document.createElement('div');
        n.style.cssText = 'position:fixed;top:20px;right:20px;padding:12px 24px;background:' + colors[type] + ';color:white;border-radius:5px;box-shadow:0 2px 10px rgba(0,0,0,.1);z-index:9999;';
        n.textContent = message;
        document.body.appendChild(n);
        setTimeout(() => n.remove(), 3000);
    }

    // ── Contact Seller Function ──
function contactSeller(vehicleId, phoneNumber, sellerName) {
    // Clean the phone number
    const cleanNumber = phoneNumber.replace(/\D/g, '');
    
    // Format for WhatsApp (Sri Lanka: add 94 if number starts with 0)
    let whatsappNumber = cleanNumber;
    if (cleanNumber.startsWith('0')) {
        whatsappNumber = '94' + cleanNumber.substring(1);
    } else if (cleanNumber.length === 9) {
        whatsappNumber = '94' + cleanNumber;
    }
    
    // Check if it's likely a mobile number (starts with 94 followed by 7)
    const isMobile = whatsappNumber.startsWith('947');
    
    // Update modal content
    const modalBody = document.getElementById('sellerContactInfo');
    modalBody.innerHTML = `
        <div class="mb-3">
            <h6 class="fw-bold">${sellerName}</h6>
            <p class="text-muted mb-1">Contact Number:</p>
            <h5 class="text-primary">${phoneNumber}</h5>
            ${isMobile ? '<span class="badge bg-success"><i class="fab fa-whatsapp me-1"></i> WhatsApp Available</span>' : ''}
        </div>
    `;
    
    // Update WhatsApp link if available
    const whatsappLink = document.getElementById('whatsappLink');
    if (isMobile) {
        whatsappLink.style.display = 'block';
        whatsappLink.href = `https://wa.me/${whatsappNumber}?text=${encodeURIComponent('Hello, I am interested in your vehicle posted on Vehicle Marketplace.')}`;
    } else {
        whatsappLink.style.display = 'none';
    }
    
    // Update phone link
    const phoneLink = document.getElementById('phoneLink');
    phoneLink.href = `tel:${phoneNumber}`;
    
    // Store phone number for copy function
    window.currentPhoneNumber = phoneNumber;
    
    // Show modal
    new bootstrap.Modal(document.getElementById('contactOptionsModal')).show();
}

// ── Copy Phone Number ──
function copyPhoneNumber() {
    if (window.currentPhoneNumber) {
        navigator.clipboard.writeText(window.currentPhoneNumber).then(() => {
            showNotification('Phone number copied!', 'success');
        }).catch(() => {
            showNotification('Failed to copy', 'error');
        });
    }
}
    </script>
</body>
</html>