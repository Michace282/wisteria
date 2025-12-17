const translations = {
  ua: {
    lang_ua: "укр",
    lang_en: "eng",
    search_placeholder: "Пошук",
    nav_about: "Про компанію",
    nav_all_products: "Всі продукти",
    nav_services: "Косметологічні послуги",
    nav_seminars: "Навчальні семінари",
    nav_injections: "Інʼєкційні препарати",
    hero_title: "Найкращий магазин косметики",
    hero_text: "100% натуральні інгредієнти без синтетичних добавок – ідеально для чутливої шкіри",
    hero_button: "В каталог"
  },

  en: {
    lang_ua: "ua",
    lang_en: "en",
    search_placeholder: "Search",
    nav_about: "About company",
    nav_all_products: "All products",
    nav_services: "Cosmetology services",
    nav_seminars: "Training seminars",
    nav_injections: "Injection products",
    hero_title: "The best cosmetics store",
    hero_text: "100% natural ingredients without synthetic additives-ideal for sensitive skin",
    hero_button: "To catalog"
  }
};
window.currentLang = window.currentLang || 'ua';

window.applyTranslations = function applyTranslations(lang) {
  const dict = window.translations?.[lang];
  if (!dict) return;

  // Тексты
  document.querySelectorAll('[data-i18n]').forEach((el) => {
    const key = el.getAttribute('data-i18n');
    if (!key) return;
    if (Object.prototype.hasOwnProperty.call(dict, key)) {
      el.textContent = dict[key];
    }
  });

  // Placeholder'ы
  document.querySelectorAll('[data-i18n-placeholder]').forEach((el) => {
    const key = el.getAttribute('data-i18n-placeholder');
    if (!key) return;
    if (Object.prototype.hasOwnProperty.call(dict, key)) {
      el.setAttribute('placeholder', dict[key]);
    }
  });

  // атрибут lang у html (косметика, но полезно)
  document.documentElement.setAttribute('lang', lang === 'ua' ? 'uk' : 'en');
};

window.setLanguage = function setLanguage(lang) {
  if (lang !== 'ua' && lang !== 'en') return;
  localStorage.setItem('wisteria_lang', lang);
  window.currentLang = lang;
  window.applyTranslations(lang);
};