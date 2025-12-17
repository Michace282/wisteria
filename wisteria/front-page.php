<?php
/* Template Name: Front Page */
get_header();

$hero_title        = function_exists('get_field') ? get_field('hero_title') : '';
$hero_text         = function_exists('get_field') ? get_field('hero_text') : '';
$hero_button_text  = function_exists('get_field') ? get_field('hero_button_text') : '';
$hero_button_link  = function_exists('get_field') ? get_field('hero_button_link') : '';

$hero_title       = $hero_title ?: 'Найкращий магазин косметики';
$hero_text        = $hero_text ?: '100% натуральні інгредієнти без синтетичних добавок – ідеально для чутливої шкіри.';
$hero_button_text = $hero_button_text ?: 'В каталог';
$hero_button_link = $hero_button_link ?: '#';
?>
<main>
    <section class="hero-section">

      <div class="hero-left">
        <div class="hero-wrap">
          <div class="hero-slider">
    
            <!-- SLIDE 1 -->
            <div class="hero-slide hero-slide--active" data-slide="0">
              <div class="hero-slide__bg hero-slide__bg--1"></div>
    
              <div class="hero__inner">
                <div class="hero__content">
                  <h1 class="hero__title" data-i18n="hero_title">
                    <?php echo esc_html($hero_title); ?>
                  </h1>
                  <p class="hero__text" data-i18n="hero_text">
                    <?php echo esc_html($hero_text); ?>
                  </p>
                  <a href="<?php echo esc_url($hero_button_link); ?>" class="hero__button" data-i18n="hero_button"><?php echo esc_html($hero_button_text); ?></a>
                </div>
              </div>
            </div>
    
            <!-- SLIDE 2 -->
            <div class="hero-slide" data-slide="1">
              <div class="hero-slide__bg hero-slide__bg--2"></div>
    
              <div class="hero__inner">
                <div class="hero__content">
                  <h1 class="hero__title" data-i18n="hero_title">
                    Найкращий магазин косметики
                  </h1>
                  <p class="hero__text" data-i18n="hero_text">
                    100% натуральні інгредієнти без синтетичних добавок – ідеально для чутливої шкіри.
                  </p>
                  <a href="#" class="hero__button" data-i18n="hero_button">В каталог</a>
                </div>
              </div>
            </div>
    
            <!-- SLIDE 3 -->
            <div class="hero-slide" data-slide="2">
              <div class="hero-slide__bg hero-slide__bg--3"></div>
    
              <div class="hero__inner">
                <div class="hero__content">
                  <h1 class="hero__title" data-i18n="hero_title">
                    Найкращий магазин косметики
                  </h1>
                  <p class="hero__text" data-i18n="hero_text">
                    100% натуральні інгредієнти без 
                    синтетичних добавок – ідеально для чутливої шкіри.
                  </p>
                  <a href="#" class="hero__button" data-i18n="hero_button">В каталог</a>
                </div>
              </div>
            </div>
    
          </div>
        </div>
    
        <div class="hero__slider-dots">
          <button class="hero__dot hero__dot--active" data-slide-to="0"></button>
          <button class="hero__dot" data-slide-to="1"></button>
          <button class="hero__dot" data-slide-to="2"></button>
        </div>
      </div>
      <!-- ПРАВЫЙ ПРОМО-БЛОК -->
      <div class="hero-promo">
        <div class="hero-promo__bg"></div>
    
        <div class="hero-promo__content">
          <h2 class="hero-promo__title">Флюїди<br>для обличчя</h2>
    
          <a class="hero-promo__link" href="#">
            В каталог <span>›</span>
          </a>
        </div>
      </div>
    
    </section>
    
    <section class="bestsellers">
      <div class="container">
        <div class="bestsellers__top">
          <h2 class="bestsellers__title">Бестселери</h2>
          <a href="#" class="bestsellers__view-all">Переглянути всі</a>
        </div>
    
        <div class="bestsellers-slider">
          <button
            class="bestsellers-slider__arrow bestsellers-slider__arrow--prev"
            type="button">
            ‹
          </button>
    
          <div class="bestsellers-slider__viewport">
            <!-- СЛАЙД 1 -->
            <div class="bestsellers-slide bestsellers-slide--active" data-bestseller-slide="0">
              <!-- 4 карточки -->
              <article class="product-card">
                <div class="product-card__image-wrap">
                  <img src="img/product-1.jpg" alt="Neotivo Lift Face 5 мл" class="product-card__image">
                </div>
                <h3 class="product-card__title">
                  Neotivo Lift Face 5&nbsp;мл
                </h3>
                <div class="product-card__price-row">
                  <span class="product-card__price">4 963 грн.</span>
                </div>
                <div class="product-card__stock">Товар в наявності</div>
                <button class="product-card__btn" type="button">Купити</button>
              </article>
    
              <article class="product-card">
                <div class="product-card__image-wrap">
                  <img src="img/product-2.jpg" alt="Мезопрепарат EYE GLOW" class="product-card__image">
                </div>
                <h3 class="product-card__title">
                  Мезопрепарат EYE GLOW<br>Neotivo 5×5 мл
                </h3>
                <div class="product-card__price-row">
                  <span class="product-card__price">4 963 грн.</span>
                </div>
                <div class="product-card__stock">Товар в наявності</div>
                <button class="product-card__btn" type="button">Купити</button>
              </article>
    
              <article class="product-card">
                <div class="product-card__image-wrap">
                  <img src="img/product-3.jpg" alt="Анестезуючий гель Frost Line" class="product-card__image">
                </div>
                <h3 class="product-card__title">
                  Анестезуючий гель Frost Line<br>без лідокаїну 30 г
                </h3>
                <div class="product-card__price-row">
                  <span class="product-card__price">552 грн.</span>
                </div>
                <div class="product-card__stock">Товар в наявності</div>
                <button class="product-card__btn" type="button">Купити</button>
              </article>
    
              <article class="product-card">
                <div class="product-card__image-wrap">
                  <img src="img/product-4.jpg" alt="Hyaluronica 30 г" class="product-card__image">
                </div>
                <h3 class="product-card__title">
                  Hyaluronica 30 г
                </h3>
                <div class="product-card__price-row">
                  <span class="product-card__price">552 грн.</span>
                </div>
                <div class="product-card__stock">Товар в наявності</div>
                <button class="product-card__btn" type="button">Купити</button>
              </article>
            </div>
    
            <!-- СЛАЙД 2 (тупо дубликаты) -->
            <div class="bestsellers-slide" data-bestseller-slide="1">
              <article class="product-card">
                <div class="product-card__image-wrap">
                  <img src="img/product-1.jpg" alt="Neotivo Lift Face 5 мл" class="product-card__image">
                </div>
                <h3 class="product-card__title">
                  Neotivo Lift Face 5&nbsp;мл
                </h3>
                <div class="product-card__price-row">
                  <span class="product-card__price">4 963 грн.</span>
                </div>
                <div class="product-card__stock">Товар в наявності</div>
                <button class="product-card__btn" type="button">Купити</button>
              </article>
    
              <article class="product-card">
                <div class="product-card__image-wrap">
                  <img src="img/product-2.jpg" alt="Мезопрепарат EYE GLOW" class="product-card__image">
                </div>
                <h3 class="product-card__title">
                  Мезопрепарат EYE GLOW<br>Neotivo 5×5 мл
                </h3>
                <div class="product-card__price-row">
                  <span class="product-card__price">4 963 грн.</span>
                </div>
                <div class="product-card__stock">Товар в наявності</div>
                <button class="product-card__btn" type="button">Купити</button>
              </article>
    
              <article class="product-card">
                <div class="product-card__image-wrap">
                  <img src="img/product-3.jpg" alt="Анестезуючий гель Frost Line" class="product-card__image">
                </div>
                <h3 class="product-card__title">
                  Анестезуючий гель Frost Line<br>без лідокаїну 30 г
                </h3>
                <div class="product-card__price-row">
                  <span class="product-card__price">552 грн.</span>
                </div>
                <div class="product-card__stock">Товар в наявності</div>
                <button class="product-card__btn" type="button">Купити</button>
              </article>
    
              <article class="product-card">
                <div class="product-card__image-wrap">
                  <img src="img/product-4.jpg" alt="Hyaluronica 30 г" class="product-card__image">
                </div>
                <h3 class="product-card__title">
                  Hyaluronica 30 г
                </h3>
                <div class="product-card__price-row">
                  <span class="product-card__price">552 грн.</span>
                </div>
                <div class="product-card__stock">Товар в наявності</div>
                <button class="product-card__btn" type="button">Купити</button>
              </article>
            </div>
    
            <!-- СЛАЙД 3 (тоже дубликаты) -->
            <div class="bestsellers-slide" data-bestseller-slide="2">
              <article class="product-card">
                <div class="product-card__image-wrap">
                  <img src="img/product-1.jpg" alt="Neotivo Lift Face 5 мл" class="product-card__image">
                </div>
                <h3 class="product-card__title">
                  Neotivo Lift Face 5&nbsp;мл
                </h3>
                <div class="product-card__price-row">
                  <span class="product-card__price">4 963 грн.</span>
                </div>
                <div class="product-card__stock">Товар в наявності</div>
                <button class="product-card__btn" type="button">Купити</button>
              </article>
    
              <article class="product-card">
                <div class="product-card__image-wrap">
                  <img src="img/product-2.jpg" alt="Мезопрепарат EYE GLOW" class="product-card__image">
                </div>
                <h3 class="product-card__title">
                  Мезопрепарат EYE GLOW<br>Neotivo 5×5 мл
                </h3>
                <div class="product-card__price-row">
                  <span class="product-card__price">4 963 грн.</span>
                </div>
                <div class="product-card__stock">Товар в наявності</div>
                <button class="product-card__btn" type="button">Купити</button>
              </article>
    
              <article class="product-card">
                <div class="product-card__image-wrap">
                  <img src="img/product-3.jpg" alt="Анестезуючий гель Frost Line" class="product-card__image">
                </div>
                <h3 class="product-card__title">
                  Анестезуючий гель Frost Line<br>без лідокаїну 30 г
                </h3>
                <div class="product-card__price-row">
                  <span class="product-card__price">552 грн.</span>
                </div>
                <div class="product-card__stock">Товар в наявності</div>
                <button class="product-card__btn" type="button">Купити</button>
              </article>
    
              <article class="product-card">
                <div class="product-card__image-wrap">
                  <img src="img/product-4.jpg" alt="Hyaluronica 30 г" class="product-card__image">
                </div>
                <h3 class="product-card__title">
                  Hyaluronica 30 г
                </h3>
                <div class="product-card__price-row">
                  <span class="product-card__price">552 грн.</span>
                </div>
                <div class="product-card__stock">Товар в наявності</div>
                <button class="product-card__btn" type="button">Купити</button>
              </article>
            </div>
          </div>
    
          <button
            class="bestsellers-slider__arrow bestsellers-slider__arrow--next"
            type="button">
            ›
          </button>
        </div>
    
        <div class="bestsellers-slider__dots">
          <button class="bestsellers-dot bestsellers-dot--active" data-bestseller-dot="0"></button>
          <button class="bestsellers-dot" data-bestseller-dot="1"></button>
          <button class="bestsellers-dot" data-bestseller-dot="2"></button>
        </div>
      </div>
    </section>
    
    <section class="promo-two">
      <div class="promo-two__wrap">
    
        <div class="promo-two__image"></div>
    
        <div class="promo-two__card">
          <h2 class="promo-two__discount">-20%</h2>
          <h3 class="promo-two__text">
            Знижка на всі препарати<br>
            серії VitaFace
          </h3>
          <a href="#" class="promo-two__btn">Обрати ›</a>
        </div>
    
      </div>
    </section>
    
    <section class="about">
      <div class="container">
        <div class="about__inner">
          <div class="about__text">
            <h2 class="about__title">Про компанію</h2>
    
            <!-- верхняя часть текста (над картинкой на мобиле) -->
            <div class="about__text-top">
              <p class="about__paragraph">
                Ми — команда, яка створює косметику з любов’ю до шкіри, науки та краси.
                Наш бренд народився з бажання поєднати ефективність професійного догляду
                з ніжністю натуральних компонентів. Ми віримо, що здорова шкіра — це
                основа справжньої впевненості в собі.
              </p>
              <p class="about__paragraph">
                У кожному нашому продукті — баланс природи та технологій, ретельно
                підібрані формули та перевірені активні інгредієнти. Ми дбаємо про те,
                щоб наші засоби підходили навіть найчутливішій шкірі.
              </p>
            </div>
    
            <!-- нижняя часть текста (под картинкой на мобиле) -->
            <div class="about__text-bottom">
              <p class="about__paragraph">
                Ми тестуємо кожну формулу у власних лабораторіях та співпрацюємо
                з провідними косметологами. Наші продукти не містять парабенів,
                сульфатів та штучних барвників. Наша місія — допомогти вам побачити
                природну красу своєї шкіри та зберегти її здоровою надовго.
              </p>
              <p class="about__paragraph">
                Наш бренд — це гармонія науки, природи та турботи. Краса не повинна
                бути компромісом. Вона має приносити задоволення, комфорт і впевненість
                щодня.
              </p>
            </div>
          </div>
    
          <div class="about__image-wrap">
            <img
              src="img/about-products.jpg"
              alt="Косметичні засоби бренду"
              class="about__image"
            >
          </div>
        </div>
      </div>
    </section>
    
    <section class="benefits">
      <div class="benefits__image"></div>
      <div class="benefits__content">
        <div class="benefits__item">
          <div class="benefits__icon">
            <img src="img/benefit-1.png" alt="Результат, який видно">
          </div>
          <div class="benefits__text">
            <h3 class="benefits__title">Результат, який видно</h3>
            <p class="benefits__desc">
              Формули створені косметологами 
та перевірені на ефективність — шкіра 
стає помітно чистішою та сяючою вже 
після кількох застосувань.
            </p>
          </div>
        </div>
    
        <div class="benefits__item">
          <div class="benefits__icon">
            <img src="img/benefit-2.png" alt="Безпечний склад">
          </div>
          <div class="benefits__text">
            <h3 class="benefits__title">Безпечний склад</h3>
            <p class="benefits__desc">
              Ми використовуємо сертифіковані інгредієнти без парабенів, сульфатів
              та агресивних ароматизаторів. Лише те, що працює&nbsp;— без зайвого.
            </p>
          </div>
        </div>
    
        <div class="benefits__item">
          <div class="benefits__icon">
            <img src="img/benefit-3.png" alt="Турбота з першого дотику">
          </div>
          <div class="benefits__text">
            <h3 class="benefits__title">Турбота з першого дотику</h3>
            <p class="benefits__desc">
              Ми не просто продаємо косметику&nbsp;— ми допомагаємо знайти ідеальний
              догляд саме для твоєї шкіри з урахуванням її потреб і чутливості.
            </p>
          </div>
        </div>
    
        <div class="benefits__item">
          <div class="benefits__icon">
            <img src="img/benefit-4.png" alt="Бренд з європейською якістю">
          </div>
          <div class="benefits__text">
            <h3 class="benefits__title">Бренд з європейською якістю</h3>
            <p class="benefits__desc">
              Виробництво відповідає міжнародним стандартам, а засоби тестуються
              дерматологами. Ми створюємо косметику салонного рівня для домашнього догляду.
            </p>
          </div>
        </div>
      </div>
    </section>
    
    <section class="newitems">
      <div class="container">
        <div class="newitems__top">
          <h2 class="newitems__title">Новинки</h2>
          <a href="#" class="newitems__view-all">Переглянути всі</a>
        </div>
    
        <div class="newitems-slider">
          <button class="newitems-slider__arrow newitems-slider__arrow--prev" type="button">‹</button>
    
          <div class="newitems-slider__viewport">
            
            <!-- СЛАЙД 1 -->
            <div class="newitems-slide newitems-slide--active" data-newitems-slide="0">
              <!-- 4 карточки -->
              <article class="product-card">
                <div class="product-card__image-wrap">
                  <img src="img/product-1.jpg" alt="" class="product-card__image">
                </div>
                <h3 class="product-card__title">Neotivo Lift Face 5 мл</h3>
                <div class="product-card__price-row"><span class="product-card__price">4 963 грн.</span></div>
                <div class="product-card__stock">Товар в наявності</div>
                <button class="product-card__btn">Купити</button>
              </article>
    
              <article class="product-card">
                <div class="product-card__image-wrap">
                  <img src="img/product-2.jpg" alt="" class="product-card__image">
                </div>
                <h3 class="product-card__title">Мезопрепарат EYE GLOW</h3>
                <div class="product-card__price-row"><span class="product-card__price">4 963 грн.</span></div>
                <div class="product-card__stock">Товар в наявності</div>
                <button class="product-card__btn">Купити</button>
              </article>
    
              <article class="product-card">
                <div class="product-card__image-wrap">
                  <img src="img/product-3.jpg" alt="" class="product-card__image">
                </div>
                <h3 class="product-card__title">Анестезуючий гель Frost Line</h3>
                <div class="product-card__price-row"><span class="product-card__price">552 грн.</span></div>
                <div class="product-card__stock">Товар в наявності</div>
                <button class="product-card__btn">Купити</button>
              </article>
    
              <article class="product-card">
                <div class="product-card__image-wrap">
                  <img src="img/product-4.jpg" alt="" class="product-card__image">
                </div>
                <h3 class="product-card__title">Hyaluronica 30 г</h3>
                <div class="product-card__price-row"><span class="product-card__price">552 грн.</span></div>
                <div class="product-card__stock">Товар в наявності</div>
                <button class="product-card__btn">Купити</button>
              </article>
            </div>
    
            <!-- СЛАЙД 2 -->
            <div class="newitems-slide" data-newitems-slide="1">
              <!-- 4 карточки -->
              <article class="product-card">
                <div class="product-card__image-wrap">
                  <img src="img/product-1.jpg" alt="" class="product-card__image">
                </div>
                <h3 class="product-card__title">Neotivo Lift Face 5 мл</h3>
                <div class="product-card__price-row"><span class="product-card__price">4 963 грн.</span></div>
                <div class="product-card__stock">Товар в наявності</div>
                <button class="product-card__btn">Купити</button>
              </article>
    
              <article class="product-card">
                <div class="product-card__image-wrap">
                  <img src="img/product-2.jpg" alt="" class="product-card__image">
                </div>
                <h3 class="product-card__title">Мезопрепарат EYE GLOW</h3>
                <div class="product-card__price-row"><span class="product-card__price">4 963 грн.</span></div>
                <div class="product-card__stock">Товар в наявності</div>
                <button class="product-card__btn">Купити</button>
              </article>
    
              <article class="product-card">
                <div class="product-card__image-wrap">
                  <img src="img/product-3.jpg" alt="" class="product-card__image">
                </div>
                <h3 class="product-card__title">Анестезуючий гель Frost Line</h3>
                <div class="product-card__price-row"><span class="product-card__price">552 грн.</span></div>
                <div class="product-card__stock">Товар в наявності</div>
                <button class="product-card__btn">Купити</button>
              </article>
    
              <article class="product-card">
                <div class="product-card__image-wrap">
                  <img src="img/product-4.jpg" alt="" class="product-card__image">
                </div>
                <h3 class="product-card__title">Hyaluronica 30 г</h3>
                <div class="product-card__price-row"><span class="product-card__price">552 грн.</span></div>
                <div class="product-card__stock">Товар в наявності</div>
                <button class="product-card__btn">Купити</button>
              </article>
            </div>
    
            <!-- СЛАЙД 3 -->
            <div class="newitems-slide" data-newitems-slide="2">
              <!-- 4 карточки -->
              <article class="product-card">
                <div class="product-card__image-wrap">
                  <img src="img/product-1.jpg" alt="" class="product-card__image">
                </div>
                <h3 class="product-card__title">Neotivo Lift Face 5 мл</h3>
                <div class="product-card__price-row"><span class="product-card__price">4 963 грн.</span></div>
                <div class="product-card__stock">Товар в наявності</div>
                <button class="product-card__btn">Купити</button>
              </article>
    
              <article class="product-card">
                <div class="product-card__image-wrap">
                  <img src="img/product-2.jpg" alt="" class="product-card__image">
                </div>
                <h3 class="product-card__title">Мезопрепарат EYE GLOW</h3>
                <div class="product-card__price-row"><span class="product-card__price">4 963 грн.</span></div>
                <div class="product-card__stock">Товар в наявності</div>
                <button class="product-card__btn">Купити</button>
              </article>
    
              <article class="product-card">
                <div class="product-card__image-wrap">
                  <img src="img/product-3.jpg" alt="" class="product-card__image">
                </div>
                <h3 class="product-card__title">Анестезуючий гель Frost Line</h3>
                <div class="product-card__price-row"><span class="product-card__price">552 грн.</span></div>
                <div class="product-card__stock">Товар в наявності</div>
                <button class="product-card__btn">Купити</button>
              </article>
    
              <article class="product-card">
                <div class="product-card__image-wrap">
                  <img src="img/product-4.jpg" alt="" class="product-card__image">
                </div>
                <h3 class="product-card__title">Hyaluronica 30 г</h3>
                <div class="product-card__price-row"><span class="product-card__price">552 грн.</span></div>
                <div class="product-card__stock">Товар в наявності</div>
                <button class="product-card__btn">Купити</button>
              </article>
            </div>
    
          </div>
    
          <button class="newitems-slider__arrow newitems-slider__arrow--next" type="button">›</button>
        </div>
    
        <div class="newitems-slider__dots">
          <button class="newitems-dot newitems-dot--active" data-newitems-dot="0"></button>
          <button class="newitems-dot" data-newitems-dot="1"></button>
          <button class="newitems-dot" data-newitems-dot="2"></button>
        </div>
      </div>
    </section>

    <section class="hair">
      <div class="container">
        <div class="hair__top">
          <h2 class="hair__title">Препарати для волосся</h2>
          <a href="#" class="hair__view-all">Переглянути всі</a>
        </div>
    
        <div class="hair__layout">
          <!-- ЛЕВЫЙ БАННЕР -->
          <div class="hair-banner">
            <img
              src="img/hair-banner.jpg"
              alt="Догляд за волоссям"
              class="hair-banner__img"
            >
    
            <div class="hair-banner__content">
              <div class="hair-bannet__text"></div>
              <p class="hair-banner__sale">50% SALE</p>
              <p class="hair-banner__dates">07.10 – 20.10</p>
              <a href="#" class="hair-banner__btn">В каталог</a>
            </div>
          </div>
    
          <!-- ПРАВАЯ СЕТКА КАРТОЧЕК (видна только ≥ 997px) -->
          <div class="hair-products__list">
            <!-- 1 -->
            <article class="product-card">
              <div class="product-card__image-wrap">
                <img src="img/product-hair-1.jpg" alt="Засіб для волосся 1" class="product-card__image">
              </div>
              <h3 class="product-card__title">Засіб для волосся 1</h3>
              <div class="product-card__price-row">
                <span class="product-card__price">552 грн.</span>
              </div>
              <div class="product-card__hover">
                <button class="product-card__hover-btn" type="button">
                  <span class="product-card__hover-icon">🛍</span>
                  <span>Купити</span>
                </button>
              </div>
            </article>
    
            <!-- 2 -->
            <article class="product-card">
              <div class="product-card__image-wrap">
                <img src="img/product-hair-2.jpg" alt="Засіб для волосся 2" class="product-card__image">
              </div>
              <h3 class="product-card__title">Засіб для волосся 2</h3>
              <div class="product-card__price-row">
                <span class="product-card__price">552 грн.</span>
              </div>
              <div class="product-card__hover">
                <button class="product-card__hover-btn" type="button">
                  <span class="product-card__hover-icon">🛍</span>
                  <span>Купити</span>
                </button>
              </div>
            </article>
    
            <!-- 3 -->
            <article class="product-card">
              <div class="product-card__image-wrap">
                <img src="img/product-hair-3.jpg" alt="Засіб для волосся 3" class="product-card__image">
              </div>
              <h3 class="product-card__title">Засіб для волосся 3</h3>
              <div class="product-card__price-row">
                <span class="product-card__price">552 грн.</span>
              </div>
              <div class="product-card__hover">
                <button class="product-card__hover-btn" type="button">
                  <span class="product-card__hover-icon">🛍</span>
                  <span>Купити</span>
                </button>
              </div>
            </article>
    
            <!-- 4 -->
            <article class="product-card">
              <div class="product-card__image-wrap">
                <img src="img/product-hair-4.jpg" alt="Засіб для волосся 4" class="product-card__image">
              </div>
              <h3 class="product-card__title">Засіб для волосся 4</h3>
              <div class="product-card__price-row">
                <span class="product-card__price">552 грн.</span>
              </div>
              <div class="product-card__hover">
                <button class="product-card__hover-btn" type="button">
                  <span class="product-card__hover-icon">🛍</span>
                  <span>Купити</span>
                </button>
              </div>
            </article>
    
            <!-- 5 -->
            <article class="product-card">
              <div class="product-card__image-wrap">
                <img src="img/product-hair-1.jpg" alt="Засіб для волосся 5" class="product-card__image">
              </div>
              <h3 class="product-card__title">Засіб для волосся 5</h3>
              <div class="product-card__price-row">
                <span class="product-card__price">552 грн.</span>
              </div>
              <div class="product-card__hover">
                <button class="product-card__hover-btn" type="button">
                  <span class="product-card__hover-icon">🛍</span>
                  <span>Купити</span>
                </button>
              </div>
            </article>
    
            <!-- 6 -->
            <article class="product-card">
              <div class="product-card__image-wrap">
                <img src="img/product-hair-2.jpg" alt="Засіб для волосся 6" class="product-card__image">
              </div>
              <h3 class="product-card__title">Засіб для волосся 6</h3>
              <div class="product-card__price-row">
                <span class="product-card__price">552 грн.</span>
              </div>
              <div class="product-card__hover">
                <button class="product-card__hover-btn" type="button">
                  <span class="product-card__hover-icon">🛍</span>
                  <span>Купити</span>
                </button>
              </div>
            </article>
          </div>
        </div>
      </div>
    </section>
    
    <section class="subscribe">
      <div class="subscribe__inner">
    
        <!-- ЛЕВАЯ КАРТИНКА -->
        <div class="subscribe__image subscribe__image--left">
          <img src="img/subscribe-left-jar.jpg" alt="Крем у баночці">
        </div>
    
        <!-- ПРАВАЯ КАРТИНКА -->
        <div class="subscribe__image subscribe__image--right">
          <img src="img/subscribe-right-bottles.jpg" alt="Флакони з косметикою">
        </div>
    <!--вектора-->
    <img
      src="img/subscribe-shape-1.png"
      alt=""
      class="subscribe-shape subscribe-shape--tl"
    >
    <img
      src="img/subscribe-shape-2.png"
      alt=""
      class="subscribe-shape subscribe-shape--bl"
    >
        <!-- КОНТЕНТ ЦЕНТРА -->
        <div class="subscribe__content">
          <h2 class="subscribe__title">
            Підпишіться на нашу розсилку, щоб отримувати<br>
            оновлення про наші останні пропозиції
          </h2>
    
          <p class="subscribe__subtitle">
            Отримайте знижку 25% на перше замовлення
          </p>
    
          <form class="subscribe__form" id="newsletter-form">
            <label class="subscribe__field">
              <span class="subscribe__field-label">Електронна пошта</span>
              <input
                type="email"
                name="email"
                class="subscribe__input"
                required
              >
            </label>
    
            <button class="subscribe__button" type="submit">
              Підписатись
            </button>
          </form>
        </div>
      </div>
    </section>
    
    <section class="promo-section">
      <div class="promo-item">
          <img src="img/menu-1.jpg" alt="Косметологічні апарати">
          <div class="promo-title">Косметологічні апарати</div>
      </div>
  
      <div class="promo-item">
          <img src="img/menu-2.jpg" alt="Навчальні семінари">
          <div class="promo-title">Навчальні семінари</div>
      </div>
  
      <div class="promo-item">
          <img src="img/menu-3.jpg" alt="Косметологічні послуги">
          <div class="promo-title">Косметологічні послуги</div>
      </div>
  </section>

  <section class="faq-section">
    <!-- ЛЕВАЯ ГРУППА КАРТИНОК -->
    <div class="faq-photos faq-photos--left">
      <img src="img/faq-left-top.png" alt="" class="faq-photo faq-photo--left-top">
      <img src="img/faq-left-bottom.png" alt="" class="faq-photo faq-photo--left-bottom">
    </div>
  
    <!-- ПРАВАЯ ГРУППА КАРТИНОК -->
    <div class="faq-photos faq-photos--right">
      <img src="img/faq-right-top.png" alt="" class="faq-photo faq-photo--right-top">
      <img src="img/faq-right-bottom.png" alt="" class="faq-photo faq-photo--right-bottom">
    </div>
  
    <!-- ОСНОВНОЙ БЛОК С ВОПРОСАМИ -->
    <div class="faq-inner">
      <h2 class="faq-title-main">FAQs</h2>
  
      <div class="faq-card">
        <div class="faq-accordion">
  
          <!-- ВОПРОС 1 -->
          <div class="faq-item open">
            <button class="faq-question" type="button">
              <span>Чи можна робити процедури, якщо є висипання або чутлива шкіра?</span>
              <span class="faq-arrow"></span>
            </button>
            <div class="faq-answer">
              <p>
                Так, можна — але важливо обрати правильну процедуру. Якщо є висипання, косметолог спочатку оцінює їхню
                природу: запальні, гормональні чи алергічні. У таких випадках не проводять агресивні чистки чи пілінги.
                Замість цього обирають заспокійливі або лікувальні процедури, що знімають запалення й покращують бар’єрну
                функцію шкіри. Головне — не приховувати проблему, а прийти на консультацію, де спеціаліст складе
                індивідуальний план догляду.
              </p>
            </div>
          </div>
  
          <!-- ВОПРОС 2 -->
          <div class="faq-item">
            <button class="faq-question" type="button">
              <span>Чи болісні косметологічні процедури?</span>
              <span class="faq-arrow"></span>
            </button>
            <div class="faq-answer">
              <p>
                Більшість процедур майже безболісні. За потреби застосовують місцеву анестезію, охолоджуючі гелі або
                щадні режими апаратів.
              </p>
            </div>
          </div>
  
          <!-- ВОПРОС 3 -->
          <div class="faq-item">
            <button class="faq-question" type="button">
              <span>З якого віку можна починати догляд у косметолога?</span>
              <span class="faq-arrow"></span>
            </button>
            <div class="faq-answer">
              <p>
                Базовий професійний догляд можливий з підліткового віку, коли з’являються перші висипання або зміни стану
                шкіри. Головне — підбирати м’які процедури за віком.
              </p>
            </div>
          </div>
  
          <!-- ВОПРОС 4 -->
          <div class="faq-item">
            <button class="faq-question" type="button">
              <span>Як підготуватися до чистки обличчя?</span>
              <span class="faq-arrow"></span>
            </button>
            <div class="faq-answer">
              <p>
                За 2–3 дні до процедури не варто використовувати агресивні пілінги, ретиноїди та нові активні засоби.
                У день чистки краще не наносити щільний макіяж.
              </p>
            </div>
          </div>
  
          <!-- ВОПРОС 5 -->
          <div class="faq-item">
            <button class="faq-question" type="button">
              <span>Чим відрізняється апаратний догляд від ручного?</span>
              <span class="faq-arrow"></span>
            </button>
            <div class="faq-answer">
              <p>
                Апаратний догляд виконується з використанням спеціальних приладів і дає глибший ефект, а ручний
                зосереджений на масажних техніках, лімфодренажі та розслабленні м’язів обличчя.
              </p>
            </div>
          </div>
  
        </div>
      </div>
    </div>
  </section>
  
    
<section class="materials">
  <div class="container">
    <div class="materials__top">
      <h2 class="materials__title">Витратні матеріали</h2>
      <a href="#" class="materials__view-all">Переглянути всі</a>
    </div>

    <div class="materials-slider">
      <button class="materials-slider__arrow materials-slider__arrow--prev" type="button">‹</button>

      <div class="materials-slider__viewport">

        <!-- СЛАЙД 1 -->
        <div class="materials-slide materials-slide--active" data-materials-slide="0">
          <article class="product-card">
            <div class="product-card__image-wrap">
              <img src="img/product-1.jpg" alt="" class="product-card__image">
            </div>
            <h3 class="product-card__title">Neotivo Lift Face 5 мл</h3>
            <div class="product-card__price-row"><span class="product-card__price">4 963 грн.</span></div>
            <div class="product-card__stock">Товар в наявності</div>
            <button class="product-card__btn">Купити</button>
          </article>

          <article class="product-card">
            <div class="product-card__image-wrap">
              <img src="img/product-2.jpg" alt="" class="product-card__image">
            </div>
            <h3 class="product-card__title">Мезопрепарат EYE GLOW</h3>
            <div class="product-card__price-row"><span class="product-card__price">4 963 грн.</span></div>
            <div class="product-card__stock">Товар в наявності</div>
            <button class="product-card__btn">Купити</button>
          </article>

          <article class="product-card">
            <div class="product-card__image-wrap">
              <img src="img/product-3.jpg" alt="" class="product-card__image">
            </div>
            <h3 class="product-card__title">Анестезуючий гель Frost Line</h3>
            <div class="product-card__price-row"><span class="product-card__price">552 грн.</span></div>
            <div class="product-card__stock">Товар в наявності</div>
            <button class="product-card__btn">Купити</button>
          </article>

          <article class="product-card">
            <div class="product-card__image-wrap">
              <img src="img/product-4.jpg" alt="" class="product-card__image">
            </div>
            <h3 class="product-card__title">Hyaluronica 30 г</h3>
            <div class="product-card__price-row"><span class="product-card__price">552 грн.</span></div>
            <div class="product-card__stock">Товар в наявності</div>
            <button class="product-card__btn">Купити</button>
          </article>
        </div>

        <!-- СЛАЙД 2 -->
        <div class="materials-slide" data-materials-slide="1">
          <article class="product-card">
            <div class="product-card__image-wrap">
              <img src="img/product-1.jpg" alt="" class="product-card__image">
            </div>
            <h3 class="product-card__title">Neotivo Lift Face 5 мл</h3>
            <div class="product-card__price-row"><span class="product-card__price">4 963 грн.</span></div>
            <div class="product-card__stock">Товар в наявності</div>
            <button class="product-card__btn">Купити</button>
          </article>

          <article class="product-card">
            <div class="product-card__image-wrap">
              <img src="img/product-2.jpg" alt="" class="product-card__image">
            </div>
            <h3 class="product-card__title">Мезопрепарат EYE GLOW</h3>
            <div class="product-card__price-row"><span class="product-card__price">4 963 грн.</span></div>
            <div class="product-card__stock">Товар в наявності</div>
            <button class="product-card__btn">Купити</button>
          </article>

          <article class="product-card">
            <div class="product-card__image-wrap">
              <img src="img/product-3.jpg" alt="" class="product-card__image">
            </div>
            <h3 class="product-card__title">Анестезуючий гель Frost Line</h3>
            <div class="product-card__price-row"><span class="product-card__price">552 грн.</span></div>
            <div class="product-card__stock">Товар в наявності</div>
            <button class="product-card__btn">Купити</button>
          </article>

          <article class="product-card">
            <div class="product-card__image-wrap">
              <img src="img/product-4.jpg" alt="" class="product-card__image">
            </div>
            <h3 class="product-card__title">Hyaluronica 30 г</h3>
            <div class="product-card__price-row"><span class="product-card__price">552 грн.</span></div>
            <div class="product-card__stock">Товар в наявності</div>
            <button class="product-card__btn">Купити</button>
          </article>
        </div>

        <!-- СЛАЙД 3 -->
        <div class="materials-slide" data-materials-slide="2">
          <article class="product-card">
            <div class="product-card__image-wrap">
              <img src="img/product-1.jpg" alt="" class="product-card__image">
            </div>
            <h3 class="product-card__title">Neotivo Lift Face 5 мл</h3>
            <div class="product-card__price-row"><span class="product-card__price">4 963 грн.</span></div>
            <div class="product-card__stock">Товар в наявності</div>
            <button class="product-card__btn">Купити</button>
          </article>

          <article class="product-card">
            <div class="product-card__image-wrap">
              <img src="img/product-2.jpg" alt="" class="product-card__image">
            </div>
            <h3 class="product-card__title">Мезопрепарат EYE GLOW</h3>
            <div class="product-card__price-row"><span class="product-card__price">4 963 грн.</span></div>
            <div class="product-card__stock">Товар в наявності</div>
            <button class="product-card__btn">Купити</button>
          </article>

          <article class="product-card">
            <div class="product-card__image-wrap">
              <img src="img/product-3.jpg" alt="" class="product-card__image">
            </div>
            <h3 class="product-card__title">Анестезуючий гель Frost Line</h3>
            <div class="product-card__price-row"><span class="product-card__price">552 грн.</span></div>
            <div class="product-card__stock">Товар в наявності</div>
            <button class="product-card__btn">Купити</button>
          </article>

          <article class="product-card">
            <div class="product-card__image-wrap">
              <img src="img/product-4.jpg" alt="" class="product-card__image">
            </div>
            <h3 class="product-card__title">Hyaluronica 30 г</h3>
            <div class="product-card__price-row"><span class="product-card__price">552 грн.</span></div>
            <div class="product-card__stock">Товар в наявності</div>
            <button class="product-card__btn">Купити</button>
          </article>
        </div>

      </div>

      <button class="materials-slider__arrow materials-slider__arrow--next" type="button">›</button>
    </div>

    <div class="materials-slider__dots">
      <button class="materials-dot materials-dot--active" data-materials-dot="0"></button>
      <button class="materials-dot" data-materials-dot="1"></button>
      <button class="materials-dot" data-materials-dot="2"></button>
    </div>
  </div>
</section>

<section class="catalog-section">
  <div class="catalog-row">

    <a href="#" class="catalog-card catalog-card--cream">
      <div class="catalog-card__content">
        <h3 class="catalog-card__title">
          Кремa<br>сыворотки<br>анестетики
        </h3>
        <button class="catalog-card__btn">В каталог ›</button>
      </div>
    </a>

    <a href="#" class="catalog-card catalog-card--hair">
      <div class="catalog-card__content">
        <h3 class="catalog-card__title">
          Препарати<br>для волосся
        </h3>
        <button class="catalog-card__btn">В каталог ›</button>
      </div>
    </a>

  </div>
</section>


<section class="wisteria-news">
  <div class="container">
    <div class="wisteria-news__top">
      <h2 class="wisteria-news__title">У світі Wisteria</h2>
      <a href="#" class="wisteria-news__view-all">Переглянути все</a>
    </div>

    <div class="wisteria-news__list">
      <!-- КАРТОЧКА 1 -->
      <article class="news-card">
        <div class="news-card__image-wrap">
          <img src="img/news-1.jpg" alt="Косметологічна процедура" class="news-card__image">
        </div>

        <div class="news-card__meta">
          <span class="news-card__meta-date">22.10.2021</span>
          <span class="news-card__meta-separator">|</span>
          <span class="news-card__meta-author">Автор</span>
          <span class="news-card__meta-separator">|</span>
          <span class="news-card__meta-tag">Новини</span>
        </div>

        <h3 class="news-card__title">
          5 ознак, що вашій шкірі потрібен вітамін догляду у косметолога
        </h3>

        <p class="news-card__excerpt">
          Якщо тон шкіри став неоднорідним, з’явилися висипання або відчувається сухість,
          це сигнал звернутися до спеціаліста та переглянути домашній догляд.
        </p>

        <a href="#" class="news-card__more">Переглянути все →</a>
      </article>

      <!-- КАРТОЧКА 2 -->
      <article class="news-card">
        <div class="news-card__image-wrap">
          <img src="img/news-2.jpg" alt="Флакон з косметикою" class="news-card__image">
        </div>

        <div class="news-card__meta">
          <span class="news-card__meta-date">23.10.2021</span>
          <span class="news-card__meta-separator">|</span>
          <span class="news-card__meta-author">Автор</span>
          <span class="news-card__meta-separator">|</span>
          <span class="news-card__meta-tag">Новини</span>
        </div>

        <h3 class="news-card__title">
          Сезонний догляд за шкірою: що змінювати восени?
        </h3>

        <p class="news-card__excerpt">
          Восени шкіра потребує додаткового зволоження та захисту. Розповідаємо,
          які засоби варто додати до вашої рутини.
        </p>

        <a href="#" class="news-card__more">Переглянути все →</a>
      </article>

      <!-- КАРТОЧКА 3 -->
      <article class="news-card">
        <div class="news-card__image-wrap">
          <img src="img/news-3.jpg" alt="Ін’єкційна процедура" class="news-card__image">
        </div>

        <div class="news-card__meta">
          <span class="news-card__meta-date">24.10.2021</span>
          <span class="news-card__meta-separator">|</span>
          <span class="news-card__meta-author">Автор</span>
          <span class="news-card__meta-separator">|</span>
          <span class="news-card__meta-tag">Новини</span>
        </div>

        <h3 class="news-card__title">
          Міфи про ботокс: що варто знати перед процедурою
        </h3>

        <p class="news-card__excerpt">
          Зібрали найпоширеніші міфи про ботулінові ін’єкції та пояснюємо,
          де правда, а де страшилки з інтернету.
        </p>

        <a href="#" class="news-card__more">Переглянути все →</a>
      </article>

      <!-- КАРТОЧКА 4 -->
      <article class="news-card">
        <div class="news-card__image-wrap">
          <img src="img/news-4.jpg" alt="Розслаблюючий догляд" class="news-card__image">
        </div>

        <div class="news-card__meta">
          <span class="news-card__meta-date">25.10.2021</span>
          <span class="news-card__meta-separator">|</span>
          <span class="news-card__meta-author">Автор</span>
          <span class="news-card__meta-separator">|</span>
          <span class="news-card__meta-tag">Новини</span>
        </div>

        <h3 class="news-card__title">
          Як обрати програму догляду для релаксу та відновлення
        </h3>

        <p class="news-card__excerpt">
          Правильно підібрані процедури допомагають не лише шкірі, а й нервовій системі.
          Ділимося базовими принципами вибору.
        </p>

        <a href="#" class="news-card__more">Переглянути все →</a>
      </article>
    </div>
  </div>
</section>

<section class="testimonial">
  <div class="container">
    
    <div class="testimonial__slider">

      <!-- SLIDE 1 -->
      <div class="testimonial-slide testimonial-slide--active" data-testimonial-slide="0">
        <div class="testimonial__inner">
          <div class="testimonial__product">
            <img src="img/testimonial-product-1.png" alt="" class="testimonial__product-img">
          </div>

          <div class="testimonial__text-block">
            <div class="testimonial__quote-icon">“</div>
            <p class="testimonial__text">
              Крем для обличчя чудовий! Має приємну текстуру, легко наноситься й швидко вбирається.
              Шкіра після нього зволожена, м’яка та сяюча. Ідеально підходить для щоденного догляду.
            </p>
            <div class="testimonial__author">Марія, м. Київ</div>
          </div>
        </div>
      </div>

      <!-- SLIDE 2 -->
      <div class="testimonial-slide" data-testimonial-slide="1">
        <div class="testimonial__inner">
          <div class="testimonial__product">
            <img src="img/testimonial-product-1.png" alt="" class="testimonial__product-img">
          </div>

          <div class="testimonial__text-block">
            <div class="testimonial__quote-icon">“</div>
            <p class="testimonial__text">
              Другий відгук: чудовий засіб, користуюсь давно. Шкіра після застосування зволожена,
              виглядає свіже та здоровіше. Підходить для щоденного догляду.
            </p>
            <div class="testimonial__author">Олена, м. Львів</div>
          </div>
        </div>
      </div>

      <!-- SLIDE 3 -->
      <div class="testimonial-slide" data-testimonial-slide="2">
        <div class="testimonial__inner">
          <div class="testimonial__product">
            <img src="img/testimonial-product-1.png" alt="" class="testimonial__product-img">
          </div>

          <div class="testimonial__text-block">
            <div class="testimonial__quote-icon">“</div>
            <p class="testimonial__text">
              Третій відгук: ефект помітний вже через декілька днів. Шкіра стає ніжнішою,
              рівнішою, виглядає свіжо. Дуже рекомендую цей крем.
            </p>
            <div class="testimonial__author">Ірина, м. Одеса</div>
          </div>
        </div>
      </div>

    </div>

    <!-- ARROWS -->
    <button class="testimonial-arrow testimonial-arrow--prev">‹</button>
    <button class="testimonial-arrow testimonial-arrow--next">›</button>

    <!-- DOTS -->
    <div class="testimonial__dots">
      <button class="testimonial-dot testimonial-dot--active" data-testimonial-dot="0"></button>
      <button class="testimonial-dot" data-testimonial-dot="1"></button>
      <button class="testimonial-dot" data-testimonial-dot="2"></button>
    </div>

  </div>
</section>


  </main>
<?php
get_footer();
