{{-- الصفحة الرئيسية --}}
@extends('layouts.site')

@section('title', 'الرئيسية')
@section('description', 'لقطة: منصة محلية للبيع والتبادل والتأجير بين الجيران')

@push('styles')
  <link rel="stylesheet" href="{{ asset('assets/css/home.css') }}?v=20261130">
  <!-- مكتبة AOS للحركة -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css">
@endpush

@section('content')
  <main>
    <!-- القسم الترحيبي + البحث -->
    <section class="hero">
      <div class="container hero__grid">
        <div class="hero__content">
          <h1 class="hero__title" data-aos="fade-up">فرصتك بين إيديك</h1>
          <p class="hero__subtitle" data-aos="fade-up" data-aos-delay="200">اكتشف أغراضاً مميزة بالقرب منك، للبيع أو التبادل أو التأجير، واستفد من فرص جديدة لإعادة الاستخدام</p>

          <form class="search-box" method="GET" action="{{ route('search') }}" role="search" data-aos="fade-up" data-aos-delay="400">
            <div class="search-field search-field--keyword">
              <x-icon name="search" />
              <label for="search-keyword" class="sr-only">عن ماذا تبحث؟</label>
              <input type="search" id="search-keyword" name="q" placeholder="ماذا تريد أن تجد؟" autocomplete="off">
            </div>

            <div class="search-field search-field--area">
              <x-icon name="map-pin" />
              <div class="search-field__stack">
                <label for="search-area">ابحث بالقرب من</label>
                <input type="text" id="search-area" value="{{ $center['label'] }}" readonly>
              </div>
            </div>

            <button type="submit" class="btn btn--primary"><x-icon name="search" />ابحث الآن</button>

            <div class="deal-filter">
              <span>أظهر لي:</span>
              <label class="chip chip--check"><input type="checkbox" name="types[]" value="sale">للبيع</label>
              <label class="chip chip--check"><input type="checkbox" name="types[]" value="exchange">للتبادل</label>
              <label class="chip chip--check"><input type="checkbox" name="types[]" value="rent">للتأجير</label>
            </div>
          </form>

          <ul class="hero__features">
            <li><x-icon name="users" />تواصل مباشر مع الجيران</li>
            <li><x-icon name="lock" />موقع تقريبي محفوظ</li>
            <li><x-icon name="star" />تقييمات موثوقة</li>
          </ul>
        </div>

        <div class="hero__visual" data-aos="fade-left" data-aos-delay="300" aria-hidden="true">
          <div class="hero__shape hero__shape--olive"></div>
          <div class="hero__shape hero__shape--beige"></div>
          <img class="hero__float hero__float--right" src="{{ asset('assets/images/items/coffee.jpg') }}" alt="">
          <img class="hero__float hero__float--left" src="{{ asset('assets/images/items/helmet.jpg') }}" alt="">
          <img class="hero__float hero__float--left-small" src="{{ asset('assets/images/items/camera.jpg') }}" alt="">
        </div>
      </div>
    </section>

    <div class="container">
      <!-- التصنيفات -->
      <section class="section section--first" id="categories-section">
        <div class="section-head" >
          <h2 class="section-title section-title--sm">استكشف حسب التصنيف</h2>
          <a href="{{ route('search') }}" class="link">عرض الكل <x-icon name="chevron-left" /></a>
        </div>
        <div class="categories" data-aos="fade-up" data-aos-duration="700">
          @foreach ($categories as $category)
            <a class="category-card" href="{{ route('search', ['category' => $category->id]) }}">
              <span class="category-card__icon">
                @switch($category->category_name)
                  @case('إلكترونيات')<x-icon name="laptop" />@break
                  @case('هواتف وأجهزة لوحية')<x-icon name="smartphone" />@break
                  @case('أجهزة منزلية')<x-icon name="washing-machine" />@break
                  @case('أثاث')<x-icon name="armchair" />@break
                  @case('ملابس وأحذية')<x-icon name="shirt" />@break
                  @case('كتب وقرطاسية')<x-icon name="book-open" />@break
                  @case('أدوات وعدد')<x-icon name="wrench" />@break
                  @case('رياضة ورحلات')<x-icon name="tent" />@break
                  @case('مستلزمات أطفال')<x-icon name="baby" />@break
                  @case('دراجات ومركبات')<x-icon name="bicycle" />@break
                  @case('آلات موسيقية')<x-icon name="guitar" />@break
                  @default<x-icon name="package" />
                @endswitch
              </span>
              <span>{{ $category->category_name }}</span>
            </a>
          @endforeach
        </div>
      </section>

      <!-- قريب منك -->
      <section class="section" id="nearby">
        <div class="section-head" data-aos="fade-up">
          <div>
            <h2 class="section-title">قريب منك <x-icon name="map-pin" /></h2>
            <p class="section-subtitle">أغراض متوفرة على بعد خطوات منك ({{ $center['label'] }})</p>
          </div>
          <a href="{{ route('search', ['sort' => 'nearest']) }}" class="link">عرض الكل <x-icon name="chevron-left" /></a>
        </div>
        <div class="items-grid">
          @forelse ($nearby as $item)
            @include('partials.item-card', ['item' => $item])
          @empty
            <div class="empty-state">
              <x-icon name="search" />
              <p>لا توجد إعلانات قريبة منك حالياً. كن أول من يعرض غرضاً في حيك!</p>
            </div>
          @endforelse
        </div>
      </section>

      <!-- أضيف حديثاً -->
      <section class="section" id="latest">
        <div class="section-head" data-aos="fade-up">
          <div>
            <h2 class="section-title">أُضيف حديثاً <x-icon name="clock" /></h2>
            <p class="section-subtitle">أحدث الإعلانات في منطقتك وما حولها</p>
          </div>
          <a href="{{ route('search', ['sort' => 'newest', 'radius' => 20]) }}" class="link">عرض الكل <x-icon name="chevron-left" /></a>
        </div>
        <div class="items-grid">
          @forelse ($latest as $item)
            @include('partials.item-card', ['item' => $item])
          @empty
            <div class="empty-state">
              <x-icon name="package" />
              <p>لا توجد إعلانات بعد.</p>
            </div>
          @endforelse
        </div>
      </section>

      <!-- كيف يعمل لقطة -->
      <section class="how" id="how-it-works">
        <h2 class="how__title">كيف تعمل منصة لقطة؟</h2>
        <span class="how__eyebrow">خطوات بسيطة وواضحة</span>
        <p class="how__subtitle">تمتع بتجربة تداول وتأجير آمنة وسريعة مع جيرانك دون عناء الشحن أو المسافات الطويلة</p>

        <div class="timeline">
          <div class="timeline__item" data-aos="fade-up">
            <div class="timeline__icon"><x-icon name="search" /></div>
            <div class="timeline__content">
              <h3>تصفح ما حولك</h3>
              <p>ابحث عن الأغراض المتاحة في حيك أو منطقتك وحدد نوع العملية (شراء، تبادل، أو استئجار).</p>
            </div>
          </div>
          <div class="timeline__item" data-aos="fade-up" data-aos-delay="150">
            <div class="timeline__icon"><x-icon name="send" /></div>
            <div class="timeline__content">
              <h3>أرسل طلباً</h3>
              <p>أرسل طلبك للمالك، وبعد قبوله تظهر بيانات التواصل لتحديد موعد الاستلام.</p>
            </div>
          </div>
          <div class="timeline__item" data-aos="fade-up" data-aos-delay="300">
            <div class="timeline__icon"><x-icon name="check-circle" /></div>
            <div class="timeline__content">
              <h3>استلم وقيّم</h3>
              <p>عاين الغرض، أتمم العملية بأمان بالقرب منك، وشارك تقييمك للمجتمع المحلي.</p>
            </div>
          </div>
        </div>

        <div class="cta" data-aos="zoom-in">
          <div class="cta__text">
            <span class="cta__icon"><img src="{{ asset('assets/images/items/desk.jpg') }}" alt="غرض من الحي" /></span>
            <div class="mb-5">
              <h3>لديك غرض لا تستخدمه؟</h3>
              <p>شاركه مع جيرانك الآن واكسب دخلاً إضافياً أو بادله بما يفيدك</p>
            </div>
          </div>          
          <a href="{{ route('items.create') }}" class="btn btn--primary">ابدأ بإضافة غرضك</a>
        </div>
      </section>
    </div>
  </main>
@endsection

@push('libraries')
  <script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>
@endpush

@push('scripts')
  <script src="{{ asset('assets/js/home.js') }}"></script>
@endpush
