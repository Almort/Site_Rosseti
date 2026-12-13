<?php
$pageTitle = 'Россети Сибирь';
$news = [
 ['date'=>'01.12.2026','title'=>'Развитие энергетической инфраструктуры','text'=>'Современные технологии помогают повышать надёжность электроснабжения.','en_title'=>'Development of energy infrastructure','en_text'=>'Modern technologies help improve power supply reliability.'],
 ['date'=>'25.11.2026','title'=>'Энергетика и новые решения','text'=>'Внимание уделяется модернизации оборудования и развитию сетей.','en_title'=>'Energy and new solutions','en_text'=>'Attention is paid to equipment modernization and grid development.'],
 ['date'=>'18.11.2026','title'=>'Работа энергетиков','text'=>'Специалисты продолжают работу по обслуживанию электросетевого хозяйства.','en_title'=>'The work of power engineers','en_text'=>'Specialists continue maintaining the electricity grid.']
];
?>
<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= htmlspecialchars($pageTitle) ?></title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<link href="style.css" rel="stylesheet">
</head>
<body>
<div class="study-banner" data-i18n="notice">Не является официальным сайтом</div>

<!-- шапка -->
<header class="site-header">
 <div class="header-main">
  <a href="index.php" class="logo"><img src="img/logo%20rosseti.png" alt="Россети Сибирь"></a>

  <div class="region-control">
   <i class="bi bi-geo-alt-fill"></i>
   <select id="regionSelect" aria-label="Выберите регион">
    <option>Республика Бурятия</option><option>Алтайский край</option>
    <option>Забайкальский край</option><option>Иркутская область</option>
    <option>Кемеровская область — Кузбасс</option><option>Красноярский край</option>
    <option>Новосибирская область</option><option>Омская область</option>
    <option>Республика Алтай</option><option>Республика Тыва</option>
    <option>Республика Хакасия</option><option>Томская область</option>
   </select>
  </div>

  <div class="header-phone">
   <a href="tel:88002200220" class="phone-number">8-800-220-0-220</a>
   <div><span data-i18n="short">Короткий номер:</span> <strong>220</strong></div>
  </div>

  <!-- иконки -->
  <div class="social-links"><span title="ВКонтакте"><i class="bi bi-vk"></i></span><span title="Социальная сеть"><i class="bi bi-people-fill"></i></span></div>

  <div class="account-area">
   <span id="welcomeUser" class="welcome-user" hidden></span>
   <button id="accountButton" class="header-action" data-bs-toggle="modal" data-bs-target="#accountModal">
    <i class="bi bi-key-fill"></i><span data-i18n="account">Личный кабинет</span>
   </button>
   <button id="logoutButton" class="logout-button" hidden data-i18n="logout">Выйти</button>
  </div>

  <button class="search-button" id="searchButton" aria-label="Поиск"><i class="bi bi-search"></i></button>

  <div class="dropdown language-control">
   <button class="language-button dropdown-toggle" data-bs-toggle="dropdown">
    <span id="languageFlag">🇷🇺</span> <span id="languageCode">RU</span>
   </button>
   <ul class="dropdown-menu dropdown-menu-end">
    <li><button class="dropdown-item language-choice" data-lang="ru">🇷🇺 Русский</button></li>
    <li><button class="dropdown-item language-choice" data-lang="en">🇬🇧 English</button></li>
   </ul>
  </div>
 </div>

 <!-- нижнее меню -->
 <nav class="navbar navbar-expand-lg header-nav">
  <div class="container-fluid nav-container">
   <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavigation">
    <i class="bi bi-list"></i> <span data-i18n="menu">Меню</span>
   </button>
   <div class="collapse navbar-collapse" id="mainNavigation">
    <ul class="navbar-nav w-100 justify-content-between">
     <li class="nav-item"><a class="nav-link" href="#about" data-i18n="about">О компании</a></li>
     <li class="nav-item"><a class="nav-link" href="#activity" data-i18n="consumers">Потребителям</a></li>
     <li class="nav-item"><a class="nav-link" href="#news" data-i18n="press">Пресс-центр</a></li>
     <li class="nav-item"><a class="nav-link" href="#activity" data-i18n="purchases">Закупки</a></li>
     <li class="nav-item"><a class="nav-link" href="#news" data-i18n="disclosure">Раскрытие информации</a></li>
     <li class="nav-item"><a class="nav-link" href="#activity" data-i18n="power">Электроснабжение</a></li>
    </ul>
   </div>
  </div>
 </nav>
</header>

<!-- слайдер -->
<section class="hero">
 <div id="mainSlider" class="carousel slide carousel-fade" data-bs-ride="carousel" data-bs-interval="5000">
  <div class="carousel-indicators">
   <button type="button" data-bs-target="#mainSlider" data-bs-slide-to="0" class="active"></button>
   <button type="button" data-bs-target="#mainSlider" data-bs-slide-to="1"></button>
   <button type="button" data-bs-target="#mainSlider" data-bs-slide-to="2"></button>
  </div>
  <div class="carousel-inner">
   <div class="carousel-item active">
    <img src="img/slide1.jpg" alt="Линии электропередач"><div class="hero-overlay"></div>
    <div class="container hero-container"><div class="hero-content">
     <div class="hero-label" data-i18n="label1">ЭНЕРГЕТИКА СИБИРИ</div>
     <h1 data-i18n="title1">Энергия для развития будущего</h1>
     <p data-i18n="text1">Информационный проект об энергетической инфраструктуре, современных технологиях и развитии электросетевого комплекса.</p>
     <a href="#about" class="btn hero-btn" data-i18n="more">Подробнее</a>
    </div></div>
   </div>
   <div class="carousel-item">
    <img src="img/slide2.jpg" alt="Энергетическая подстанция"><div class="hero-overlay"></div>
    <div class="container hero-container"><div class="hero-content">
     <div class="hero-label" data-i18n="label2">НАДЁЖНОСТЬ И ТЕХНОЛОГИИ</div>
     <h1 data-i18n="title2">Современная энергетика Сибири</h1>
     <p data-i18n="text2">Развитие электросетевого комплекса, модернизация оборудования и внедрение новых технологий.</p>
     <a href="#activity" class="btn hero-btn" data-i18n="more">Подробнее</a>
    </div></div>
   </div>
   <div class="carousel-item">
    <img src="img/slide3.jpg" alt="Работа специалистов энергетики"><div class="hero-overlay"></div>
    <div class="container hero-container"><div class="hero-content">
     <div class="hero-label" data-i18n="label3">ЭНЕРГИЯ РЕГИОНА</div>
     <h1 data-i18n="title3">Энергетика — основа развития</h1>
     <p data-i18n="text3">Надёжное электроснабжение предприятий, организаций и жителей регионов Сибири.</p>
     <a href="#company" class="btn hero-btn" data-i18n="about">О компании</a>
    </div></div>
   </div>
  </div>
  <button class="carousel-control-prev" type="button" data-bs-target="#mainSlider" data-bs-slide="prev"><span class="carousel-control-prev-icon"></span></button>
  <button class="carousel-control-next" type="button" data-bs-target="#mainSlider" data-bs-slide="next"><span class="carousel-control-next-icon"></span></button>
 </div>
</section>

<section class="about section-padding" id="about"><div class="container">
 <div class="section-heading"><span data-i18n="direction">О НАПРАВЛЕНИИ</span><h2 data-i18n="infra">Энергетическая инфраструктура</h2></div>
 <div class="row align-items-center g-4">
  <div class="col-lg-7">
   <p class="about-text" data-i18n="aboutText1">Электросетевой комплекс играет важную роль в развитии регионов, обеспечивая передачу электроэнергии промышленным предприятиям, организациям и населению.</p>
   <p class="about-text" data-i18n="aboutText2">Современная энергетика предполагает постоянное развитие инфраструктуры, внедрение новых технологий и повышение надёжности электроснабжения.</p>
  </div>
  <div class="col-lg-5"><div class="about-card"><div class="about-card-icon"></div><h3 data-i18n="energy">Энергия развития</h3><p data-i18n="energyText">Надёжность, технологии и ответственное отношение к энергетическим ресурсам.</p></div></div>
 </div>
</div></section>

<section class="activity section-padding" id="activity"><div class="container">
 <div class="section-heading"><span data-i18n="directions">НАПРАВЛЕНИЯ</span><h2 data-i18n="activities">Основные направления деятельности</h2></div>
 <div class="row g-4">
  <div class="col-md-6 col-lg-3"><div class="activity-card"><div class="activity-icon">⚡</div><h3 data-i18n="electricity">Электроснабжение</h3><p data-i18n="electricityText">Передача электрической энергии и развитие электросетевой инфраструктуры.</p></div></div>
  <div class="col-md-6 col-lg-3"><div class="activity-card"><div class="activity-icon">🔧</div><h3 data-i18n="maintenance">Обслуживание</h3><p data-i18n="maintenanceText">Техническое обслуживание и модернизация оборудования.</p></div></div>
  <div class="col-md-6 col-lg-3"><div class="activity-card"><div class="activity-icon">🏗️</div><h3 data-i18n="construction">Строительство</h3><p data-i18n="constructionText">Развитие инфраструктуры и строительство новых объектов.</p></div></div>
  <div class="col-md-6 col-lg-3"><div class="activity-card"><div class="activity-icon">🌱</div><h3 data-i18n="ecology">Экология</h3><p data-i18n="ecologyText">Ответственное использование ресурсов и экологические инициативы.</p></div></div>
 </div>
</div></section>

<section class="news section-padding" id="news"><div class="container">
 <div class="section-heading"><span data-i18n="information">ИНФОРМАЦИЯ</span><h2 data-i18n="latest">Последние новости</h2></div>
 <div class="row g-4">
 <?php foreach ($news as $item): ?>
  <div class="col-md-6 col-lg-4"><article class="news-card">
   <div class="news-image"><span data-i18n="energyTag">ЭНЕРГЕТИКА</span></div>
   <div class="news-content"><div class="news-date"><?= htmlspecialchars($item['date']) ?></div>
    <h3 data-ru="<?= htmlspecialchars($item['title'], ENT_QUOTES) ?>" data-en="<?= htmlspecialchars($item['en_title'], ENT_QUOTES) ?>"><?= htmlspecialchars($item['title']) ?></h3>
    <p data-ru="<?= htmlspecialchars($item['text'], ENT_QUOTES) ?>" data-en="<?= htmlspecialchars($item['en_text'], ENT_QUOTES) ?>"><?= htmlspecialchars($item['text']) ?></p>
    <a href="#about" class="news-link" data-i18n="moreArrow">Подробнее →</a>
   </div>
  </article></div>
 <?php endforeach; ?>
 </div>
</div></section>

<section class="company section-padding" id="company"><div class="container">
 <div class="section-heading"><span data-i18n="about">О КОМПАНИИ</span><h2 data-i18n="rosseti">Россети Сибирь</h2></div>
 <div class="company-box">
  <p data-i18n="companyText1">ПАО «Россети Сибирь» входит в группу компаний «Россети» и осуществляет деятельность в сфере передачи и распределения электрической энергии на территории Сибири.</p>
  <p data-i18n="companyText2">Основными направлениями деятельности являются эксплуатация и обслуживание электрических сетей, технологическое присоединение потребителей, развитие электросетевой инфраструктуры и повышение надёжности электроснабжения.</p>
  <p data-i18n="companyText3">Компания играет важную роль в обеспечении электроэнергией населения, промышленных предприятий и организаций регионов.</p>
 </div>
</div></section>

<footer class="footer"><div class="container footer-content">
 <div class="footer-logo"><img src="img/logo-rosseti-white.png" alt="Россети Сибирь"></div>
 <div class="footer-text"><p data-i18n="studyProject"></p><p>© <?= date('Y') ?>. <span data-i18n="demo">ПАО "Россети Сибирь"</span></p></div>
</div></footer>

<!-- вход -->
<div class="modal fade" id="accountModal" tabindex="-1" aria-hidden="true">
 <div class="modal-dialog modal-dialog-centered"><div class="modal-content account-modal">
  <div class="modal-header"><h5 class="modal-title" data-i18n="demoAccount">Личный кабинет</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
  <div class="modal-body">
   <form id="demoLoginForm"><label for="demoUserName" class="form-label" data-i18n="yourName">Логин</label>
    <input id="demoUserName" class="form-control" maxlength="30" autocomplete="off" required placeholder="Введите имя">
   </form><br>
   <form id="demoLoginForm"><label for="demoUserName" class="form-label" data-i18n="yourName">Пароль</label>
    <input id="demoUserName" class="form-control" maxlength="30" autocomplete="off" required placeholder="Введите пароль">
    <button class="btn account-submit w-100 mt-3" type="submit" data-i18n="loginButton">Войти в кабинет</button>
   </form>
  </div>
 </div></div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
/* интерактивность шапки */
const tr = {
ru:{
 notice:'Не является официальным сайтом',short:'Короткий номер:',account:'Личный кабинет',logout:'Выйти',menu:'Меню',
 about:'О компании',consumers:'Потребителям',press:'Пресс-центр',purchases:'Закупки',disclosure:'Раскрытие информации',contacts:'Контакты',power:'Электроснабжение',
 label1:'ЭНЕРГЕТИКА СИБИРИ',title1:'Энергия для развития будущего',text1:'Информационный проект об энергетической инфраструктуре, современных технологиях и развитии электросетевого комплекса.',
 label2:'НАДЁЖНОСТЬ И ТЕХНОЛОГИИ',title2:'Современная энергетика Сибири',text2:'Развитие электросетевого комплекса, модернизация оборудования и внедрение новых технологий.',
 label3:'ЭНЕРГИЯ РЕГИОНА',title3:'Энергетика — основа развития',text3:'Надёжное электроснабжение предприятий, организаций и жителей регионов Сибири.',more:'Подробнее',moreArrow:'Подробнее →',
 direction:'О НАПРАВЛЕНИИ',infra:'Энергетическая инфраструктура',aboutText1:'Электросетевой комплекс играет важную роль в развитии регионов, обеспечивая передачу электроэнергии промышленным предприятиям, организациям и населению.',
 aboutText2:'Современная энергетика предполагает постоянное развитие инфраструктуры, внедрение новых технологий и повышение надёжности электроснабжения.',
 energy:'Энергия развития',energyText:'Надёжность, технологии и ответственное отношение к энергетическим ресурсам.',directions:'НАПРАВЛЕНИЯ',activities:'Основные направления деятельности',
 electricity:'Электроснабжение',electricityText:'Передача электрической энергии и развитие электросетевой инфраструктуры.',maintenance:'Обслуживание',maintenanceText:'Техническое обслуживание и модернизация оборудования.',
 construction:'Строительство',constructionText:'Развитие инфраструктуры и строительство новых объектов.',ecology:'Экология',ecologyText:'Ответственное использование ресурсов и экологические инициативы.',
 information:'ИНФОРМАЦИЯ',latest:'Последние новости',energyTag:'ЭНЕРГЕТИКА',rosseti:'Россети Сибирь',
 companyText1:'ПАО «Россети Сибирь» входит в группу компаний «Россети» и осуществляет деятельность в сфере передачи и распределения электрической энергии на территории Сибири.',
 companyText2:'Основными направлениями деятельности являются эксплуатация и обслуживание электрических сетей, технологическое присоединение потребителей, развитие электросетевой инфраструктуры и повышение надёжности электроснабжения.',
 companyText3:'Компания играет важную роль в обеспечении электроэнергией населения, промышленных предприятий и организаций регионов.',
 studyProject:,demo:'ПАО "Россети Сибирь".',demoAccount:'Личный кабинет',
 accountNote:'Это учебная имитация входа. Не вводите реальные пароли или личные данные.',yourName:'Логин',loginButton:'Войти в кабинет',enterName:'Введите имя',hello:'Здравствуйте,'
},
en:{
 notice:'This is not the official website',short:'Short number:',account:'Personal account',logout:'Log out',menu:'Menu',
 about:'About the company',consumers:'For consumers',press:'Press centre',purchases:'Procurement',disclosure:'Information disclosure',contacts:'Contacts',power:'Power supply',
 label1:'SIBERIAN ENERGY',title1:'Energy for a better future',text1:'An educational project about energy infrastructure, modern technologies and power grid development.',
 label2:'RELIABILITY AND TECHNOLOGY',title2:'Modern energy in Siberia',text2:'Power grid development, equipment modernization and new technologies.',
 label3:'ENERGY OF THE REGION',title3:'Energy is the foundation of development',text3:'Reliable electricity for businesses, organizations and residents of Siberian regions.',more:'Learn more',moreArrow:'Learn more →',
 direction:'ABOUT THE SECTOR',infra:'Energy infrastructure',aboutText1:'The power grid plays an important role in regional development by delivering electricity to industrial enterprises, organizations and households.',
 aboutText2:'Modern energy requires continuous infrastructure development, new technologies and improved power supply reliability.',
 energy:'Energy for development',energyText:'Reliability, technology and responsible use of energy resources.',directions:'AREAS',activities:'Main areas of activity',
 electricity:'Power supply',electricityText:'Electricity transmission and power grid infrastructure development.',maintenance:'Maintenance',maintenanceText:'Technical maintenance and equipment modernization.',
 construction:'Construction',constructionText:'Infrastructure development and construction of new facilities.',ecology:'Environment',ecologyText:'Responsible resource use and environmental initiatives.',
 information:'INFORMATION',latest:'Latest news',energyTag:'ENERGY',rosseti:'Rosseti Siberia',
 companyText1:'Rosseti Siberia is part of the Rosseti Group and operates in electricity transmission and distribution across Siberia.',
 companyText2:'Its main activities include operating and maintaining power grids, connecting consumers, developing grid infrastructure and improving power supply reliability.',
 companyText3:'The company plays an important role in supplying electricity to residents, industrial enterprises and organizations across the region.',
 studyProject:'Educational web development project',demo:'Demonstration layout.',demoAccount:'Demo personal account',
 accountNote:'This is an educational sign-in simulation. Do not enter real passwords or personal information.',yourName:'What is your name?',loginButton:'Enter account',enterName:'Enter your name',hello:'Hello,'
}};

const region=document.getElementById('regionSelect');
const languageCode=document.getElementById('languageCode');
const languageFlag=document.getElementById('languageFlag');
const welcome=document.getElementById('welcomeUser');
const accountButton=document.getElementById('accountButton');
const logoutButton=document.getElementById('logoutButton');
const modal=bootstrap.Modal.getOrCreateInstance(document.getElementById('accountModal'));

const savedRegion=localStorage.getItem('rossetiRegion');
if(savedRegion && [...region.options].some(o=>o.value===savedRegion)) region.value=savedRegion;
region.addEventListener('change',()=>localStorage.setItem('rossetiRegion',region.value));

function updateWelcome(){
 const name=localStorage.getItem('rossetiDemoUser');
 const lang=localStorage.getItem('rossetiLanguage')||'ru';
 if(name){welcome.textContent=tr[lang].hello+' '+name;welcome.hidden=false;accountButton.hidden=true;logoutButton.hidden=false;}
 else{welcome.hidden=true;accountButton.hidden=false;logoutButton.hidden=true;}
}
function setLanguage(lang){
 lang=lang==='en'?'en':'ru';
 document.documentElement.lang=lang;
 languageCode.textContent=lang.toUpperCase();
 languageFlag.textContent=lang==='en'?'🇬🇧':'🇷🇺';
 document.querySelectorAll('[data-i18n]').forEach(el=>{
  const key=el.dataset.i18n;
  if(tr[lang][key]) el.textContent=tr[lang][key];
 });
 document.querySelectorAll('[data-ru][data-en]').forEach(el=>el.textContent=el.dataset[lang]);
 // регионы меняются на английские //
 const regionNamesEn = {
  'Республика Бурятия':'Republic of Buryatia',
  'Алтайский край':'Altai Krai',
  'Забайкальский край':'Zabaykalsky Krai',
  'Иркутская область':'Irkutsk Oblast',
  'Кемеровская область — Кузбасс':'Kemerovo Oblast — Kuzbass',
  'Красноярский край':'Krasnoyarsk Krai',
  'Новосибирская область':'Novosibirsk Oblast',
  'Омская область':'Omsk Oblast',
  'Республика Алтай':'Altai Republic',
  'Республика Тыва':'Tuva Republic',
  'Республика Хакасия':'Republic of Khakassia',
  'Томская область':'Tomsk Oblast'
 };
 [...region.options].forEach(option => {
  option.textContent = lang === 'en' ? (regionNamesEn[option.value] || option.value) : option.value;
 });
 document.getElementById('demoUserName').placeholder=tr[lang].enterName;
 localStorage.setItem('rossetiLanguage',lang);
 updateWelcome();
}
document.querySelectorAll('.language-choice').forEach(btn=>btn.addEventListener('click',()=>setLanguage(btn.dataset.lang)));

document.getElementById('demoLoginForm').addEventListener('submit',e=>{
 e.preventDefault();
 const name=document.getElementById('demoUserName').value.trim();
 if(!name)return;
 localStorage.setItem('rossetiDemoUser',name);
 updateWelcome();
 e.target.reset();
 modal.hide();
});
logoutButton.addEventListener('click',()=>{
 localStorage.removeItem('rossetiDemoUser');
 updateWelcome();
});
document.getElementById('searchButton').addEventListener('click',()=>{
 const lang=localStorage.getItem('rossetiLanguage')||'ru';
 alert(tr[lang].searchMessage);
});
setLanguage(localStorage.getItem('rossetiLanguage')||'ru');
</script>
</body>
</html>