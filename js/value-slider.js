// ========================================
// バリュースライダー - 自動再生機能付き
// ========================================

document.addEventListener('DOMContentLoaded', function() {
    const slides = document.querySelectorAll('.value-slide');
    const dots = document.querySelectorAll('.slider-dots .dot');
    let currentSlide = 0;
    let autoSlideInterval;
    
    // スライドを表示する関数
    function showSlide(index) {
        // 現在のスライドを非表示
        slides.forEach(slide => {
            slide.classList.remove('active');
            slide.classList.add('fade-out');
        });
        
        dots.forEach(dot => {
            dot.classList.remove('active');
        });
        
        // 少し遅延してから次のスライドを表示（スムーズな切り替え）
        setTimeout(() => {
            slides[index].classList.remove('fade-out');
            slides[index].classList.add('active');
            dots[index].classList.add('active');
        }, 100);
        
        currentSlide = index;
    }
    
    // 次のスライドへ
    function nextSlide() {
        let next = (currentSlide + 1) % slides.length;
        showSlide(next);
    }
    
    // 自動再生を開始
    function startAutoSlide() {
        autoSlideInterval = setInterval(nextSlide, 5000); // 5秒ごとに切り替え
    }
    
    // 自動再生を停止
    function stopAutoSlide() {
        clearInterval(autoSlideInterval);
    }
    
    // ドットクリックイベント
    dots.forEach((dot, index) => {
        dot.addEventListener('click', () => {
            stopAutoSlide();
            showSlide(index);
            startAutoSlide(); // 再度自動再生を開始
        });
    });
    
    // スライダーにホバーした時は自動再生を一時停止
    const sliderContainer = document.querySelector('.value-slider-container');
    if (sliderContainer) {
        sliderContainer.addEventListener('mouseenter', stopAutoSlide);
        sliderContainer.addEventListener('mouseleave', startAutoSlide);
    }
    
    // 初期化：自動再生開始
    startAutoSlide();
    
    // ページを離れる前にインターバルをクリア
    window.addEventListener('beforeunload', stopAutoSlide);
});