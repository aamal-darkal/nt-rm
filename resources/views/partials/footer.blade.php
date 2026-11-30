{{-- الفوتر المطوّر: معلومات المنصة وروابط الاستكشاف والدعم --}}
<footer class="site-footer">
  <div class="container">
    <div class="site-footer__top">
      <div class="site-footer__about">
        <a href="{{ route('home') }}" class="brand">
          <img src="{{ asset('assets/images/logo.png') }}" alt="شعار لقطة">
          <span>لقطة</span>
        </a>
        <p>منصتك المحلية للبيع والتبادل والتأجير. اكتشف أغراضاً مفيدة بالقرب منك، وتواصل مع جيرانك بأمان وببساطة.</p>
        <div class="footer-trust">
          <span><x-icon name="shield" />موقع تقريبي يحافظ على الخصوصية</span>
          <span><x-icon name="repeat" />بيع وتبادل وتأجير بين الجيران</span>
        </div>
      </div>

      <nav class="footer-column" aria-label="استكشاف المنصة">
        <h2>استكشف لقطة</h2>
        <a href="{{ route('home') }}">الرئيسية</a>
        <a href="{{ route('home') }}#categories-section">تصنيفات الأغراض</a>
        <a href="{{ route('home') }}#nearby">الأغراض القريبة منك</a>
        <a href="{{ route('search') }}">البحث المتقدم</a>
      </nav>

      <nav class="footer-column" aria-label="خيارات التعامل">
        <h2>التعاملات</h2>
        <a href="{{ route('search', ['types' => ['sale']]) }}">بيع غرض</a>
        <a href="{{ route('search', ['types' => ['exchange']]) }}">تبادل غرض</a>
        <a href="{{ route('search', ['types' => ['rent']]) }}">تأجير غرض</a>
        <a href="{{ route('items.create') }}">أضف غرضك</a>
      </nav>

      <nav class="footer-column" aria-label="مساعدة ودعم">
        <h2>المساعدة والدعم</h2>
        <a href="{{ route('home') }}#how-it-works">كيف تعمل المنصة؟</a>
        <a href="#privacy">الخصوصية وحماية البيانات</a>
        <a href="#terms">الشروط والأحكام</a>
        <a href="mailto:contact@laqtah.app">contact@laqtah.app</a>
      </nav>
    </div>

    <div class="site-footer__bottom">
      <span>جميع الحقوق محفوظة © 2026 لقطة</span>
      <div class="footer-bottom-links">
        <a href="#terms">الشروط والأحكام</a>
        <a href="#privacy">سياسة الخصوصية</a>
      </div>
    </div>
  </div>
</footer>
