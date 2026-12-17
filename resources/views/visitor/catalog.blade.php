@extends('layouts.visitor')

@section('title', 'Boot Catalog - Yanto Shoes Bali | Handcrafted Genuine Leather Boots')
@section('meta_description', 'Browse our complete catalog of handcrafted genuine leather cowboy boots, ankle boots, and bespoke footwear made in Bali. Order online or visit our Bali stores.')

@section('content')

  <!-- Announcement Bar -->
  <div class="announcement-bar" id="announcement-bar">
    <button class="ann-prev" id="ann-prev" aria-label="Previous">&#8249;</button>
    <div class="ann-messages">
      <span class="ann-msg active">FREE SIZING CONSULTATION &#x2022; CUSTOM MADE IN 7 DAYS</span>
      <span class="ann-msg">WORLDWIDE EXPRESS SHIPPING ON ALL CATALOG ORDERS</span>
      <span class="ann-msg">VISIT OUR BALI STORES: LEGIAN &bull; CANGGU &bull; ULUWATU</span>
    </div>
    <button class="ann-next" id="ann-next" aria-label="Next">&#8250;</button>
  </div>

  <!-- Navigation -->
  <nav class="navbar scrolled" id="navbar">
    <a href="{{ route('visitor.home') }}" class="nav-logo">
      <img src="{{ asset('images/yanto-logo.png') }}" alt="Yanto Shoes Bali Logo" class="logo-img" />
      <span class="logo-text">YANTO SHOES BALI</span>
    </a>

    <div class="nav-links">
      <a href="{{ route('visitor.home') }}" class="nav-link">Home</a>
      <a href="{{ route('visitor.home') }}#about" class="nav-link">Our Story</a>
      <a href="{{ route('visitor.catalog') }}" class="nav-link active">Catalog</a>
      <a href="{{ route('visitor.home') }}#custom" class="nav-link">Custom Order</a>
      <a href="{{ route('visitor.home') }}#stores" class="nav-link">Stores</a>
      <a href="{{ route('visitor.home') }}#testimonials" class="nav-link">Reviews</a>
    </div>

    <div class="nav-right">
      <a href="https://facebook.com/yantoshoesbali" target="_blank" class="nav-icon" aria-label="Facebook">
        <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/></svg>
      </a>
      <a href="https://www.instagram.com/yantoshoes_bali/" target="_blank" class="nav-icon" aria-label="Instagram">
        <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"/><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"/></svg>
      </a>
      <a href="https://www.tiktok.com/@yantoshoesbali" target="_blank" class="nav-icon" aria-label="TikTok">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M12.525.02c1.31-.02 2.61-.01 3.91-.02.08 1.53.63 3.09 1.75 4.17 1.12 1.11 2.7 1.62 4.24 1.79v4.03c-1.44-.05-2.89-.35-4.2-.97-.57-.26-1.1-.59-1.62-.93-.01 2.92.01 5.84-.02 8.75-.08 1.4-.54 2.79-1.35 3.94-1.31 1.92-3.58 3.17-5.91 3.21-1.43.08-2.86-.31-4.08-1.03-2.02-1.19-3.44-3.37-3.65-5.71-.02-.5-.03-1-.01-1.49.18-1.9 1.12-3.72 2.58-4.96 1.66-1.44 3.98-2.13 6.15-1.72.02 1.48-.04 2.96-.04 4.44-.99-.32-2.15-.23-3.02.37-.63.41-1.11 1.04-1.36 1.75-.21.51-.24 1.07-.14 1.61.24 1.64 1.82 3.02 3.5 2.87 1.12-.01 2.19-.66 2.77-1.61.19-.33.4-.67.41-1.06.1-1.79.06-3.57.07-5.36.01-4.03-.01-8.05.02-12.07z"/></svg>
      </a>
      <a href="https://wa.me/6281353055475" target="_blank" class="nav-icon" aria-label="WhatsApp">
        <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"/></svg>
      </a>
    </div>

    <button class="hamburger" id="hamburger" aria-label="Menu">
      <span></span><span></span><span></span>
    </button>
  </nav>

  <!-- Mobile Nav -->
  <div class="mobile-nav" id="mobile-nav">
    <a href="{{ route('visitor.home') }}" class="mobile-nav-link">Home</a>
    <a href="{{ route('visitor.home') }}#about" class="mobile-nav-link">Our Story</a>
    <a href="{{ route('visitor.catalog') }}" class="mobile-nav-link active">Catalog</a>
    <a href="{{ route('visitor.home') }}#custom" class="mobile-nav-link">Custom Order</a>
    <a href="{{ route('visitor.home') }}#stores" class="mobile-nav-link">Stores &amp; Maps</a>
    <a href="{{ route('visitor.home') }}#testimonials" class="mobile-nav-link">Testimonials</a>
    <div class="mobile-nav-socials">
      <a href="https://facebook.com/yantoshoesbali" target="_blank">Facebook</a>
      <a href="https://www.instagram.com/yantoshoes_bali/" target="_blank">Instagram</a>
      <a href="https://www.tiktok.com/@yantoshoesbali" target="_blank">TikTok</a>
      <a href="https://wa.me/6281353055475" target="_blank">WhatsApp</a>
    </div>
  </div>

  <!-- Catalog Hero Header -->
  <header class="catalog-hero-header">
    <div class="catalog-hero-bg">
      <img src="{{ asset('images/hero_boots.png') }}" alt="Yanto Shoes Bali Catalog" />
      <div class="catalog-hero-overlay"></div>
    </div>
    <div class="container catalog-hero-content">
      <div class="catalog-breadcrumb">
        <a href="{{ route('visitor.home') }}">Home</a>
        <span>/</span>
        <span class="current">Boot Catalog</span>
      </div>
      <p class="section-eyebrow">Handcrafted Leather Footwear</p>
      <h1 class="catalog-page-title">The Complete Boot <em>Catalog</em></h1>
      <p class="catalog-page-subtitle">
        Every pair is individually handcrafted in Bali from 100% genuine full-grain leather. Choose from our curated catalog designs or request bespoke customizations.
      </p>
      <div class="catalog-hero-badges">
        <span class="badge-pill">&#x2713; 100% Genuine Leather</span>
        <span class="badge-pill">&#x2713; Custom Sizing (EU 35 â€“ 46)</span>
        <span class="badge-pill">&#x2713; 7-Day Turnaround</span>
        <span class="badge-pill">&#x2713; Worldwide Shipping</span>
      </div>
    </div>
  </header>

  <!-- Catalog Main Content -->
  <main class="catalog-main-section">
    <div class="container">

      <!-- Catalog Toolbar -->
      <div class="catalog-toolbar">
        <div class="catalog-result-info">
          @if($products->total() > 0)
            Showing <strong>{{ $products->firstItem() }}&ndash;{{ $products->lastItem() }}</strong> of <strong>{{ $products->total() }}</strong> products
          @else
            Showing <strong>0</strong> products
          @endif
          @if(!empty($search))
            <span class="catalog-search-tag">
              for &ldquo;{{ $search }}&rdquo;
              <a href="{{ route('visitor.catalog') }}" class="catalog-search-clear" aria-label="Clear search">&times;</a>
            </span>
          @endif
        </div>

        <form action="{{ route('visitor.catalog') }}" method="GET" class="catalog-search-wrap">
          <svg class="search-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
          <input type="text" name="search" id="catalog-search-input" class="catalog-search-input" value="{{ $search ?? '' }}" placeholder="Search by model, leather, or series..." />
          @if(!empty($search))
            <a href="{{ route('visitor.catalog') }}" class="catalog-search-reset" aria-label="Reset search">&times;</a>
          @endif
        </form>
      </div>

      <!-- Products Grid -->
      @if($products->count() > 0)
        <div class="catalog-products-grid" id="catalog-grid">
          @foreach($products as $product)
            @php
              $productImg = $product->primary_image ?? $product->image ?? 'images/product_tan.png';
            @endphp
            <div class="catalog-card"
                 data-name="{{ $product->name }}"
                 data-custom-measurement="{{ json_encode($product->custom_measurment) }}"
                 data-custom-guide="{{ json_encode($product->custom_guide) }}">
              <div class="catalog-card-media">
                <img src="{{ asset($productImg) }}" alt="{{ $product->name }}" loading="lazy" />
                <div class="catalog-card-hover">
                  <a href="javascript:void(0)" onclick="openWaOrderModal('{{ addslashes($product->name) }}', {{ json_encode($product->custom_measurment) }}, {{ json_encode($product->custom_guide) }})" class="btn-card-order">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"/></svg>
                    Order via WhatsApp
                  </a>
                </div>
              </div>
              <div class="catalog-card-body">
                @if(!empty($product->series))
                  <span class="catalog-series-tag">{{ $product->series }}</span>
                @endif
                <h3 class="catalog-boot-name">{{ $product->name }}</h3>
                <p class="catalog-boot-specs">{{ $product->leather ?? 'Genuine Full Grain Leather' }} &bull; {{ $product->turnaround ?? 'Turnaround 7 Days' }}</p>
                <div class="catalog-card-footer">
                  <span class="boot-availability">Made to Order / In Stock</span>
                  <a href="javascript:void(0)" onclick="openWaOrderModal('{{ addslashes($product->name) }}', {{ json_encode($product->custom_measurment) }}, {{ json_encode($product->custom_guide) }})" class="catalog-inquire-link">Inquire &rarr;</a>
                </div>
              </div>
            </div>
          @endforeach
        </div>

        @if($products->hasPages())
          @php
            $currentPage = $products->currentPage();
            $lastPage = $products->lastPage();
            $startPage = max(1, $currentPage - 2);
            $endPage = min($lastPage, $currentPage + 2);
          @endphp
          <nav class="catalog-pagination" aria-label="Catalog pagination">
            <ul class="pagination-list">
              {{-- Previous --}}
              <li>
                @if($products->onFirstPage())
                  <span class="pagination-link disabled" aria-disabled="true">&lsaquo; Prev</span>
                @else
                  <a class="pagination-link" href="{{ $products->previousPageUrl() }}" rel="prev">&lsaquo; Prev</a>
                @endif
              </li>

              {{-- First page + ellipsis --}}
              @if($startPage > 1)
                <li>
                  <a class="pagination-link" href="{{ $products->url(1) }}">1</a>
                </li>
                @if($startPage > 2)
                  <li><span class="pagination-ellipsis">&hellip;</span></li>
                @endif
              @endif

              {{-- Page window --}}
              @for($page = $startPage; $page <= $endPage; $page++)
                <li>
                  @if($page === $currentPage)
                    <span class="pagination-link active" aria-current="page">{{ $page }}</span>
                  @else
                    <a class="pagination-link" href="{{ $products->url($page) }}">{{ $page }}</a>
                  @endif
                </li>
              @endfor

              {{-- Last page + ellipsis --}}
              @if($endPage < $lastPage)
                @if($endPage < $lastPage - 1)
                  <li><span class="pagination-ellipsis">&hellip;</span></li>
                @endif
                <li>
                  <a class="pagination-link" href="{{ $products->url($lastPage) }}">{{ $lastPage }}</a>
                </li>
              @endif

              {{-- Next --}}
              <li>
                @if($products->hasMorePages())
                  <a class="pagination-link" href="{{ $products->nextPageUrl() }}" rel="next">Next &rsaquo;</a>
                @else
                  <span class="pagination-link disabled" aria-disabled="true">Next &rsaquo;</span>
                @endif
              </li>
            </ul>
          </nav>
        @endif
      @else
        <div class="catalog-empty-state">
          <h3>No products found</h3>
          @if(!empty($search))
            <p>We couldn&rsquo;t find any boots matching &ldquo;{{ $search }}&rdquo;. Try another keyword or view all products.</p>
            <a href="{{ route('visitor.catalog') }}" class="btn btn-primary">View All Products</a>
          @else
            <p>Our catalog is currently being updated. Contact us via WhatsApp for custom handcrafted boots.</p>
          @endif
        </div>
      @endif

      <!-- Custom Banner in Catalog -->
      <div class="catalog-custom-banner">
        <div class="custom-banner-content">
          <p class="section-eyebrow">Have a Custom Idea in Mind?</p>
          <h2 class="custom-banner-title">Bring Your Own Design <em>to Life</em></h2>
          <p class="custom-banner-desc">
            Send us a reference photo, sketch, or color idea via WhatsApp. We will help you select the exact leather and craft your personalized pair in 7 days.
          </p>
          <a href="https://wa.me/6281353055475?text=Hi%20Yanto%20Shoes%20Bali%2C%20I%20have%20a%20custom%20boot%20design%20I%20would%20like%20to%20discuss" target="_blank" class="btn btn-primary">
            Chat with Master Artisan
          </a>
        </div>
      </div>

      <!-- FAQ Section -->
      <div class="catalog-faq-section">
        <div class="section-header">
          <p class="section-eyebrow">Frequently Asked Questions</p>
          <h2 class="section-title">Ordering &amp; Sizing Guide</h2>
        </div>

        <div class="faq-grid">
          <div class="faq-item">
            <h4 class="faq-question">How does custom ordering work?</h4>
            <p class="faq-answer">Simply send us a message on WhatsApp with your preferred design from our catalog or your custom reference photos. We will guide you through taking your foot measurements, choose leather colors and heel types, and craft your pair in 7 days.</p>
          </div>
          <div class="faq-item">
            <h4 class="faq-question">What sizes do you offer?</h4>
            <p class="faq-answer">We offer all standard international shoe sizes from EU 35 to EU 46 (US Women 5-11, US Men 6-13), as well as custom bespoke sizing for wide feet, high insteps, or tailored calf widths.</p>
          </div>
          <div class="faq-item">
            <h4 class="faq-question">Do you ship worldwide?</h4>
            <p class="faq-answer">Yes! We regularly ship worldwide to Australia, the United States, the UK, Europe, and Asia using trusted express couriers (DHL / FedEx) with full tracking provided.</p>
          </div>
          <div class="faq-item">
            <h4 class="faq-question">Can I visit and try on boots in Bali?</h4>
            <p class="faq-answer">Absolutely. We have three stores in Legian, Canggu, and Uluwatu open daily from 10:00 AM to 6:00 PM with hundreds of ready-to-wear boots in stock.</p>
          </div>
        </div>
      </div>

    </div>
  </main>

  <!-- Footer -->
  <footer class="footer">
    <div class="container">
      <div class="footer-grid">
        <div class="footer-brand">
          <div class="footer-logo">
            <img src="{{ asset('images/yanto-logo.png') }}" alt="Yanto Shoes Bali Logo" class="footer-logo-img" />
            <span>YANTO SHOES BALI</span>
          </div>
          <p class="footer-tagline">Handcrafted Genuine Leather Cowboy Boots.<br/>Made with Pride in Bali, Indonesia Since 1990.</p>
          <div class="footer-socials">
            <a href="https://facebook.com/yantoshoesbali" target="_blank" class="social-link" aria-label="Facebook">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/></svg>
            </a>
            <a href="https://www.instagram.com/yantoshoes_bali/" target="_blank" class="social-link" aria-label="Instagram">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"/><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"/></svg>
            </a>
            <a href="https://www.tiktok.com/@yantoshoesbali" target="_blank" class="social-link" aria-label="TikTok">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M12.525.02c1.31-.02 2.61-.01 3.91-.02.08 1.53.63 3.09 1.75 4.17 1.12 1.11 2.7 1.62 4.24 1.79v4.03c-1.44-.05-2.89-.35-4.2-.97-.57-.26-1.1-.59-1.62-.93-.01 2.92.01 5.84-.02 8.75-.08 1.4-.54 2.79-1.35 3.94-1.31 1.92-3.58 3.17-5.91 3.21-1.43.08-2.86-.31-4.08-1.03-2.02-1.19-3.44-3.37-3.65-5.71-.02-.5-.03-1-.01-1.49.18-1.9 1.12-3.72 2.58-4.96 1.66-1.44 3.98-2.13 6.15-1.72.02 1.48-.04 2.96-.04 4.44-.99-.32-2.15-.23-3.02.37-.63.41-1.11 1.04-1.36 1.75-.21.51-.24 1.07-.14 1.61.24 1.64 1.82 3.02 3.5 2.87 1.12-.01 2.19-.66 2.77-1.61.19-.33.4-.67.41-1.06.1-1.79.06-3.57.07-5.36.01-4.03-.01-8.05.02-12.07z"/></svg>
            </a>
            <a href="https://wa.me/6281353055475" target="_blank" class="social-link" aria-label="WhatsApp">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"/></svg>
            </a>
          </div>
        </div>

        <div class="footer-col">
          <h4 class="footer-heading">Catalog</h4>
          <ul>
            <li><a href="{{ route('visitor.catalog') }}">All Boots Catalog</a></li>
            <li><a href="{{ route('visitor.home') }}#custom">Custom Order</a></li>
            <li><a href="{{ route('visitor.home') }}#guides">Shoe Toe &amp; Leather Guide</a></li>
            <li><a href="{{ route('visitor.home') }}#stores">Visit Bali Stores</a></li>
          </ul>
        </div>

        <div class="footer-col">
          <h4 class="footer-heading">Quick Links</h4>
          <ul>
            <li><a href="{{ route('visitor.home') }}#about">Our Heritage</a></li>
            <li><a href="{{ route('visitor.home') }}#custom">Custom Order Process</a></li>
            <li><a href="{{ route('visitor.home') }}#stores">Bali Store Maps</a></li>
            <li><a href="{{ route('visitor.home') }}#testimonials">Customer Reviews</a></li>
            <li><a href="https://facebook.com/yantoshoesbali" target="_blank">Facebook Page</a></li>
          </ul>
        </div>

        <div class="footer-col">
          <h4 class="footer-heading">Contact &amp; Stores</h4>
          <ul>
            <li><a href="https://wa.me/6281353055475">+62 813 5305 5475</a></li>
            <li><a href="https://www.instagram.com/yantoshoes_bali/" target="_blank">@yantoshoes_bali</a></li>
            <li><span>Legian &#x2022; Canggu &#x2022; Uluwatu</span></li>
            <li><span>Open Daily: 10:00 AM â€“ 6:00 PM</span></li>
            <li><span>Worldwide Express Delivery</span></li>
          </ul>
        </div>
      </div>

      <div class="footer-bottom">
        <p>&copy; {{ date('Y') }} Yanto Shoes Bali. All rights reserved.</p>
        <p>Handcrafted Genuine Leather Footwear &bull; Bali, Indonesia</p>
      </div>
    </div>
  </footer>

<script>
  window.PRODUCTS_CUSTOM_MEASUREMENTS = {
    @if(isset($products))
      @foreach($products as $p)
        {!! json_encode($p->name) !!}: {!! json_encode($p->custom_measurment) !!},
      @endforeach
    @endif
  };
  window.PRODUCTS_CUSTOM_GUIDES = {
    @if(isset($products))
      @foreach($products as $p)
        {!! json_encode($p->name) !!}: {!! json_encode($p->custom_guide) !!},
      @endforeach
    @endif
  };
</script>

@include('visitor.partials.wa-modal')

@endsection

